<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

$afficherAccueil = static function (
    string $dateJour = '2026-03-02',
    ?string $message = null,
    string $type = 'succes',
    array $saisie = []
): void {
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
    $client = $donnees['client'] ?? '';
    $menu = $donnees['menu'] ?? '';
    $couverts = $donnees['couverts'] ?? '';
    $dateDebut = $donnees['date_debut'] ?? '';
    $dateFin = $donnees['date_fin'] ?? '';
    $dateJour = $donnees['date_jour'] ?? '';

    $pdo = Database::connexion();
    $insertion = $pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
        VALUES
            (:client, :menu, :couverts, :date_debut, :date_fin, 0, 'confirmee', :date_reservation)"
    );
    $insertion->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => $couverts,
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
        ':date_reservation' => $dateJour,
    ]);

    $afficherAccueil($dateJour, 'Réservation enregistrée.', 'succes');
});

Flight::start();
