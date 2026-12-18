<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\PrixReservation;

Flight::set('flight.views.path', __DIR__ . '/../views');

$afficherAccueil = static function (string $dateJour = '2026-03-02', ?string $message = null, string $type = 'succes', array $saisie = []): void {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
};

Flight::route('GET /', static function () use ($afficherAccueil): void {
    $afficherAccueil();
});

Flight::route('POST /reserver', static function () use ($afficherAccueil): void {
    $donnees = Flight::request()->data->getData();
    $texte = static fn(string $champ): string => is_string($donnees[$champ] ?? null) ? $donnees[$champ] : '';
    $saisie = [
        'client' => $texte('client'),
        'menu' => $texte('menu'),
        'couverts' => $texte('couverts'),
        'date_debut' => $texte('date_debut'),
        'date_fin' => $texte('date_fin'),
    ];
    $dateJour = $texte('date_jour');
    $client = trim($saisie['client']);
    $couvertsTexte = $saisie['couverts'];
    $couvertsValides = preg_match('/\A[0-9]+\z/', $couvertsTexte) === 1;
    $couverts = $couvertsValides ? (int) $couvertsTexte : 0;

    $pdo = Database::connexion();
    $requeteMenu = $pdo->prepare('SELECT prix FROM menus WHERE code = :menu');
    $requeteMenu->execute([':menu' => $saisie['menu']]);
    $prixCouvert = $requeteMenu->fetchColumn();
    $menuExiste = $prixCouvert !== false;

    if (mb_strlen($client) < 1 || mb_strlen($client) > 40 || !$couvertsValides || $couverts < 1 || $couverts > 50 || !$menuExiste) {
        $afficherAccueil($dateJour, 'R1 : vérifiez le nom, les couverts et le menu.', 'erreur', $saisie);
        return;
    }

    $dateValide = static function (string $texte): ?DateTimeImmutable {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);
        $erreurs = DateTimeImmutable::getLastErrors();

        if ($date === false || ($erreurs !== false && ($erreurs['warning_count'] > 0 || $erreurs['error_count'] > 0)) || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    };
    $dateDebut = $dateValide($saisie['date_debut']);
    $dateFin = $dateValide($saisie['date_fin']);

    if ($dateDebut === null || $dateFin === null || $dateFin < $dateDebut) {
        $afficherAccueil($dateJour, 'R2 : vérifiez les dates et leur ordre.', 'erreur', $saisie);
        return;
    }

    if ($dateDebut->diff($dateFin)->days + 1 > 5) {
        $afficherAccueil($dateJour, 'R2 : la durée ne peut pas dépasser 5 jours.', 'erreur', $saisie);
        return;
    }

    $dateJourValide = $dateValide($dateJour);
    if ($dateJourValide === null || $dateDebut < $dateJourValide->modify('+2 days')) {
        $afficherAccueil($dateJour, 'R3 : le premier jour doit être au moins deux jours après la date du jour.', 'erreur', $saisie);
        return;
    }

    $requeteDisponibilite = $pdo->prepare(
        "SELECT COALESCE(SUM(couverts), 0)
        FROM reservations
        WHERE statut = 'confirmee'
        AND date_debut <= :jour_fin
        AND date_fin >= :jour_debut",
    );
    for ($jour = $dateDebut; $jour <= $dateFin; $jour = $jour->modify('+1 day')) {
        $date = $jour->format('Y-m-d');
        $requeteDisponibilite->execute([
            ':jour_debut' => $date,
            ':jour_fin' => $date,
        ]);
        $couvertsDejaReserves = (int) $requeteDisponibilite->fetchColumn();

        if ($couvertsDejaReserves + $couverts > 120) {
            $afficherAccueil($dateJour, 'R4 : le nombre de couverts dépasse la capacité disponible pour un ou plusieurs jours.', 'erreur', $saisie);
            return;
        }
    }

    $nombreJours = (int) $dateDebut->diff($dateFin)->days + 1;
    $ecartJours = (int) $dateJourValide->diff($dateDebut)->days;
    $montant = PrixReservation::calculer($couverts, $nombreJours, (int) $prixCouvert, $ecartJours);

    $insertion = $pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
        VALUES
            (:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_reservation)"
    );
    $insertion->execute([
        ':client' => $client,
        ':menu' => $saisie['menu'],
        ':couverts' => $couverts,
        ':date_debut' => $saisie['date_debut'],
        ':date_fin' => $saisie['date_fin'],
        ':montant' => $montant,
        ':date_reservation' => $dateJour,
    ]);

    $montantFormate = number_format($montant, 0, '', ' ');
    $afficherAccueil($dateJour, "Réservation enregistrée. Montant : $montantFormate Ar.", 'succes');
});

