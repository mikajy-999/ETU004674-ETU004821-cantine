# Journal IA : ETU4674

- **Nom et prénom** : Andriamanantsoa Ramanitra Mikajy Fifaliana
- **Numéro d'étudiant** : ETU4674

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Copilot | Créer la route `POST /reserver` pour lire le formulaire, enregistrer une réservation et afficher le résultat (T1). | **Gardée.** La route enregistre les données avec un montant de 0 Ar, comme demandé pour T1. | Pas encore vérifiée par un essai dans le navigateur. | — |
| 2 | 2026-12-18 | Copilot | Créer la fonction `$dateValide` pour vérifier le format et l'existence des dates avant une réservation (T2). | **Gardée.** La fonction vérifie les dates; la route contrôle aussi leur ordre et la durée maximale de 5 jours. | Pas encore vérifiée par les jeux d'essai; la commande de vérification PHP a été refusée. | — |
| 3 | 2026-12-18 | Copilot | Analyser la fonction `PrixReservation::calculer` de T5 et établir les essais de calcul du montant R5–R7. | **Modifiée.** La revue indique que le calcul suit les règles; les marqueurs de conflit trouvés précédemment ont depuis été retirés du fichier de travail. | Revue statique seulement; N2-01 à N2-09 et la vérification PHP restent à faire. | 0bc5fd5 (commit T5 relu) |
| 4 | 2026-12-18 | Copilot | Créer la route `POST /annuler/@id` qui applique les paliers de remboursement R8 et conserve la réservation. | **Gardée.** La route vérifie la réservation, calcule le remboursement, puis l'annule sans supprimer sa ligne. | Revue statique seulement; les commandes de vérification PHP et les essais N2-10 à N2-19 n'ont pas été exécutés. | — |

## Bilan personnel
- l'ia c'est un peut planter dans la fonction demander
- rien d'autre a redir
- je comprend 70% de mon code et les 30 autre soit c'est de la chance soit ia