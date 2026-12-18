# Journal de travail : ETU4674

- **Nom et prénom** : ANDRIAMANANTSOA RAMANITRA Mikajy Fifaliana
- **Numéro d'étudiant** : ETU4674
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/mikajy-999/cantine-s3-Andriamanantsoa-Rakotovao
- **Binôme** : RAKOTOVAO Anjamahefa (ETU4821)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 13:39 | Dépôt public créé, premier commit ETU004674-ETU4821-cantine | d47a0fe | Hors jeux numérotés : erreur 500 observée au démarrage | Anjamahefa a aussi observé l'erreur |
| 2026-12-18 14:20 | Initialisation de la base et affichage de la page | d47a0fe | Hors jeux numérotés : page et liste des réservations affichées | Anjamahefa a vérifié l'affichage |
| 2026-12-18 14:20 | Lecture des règles communes de la section 3 | d47a0fe | Aucun cas distinct pour la section 3; N1-01 à N1-24 non vérifiés dans cette ligne | Anjamahefa |
| 2026-12-18 14:49 | Création de la route POST /reserver dans `index.php` | f6edc21 |  — test recommandé : N1-09 | Anjamahefa |
| 2026-12-18 14:49 | Ajout des vérifications R1 et R2 | 7aace96 |  — N1-01 à N1-14 | Anjamahefa a relu et validé le code |
| 2026-12-18 15:45 | Relecture du T3 (R3 et R4) et préparation des tests | — |  — N1-15 à N1-24 | Analyse du code faite à 15:45; essais navigateur à exécuter. |
| 2026-12-18 16:16 | Relecture du T5 : calcul du montant R5, R6 et R7 | 0bc5fd5 |  — N2-01 à N2-09; tests de calcul et navigateur non exécutés | Analyse à 16:30 : la fonction suit base, majoration, remise et arrondi; l'insertion utilise `:montant` et affiche le total. Les marqueurs de conflit signalés avant ont été retirés du fichier de travail. |
| 2026-12-18 16:25 | Création de la route `POST /annuler/@id` selon R8 (T6) | — | Non vérifiés — N2-10 à N2-19; aucun essai navigateur exécuté | Relecture statique faite à 16:30; la route garde la ligne et met à jour son statut, la date d'annulation et le remboursement. Pas encore relue par Anjamahefa. |
| 2026-12-18 16:42 | Préparation de T7 : tests croisés | — | Non vérifiés — N2-01 à N2-19; aucun cas testé | Les essais sont reportés pour conserver la base `data/cantine.db`; aucun résultat n'est déclaré vérifié. |



## Difficultés rencontrées

- un peut lent dans la connexion du GIT
- ne saisi pas encore bien la fonctionnalite et les choses a faire dans la base Sqlite neccessitant une assistance
-

## Apprentissages
- fonctionnalite `preg_match()` : sert a verifier si la saisi est compose du chiffrea dans l'argument