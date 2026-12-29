# Bilan PHP : houssam 

Mis à jour le 29/12/2026

## Diagnostic

| Test | Atelier | Jour 1 | Jour 2 |
|---|---|---|---|
| 1. Boucle | A | Seul | Déjà acquis |
| 2. Fonction | A | Seul | Déjà acquis |
| 3. Formulaire | B | Avec la doc | Avec la doc |
| 4. Validation | B | Seul | Déjà acquis |
| 5. Lire avec PDO | C | Seul | Déjà acquis |
| 6. Ajouter avec PDO | C | Seul | Déjà acquis |
| 7. Modifier | D | Seul | Déjà acquis |
| 8. Jointure | E | Avec la doc | Avec la doc |
| 9. Sécurité | F | Seul | Déjà acquis |

## Ateliers

- **A. Tableaux, boucles, fonctions** : 4/4 exercices
  - Quelle est la différence entre return et echo dans une fonction ?
    > return renvoie une valeur a l'appelant pour la réutiliser(calcul,filtre,variable,test).
    > echo ecrit directement dans la sortie HTTP; s'il est mis dans une fonction métier,elle devient difficile a réutiliser ou a tester.
- **B. Formulaires et validation** : 4/4 exercices
- **C. Lire et ajouter avec PDO** : 4/4 exercices
  - Que font prepare, execute, et le exit après la redirection ?
    > prepare() envoie le modele SQL avec des parametres a la base pour bloquer l'injectionSQL.
    > puis execute() injecte les valeurs et lance la requete. ENfin exit apres header('location: ...' ) coupe immediatement l'execution du script pour empecher tout envoie de HTML ou de code supplementaire apres la redirection.
- **D. Modifier et supprimer** : 4/4 exercices
  - Que se passe-t-il si tu oublies le WHERE dans un UPDATE ou un DELETE ?
    > si on n oublie la clause WHERE dans un UPDATE ou un DELETE, la requete s'applique a toutes les lignes de la table au lieu d'une seule : on risque donc d'écrasser toutes les valeurs (par exemple tous les prix des vélos) ou de vider completement la table.
- **E. Jointures et règles métier** : 4/4 exercices
  - Écris une jointure entre locations et velos, et dis laquelle des deux clés est étrangère.
    > La clé étrangère est velo_id dans locations, qui référence id dans velos ; la jointure se fait avec INNER JOIN velos ON locations.velo_id = velos.id.
- **F. Sécurité et erreurs** : 4/4 exercices
  - À quel moment faut-il utiliser e(), et pourquoi pas avant l’enregistrement ?
    > Il faut utiliser e() au moment de l'affichage HTML (en sortie) pour protéger le navigateur contre les failles XSS. On ne l'applique pas avant l'enregistrement en base afin de garder des données brutes propres (pour la recherche, le tri ou d'autres canaux) et d'éviter le double encodage.

## Jour 2

- Mini-projet : 6/8 étapes
- Trois lignes expliquées à mon binôme : pas encore
- Questions bien expliquées : 3/4
  - À revoir : Pourquoi ne jamais afficher $e->getMessage() à l’utilisateur ?

## Ce que je sais faire seul maintenant

Écrire des boucles, fonctions et validations de formulaire, implémenter un CRUD complet en PHP/PDO (requêtes préparées, UPDATE/DELETE avec WHERE, redirection PRG), gérer l'échappement XSS avec e() à l'affichage, et utiliser Git (branches, commits, résolution de noms de fichiers).

## Ce qui me bloque encore

Les jointures SQL multi-tables (JOIN) et la vérification des noms de colonnes sans regarder la doc, l'import SQL en ligne de commande sous PowerShell (réflexe Get-Content vs <), et l'explication orale à froid de pourquoi ne jamais exposer $e->getMessage() à l'utilisateur.