Flight::route('POST /annuler/@id', static function (string $id) use ($afficherAccueil): void {
    $donnees = Flight::request()->data->getData();
    $dateJourTexte = $donnees['date_jour'] ?? '';
    $dateJourTexte = is_string($dateJourTexte) ? $dateJourTexte : '';
    $idReservation = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    $dateJour = DateTimeImmutable::createFromFormat('!Y-m-d', $dateJourTexte);
    $erreursDate = DateTimeImmutable::getLastErrors();
    if (
        $idReservation === false
        || $dateJour === false
        || ($erreursDate !== false && ($erreursDate['warning_count'] > 0 || $erreursDate['error_count'] > 0))
        || $dateJour->format('Y-m-d') !== $dateJourTexte
    ) {
        $afficherAccueil($dateJourTexte, 'R8 : réservation ou date du jour invalide.', 'erreur');
        return;
    }

    $pdo = Database::connexion();
    $requete = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
    $requete->execute([':id' => $idReservation]);
    $reservation = $requete->fetch();

    if ($reservation === false || $reservation['statut'] !== 'confirmee') {
        $afficherAccueil($dateJourTexte, 'R8 : réservation inconnue ou déjà annulée.', 'erreur');
        return;
    }

    $dateDebut = DateTimeImmutable::createFromFormat('!Y-m-d', (string) $reservation['date_debut']);
    $erreursDebut = DateTimeImmutable::getLastErrors();
    if (
        $dateDebut === false
        || ($erreursDebut !== false && ($erreursDebut['warning_count'] > 0 || $erreursDebut['error_count'] > 0))
        || $dateDebut->format('Y-m-d') !== $reservation['date_debut']
    ) {
        $afficherAccueil($dateJourTexte, 'R8 : date de début de la réservation invalide.', 'erreur');
        return;
    }

    $ecart = (int) $dateJour->diff($dateDebut)->format('%r%a');
    if ($ecart < 0) {
        $afficherAccueil($dateJourTexte, 'R8 : une réservation déjà commencée ne peut pas être annulée.', 'erreur');
        return;
    }

    $montant = (int) $reservation['montant'];
    if ($ecart >= 7) {
        $remboursement = $montant;
    } elseif ($ecart >= 3) {
        $remboursement = intdiv($montant * 50, 100);
    } else {
        $remboursement = 0;
    }

    $miseAJour = $pdo->prepare(
        "UPDATE reservations
         SET statut = 'annulee', date_annulation = :date_annulation, remboursement = :remboursement
         WHERE id = :id AND statut = 'confirmee'"
    );
    $miseAJour->execute([
        ':date_annulation' => $dateJourTexte,
        ':remboursement' => $remboursement,
        ':id' => $idReservation,
    ]);

    if ($miseAJour->rowCount() !== 1) {
        $afficherAccueil($dateJourTexte, 'R8 : la réservation a déjà été annulée.', 'erreur');
        return;
    }

    $remboursementFormate = number_format($remboursement, 0, '', ' ');
    $afficherAccueil(
        $dateJourTexte,
        "Annulation enregistrée. Remboursement : $remboursementFormate Ar.",
        'succes'
    );
});

Flight::start();
