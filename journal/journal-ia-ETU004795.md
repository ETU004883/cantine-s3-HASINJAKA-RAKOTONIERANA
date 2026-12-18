# Journal IA : ETU004795

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : HASINJAKA Jean Samuel
- **Numéro d'étudiant** : ETU004795

## Usages de l'IA

Une ligne par demande.

| N°  | Date                | Outil   | Demande (résumé)                                                                     | Réponse : gardée, modifiée ou rejetée (pourquoi)                                                                | Vérification faite                                                                    | Hash du commit |
| --- | ------------------- | ------- | ------------------------------------------------------------------------------------ | --------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- | -------------- |
| 1   | 2026-12-18 15:38    | ChatGPT | Créer une fonction simple pour vérifier les dates selon R2.                          | Gardée : fonction `verifierDates()` avec vérification du format, de l'ordre et de la durée maximale de 5 jours. | Vérifier les dates valides, inversées, inexistantes et les périodes de 6 jours.       | 5f8039d        |
| 2   | 2026-12-18<br>15:55 | ChatGPT | Intégrer la vérification R2 dans la route `POST /reserver` de Flight.                | Modifiée : fonction placée avant les routes dans `public/index.php`, appel effectué dans `POST /reserver`.      | Vérifier que la route récupère les dates et affiche le message correspondant.         | 5f8039d        |
| 3   | 2026-12-18<br>16:38 | ChatGPT | Création de la fonction verifierDisponibilite($pdo, $dateDebut, $dateFin, $couverts) | À vérifier : proposition intégrée dans `index.php`, avec exclusion des réservations annulées.                   | Tester 110 + 10 = 120 (accepté), 110 + 11 = 121 (refusé), et vérifier plusieurs jours | 36e810a        |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
- Une partie de mon code que je sais expliquer sans l'aide de l'IA :
