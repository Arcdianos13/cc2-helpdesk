# Explications - CC2 Helpdesk

Ce document explique comment l'application est construite et comment chaque critère du sujet est couvert.
La procédure de lancement est dans `README.md` et les essais réalisés sont dans `TESTS.md`.

## 1. Organisation du code

| Dossier / fichier | Rôle |
|---|---|
| `config/database.example.php` | Modèle des paramètres de connexion (à copier en `database.php`) |
| `config/database.php` | Paramètres locaux, **non versionnés** (exclus par `.gitignore`) |
| `config/pdo.php` | Crée la connexion PDO et la renvoie |
| `logic/ticket_service.php` | Toutes les fonctions qui parlent à la base + la validation |
| `templates/header.php`, `templates/footer.php` | Haut et bas de page communs |
| `index.php` | Liste des tickets et filtre par statut |
| `ticket_create.php` | Formulaire de création d'un ticket |
| `ticket_status.php` | Formulaire de changement de statut |
| `sql/helpdesk.sql` | Script de création de la table `tickets` |

Le principe est de séparer les responsabilités : la configuration, la logique (requêtes SQL et validation) et l'affichage ne sont pas mélangés.
Les pages (`index.php`, `ticket_create.php`, `ticket_status.php`) se contentent de lire la requête, d'appeler les fonctions de `logic/` et d'afficher le résultat.

## 2. Critère 1 - Liste, filtre et liste vide

- `index.php` lit le paramètre `status` dans l'URL (`$_GET`).
- La valeur est comparée à une **liste blanche** (`open`, `in_progress`, `closed`) avec `in_array(..., true)`. Une valeur inconnue est ignorée et la liste complète s'affiche.
- Sans filtre : `getAllTickets()`. Avec filtre : `getTicketsByStatus()`, qui utilise une requête préparée.
- Les tickets sont triés du plus récent au plus ancien (`ORDER BY created_at DESC, id DESC`).
- Si le tableau de résultats est vide (`empty($tickets)`), la page affiche « Aucun ticket pour le moment. » au lieu d'un tableau vide.
- Chaque valeur affichée passe par `htmlspecialchars()` pour empêcher l'injection de HTML ou de JavaScript (XSS).

## 3. Critère 2 - Création d'un ticket et refus d'une saisie invalide

- Le formulaire est envoyé en **POST**, car il modifie des données.
- Les champs sont nettoyés avec `trim()`. Le statut d'un nouveau ticket est forcé à `open` côté serveur.
- `validateTicketData()` renvoie un tableau d'erreurs indexé par nom de champ :
  - titre et description obligatoires ;
  - priorité limitée aux valeurs `1`, `2` ou `3` ;
  - email obligatoire et vérifié avec `filter_var(..., FILTER_VALIDATE_EMAIL)`.
- S'il y a des erreurs, rien n'est inséré : la page affiche le nombre d'erreurs, un message sous chaque champ concerné, et **conserve les valeurs saisies** pour que l'utilisateur n'ait pas à tout retaper.
- S'il n'y a pas d'erreur, `createTicket()` insère le ticket et la page affiche l'identifiant créé (`lastInsertId()`).
- La validation du navigateur (`type="email"`, `required`) est un confort, mais la vraie vérification est faite **côté serveur**, car celle du navigateur peut être contournée.

## 4. Critère 3 - Changement de statut par identifiant

- `ticket_status.php` reçoit un identifiant et un nouveau statut en POST.
- L'identifiant est validé avec `filter_var(..., FILTER_VALIDATE_INT)` et doit être supérieur ou égal à 1.
- Le statut est vérifié avec la même liste blanche que le filtre.
- `getTicketById()` vérifie que le ticket existe. Sinon : « Le ticket X n'existe pas. »
- `updateTicketStatus()` exécute un `UPDATE ... WHERE id = :id` et renvoie `true` si une ligne a été modifiée (`rowCount() === 1`). Si le ticket avait déjà ce statut, un message le précise.

## 5. Critère 4 - Requêtes préparées

Toutes les données qui viennent de l'extérieur (URL ou formulaire) passent par `prepare()` puis `execute()` avec des paramètres nommés :

| Fonction | Requête | Paramètres |
|---|---|---|
| `getTicketsByStatus()` | `SELECT ... WHERE status = :status` | `:status` |
| `getTicketById()` | `SELECT ... WHERE id = :id` | `:id` |
| `createTicket()` | `INSERT INTO tickets (...) VALUES (...)` | `:title`, `:description`, `:status`, `:priority`, `:email` |
| `updateTicketStatus()` | `UPDATE tickets SET status = :status WHERE id = :id` | `:status`, `:id` |

Seule `getAllTickets()` utilise `query()`, car sa requête ne contient aucune donnée externe.
Avec une requête préparée, la valeur est envoyée séparément du texte SQL : elle ne peut pas modifier la structure de la requête, ce qui empêche l'injection SQL.

## 6. Critère 5 - Persistance

Les tickets sont enregistrés dans MySQL (MariaDB), pas dans une variable PHP ou une session.
Après création d'un ticket puis rechargement de la page, le ticket est toujours présent dans la liste et dans le filtre correspondant.
Le détail de l'essai est dans `TESTS.md`, section « Persistance ».

Les identifiants ne sont jamais réutilisés (`AUTO_INCREMENT`) : un identifiant consommé par un ticket supprimé laisse un « trou » dans la numérotation, ce qui est normal.

## 7. Sécurité et robustesse

- **Mode erreur PDO** : `PDO::ERRMODE_EXCEPTION`, pour que chaque erreur SQL lève une exception au lieu d'échouer en silence.
- **Pas de fuite d'informations techniques** : les exceptions sont capturées (`try/catch`), le détail est écrit dans le journal du serveur (`error_log`) et l'utilisateur ne voit qu'un message neutre.
- **Identifiants de connexion hors du dépôt** : `config/database.php` est dans `.gitignore`. Seul le modèle `database.example.php` est publié.
- **XSS** : tout affichage de donnée passe par `htmlspecialchars()`.
- **Listes blanches** pour le statut et la priorité, comparaisons strictes (`true` dans `in_array`).
- **Encodage** : connexion et base en `utf8mb4`.

## 8. Hors barème

La suppression de ticket était facultative et n'a pas été ajoutée, pour garder l'application centrée sur les trois actions demandées.
