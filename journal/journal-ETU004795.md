# Journal de travail : ETU004795

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : HASINJAKA Jean Samuel
- **Numéro d'étudiant** : ETU004795
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/ETU004883/cantine-s3-HASINJAKA-RAKOTONIERANA
- **Binôme** : ETU004883

## Journal des tâches

	Une ligne par tâche (ou par correction importante).

| Date                | Tâche                                                                                | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
| ------------------- | ------------------------------------------------------------------------------------ | -------------- | ------------------------------- | ---------------------------------------- |
| 2026-12-18 15:38    | Créer une fonction simple pour vérifier les dates selon R2.                          | 5f8039d        | 1,2,3                           | A                                        |
| 2026-12-18<br>15:55 | Intégrer la vérification R2 dans la route `POST /reserver` de Flight.                | 5f8039d        | 1,2,3                           | A                                        |
| 2026-12-18<br>16:38 | Création de la fonction verifierDisponibilite($pdo, $dateDebut, $dateFin, $couverts) | 36e810a        | 1,2,3                           | A                                        |

## Difficultés rencontrées

(Un problème, la cause trouvée, la solution.)


| Problème                                              | Cause                                                                                  | Solution                                           |
| ----------------------------------------------------- | -------------------------------------------------------------------------------------- | -------------------------------------------------- |
| Erreur `Failed opening required vendor/autoload.php`. | Les dépendances Composer n'étaient pas installées ou le dossier `vendor` était absent. | Exécuter `composer install` à la racine du projet. |
|                                                       |                                                                                        |                                                    |
|                                                       |                                                                                        |                                                    |


## Apprentissages

(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)
1. J'ai appris à utiliser `DateTime::createFromFormat()` pour vérifier le format et l'existence réelle d'une date

2. J'ai compris comment utiliser `SUM()` et `COALESCE()` en SQL pour calculer le nombre total de couverts réservés, même lorsqu'aucune réservation n'existe.

