# Journal IA : ETU4674

- **Nom et prénom** : Andriamanantsoa Ramanitra Mikajy Fifaliana
- **Numéro d'étudiant** : ETU4674

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Copilot | Créer la route `POST /reserver` pour lire le formulaire, enregistrer une réservation et afficher le résultat (T1). | **Gardée.** La route enregistre les données avec un montant de 0 Ar, comme demandé pour T1. | Pas encore vérifiée par un essai dans le navigateur. | — |
| 2 | 2026-12-18 | Copilot | Créer la fonction `$dateValide` pour vérifier le format et l'existence des dates avant une réservation (T2). | **Gardée.** La fonction vérifie les dates; la route contrôle aussi leur ordre et la durée maximale de 5 jours. | Pas encore vérifiée par les jeux d'essai; la commande de vérification PHP a été refusée. | — |
| 3 | 2026-12-18 | Copilot | Analyser la fonction `PrixReservation::calculer` de T5 et établir les essais de calcul du montant R5–R7. | **Modifiée.** Le calcul paraît respecter l'ordre demandé, mais la revue a révélé des marqueurs de conflit Git dans la requête d'insertion; ils doivent être résolus avant les tests. | Revue statique seulement. N2-01 à N2-09 pas encore exécutés; le conflit dans `public/index.php` bloque le lancement. | 0bc5fd5 (commit T5 relu) |

## Bilan personnel
- l'ia c'est un peut planter dans la fonction demander
- rien d'autre a redir