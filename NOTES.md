# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | Andriamanantsoa Ramanitra Mikajy Fifaliana | ETU | 4674 |
| Étudiant B | Rakotovao Anjamahefa | ETU | 4821 |

Adresse du dépôt public : https://github.com/mikajy-999/cantine-s3-Andriamanantsoa-Rakotovao

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

- R1 à R4 sont vérifiées dans la route `POST /reserver` de `public/index.php`, dans l’ordre demandé et avant l’enregistrement. R4 vérifie chaque jour et ne compte que les réservations confirmées.
- Le calcul R5 à R7 est isolé dans `App\PrixReservation::calculer` (`src/PrixReservation.php`). Les montants restent des entiers en Ariary et le calcul suit l’ordre base, majoration, remise, puis arrondi.
- La date du jour est fournie au formulaire pour rendre les délais et les tests reproductibles, sans dépendre de l’horloge du serveur.
- La validation des dates et la disponibilité sur toute une période demandent de vérifier chaque borne et chaque jour. La route d’annulation R8 (T6) reste à ajouter; le formulaire est déjà présent dans `views/accueil.php`.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur peuvent améliorer la saisie, mais ils ne suffisent pas : un utilisateur peut les contourner et envoyer directement une requête HTTP. Le serveur doit donc vérifier les données avant de les enregistrer.
2. Dans `public/index.php`, la requête de disponibilité ne prend en compte que les lignes dont `statut = 'confirmee'`. Sans ce filtre, les réservations annulées consommeraient encore des places et Mme Hanta pourrait voir des demandes refusées à tort.
3. Un ordre fixe rend le résultat prévisible et évite de contrôler les règles suivantes avec des données déjà invalides. Par exemple, un nom vide accompagné d’une date impossible viole R1 et R2 ; R1 s’affiche en premier.

### Niveau 2

1. En PHP, `0.1 + 0.2 == 0.3` vaut `false`, car les nombres à virgule ne sont pas toujours représentés exactement. Garder les montants en Ariary entiers évite ces erreurs d’arrondi.
2. Garder la réservation avec le statut « annulée » préserve l’historique. La supprimer ferait perdre les détails de la réservation ainsi que la date d’annulation et le remboursement.
3. Passer la date en paramètre rend les tests reproductibles, quelle que soit la date réelle du serveur. Cela permet aussi de tester facilement les limites, comme deux ou sept jours avant.
