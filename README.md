# CC2 - Helpdesk Tickets

Application PHP / MySQL permettant au support de consulter les tickets, de les filtrer par statut, d'en creer un et d'en changer le statut.

## Prerequis

- XAMPP (Apache, PHP 8.x, MySQL ou MariaDB, phpMyAdmin)

## Procedure de lancement

1. Copier le dossier `cc2-helpdesk` dans `C:\xampp\htdocs\`.
2. Demarrer Apache et MySQL dans le panneau de controle XAMPP.
3. Dans phpMyAdmin (`http://localhost/phpmyadmin`), creer une base vide nommee `helpdesk`, interclassement `utf8mb4_unicode_ci`.
4. Selectionner la base `helpdesk`, onglet **Importer**, puis importer `sql/helpdesk.sql`.
5. Copier `config/database.example.php` en `config/database.php` et adapter les identifiants si besoin (par defaut XAMPP : utilisateur `root`, mot de passe vide).
6. Ouvrir `http://localhost/cc2-helpdesk/`.

Le fichier `config/database.php` contient les identifiants locaux : il est exclu du depot par `.gitignore`.

## Structure

| Fichier | Role |
| --- | --- |
| `index.php` | Liste des tickets, filtre par statut, message si la liste est vide |
| `ticket_create.php` | Creation d'un ticket avec validation serveur |
| `ticket_status.php` | Changement du statut d'un ticket par identifiant |
| `config/pdo.php` | Connexion PDO centralisee (exceptions, mode associatif) |
| `logic/ticket_service.php` | Fonctions metier et requetes SQL preparees |
| `templates/` | En-tete et pied de page HTML |
| `sql/helpdesk.sql` | Creation de la table `tickets` et donnees de depart |
| `TESTS.md` | Essais realises et resultats |
