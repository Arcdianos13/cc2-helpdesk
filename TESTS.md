# TESTS - CC2 Helpdesk Tickets

Essais realises le 11/12/2026 sur la base locale `helpdesk` (XAMPP, PHP 8.5, MariaDB), application ouverte sur `http://localhost/cc2-helpdesk/`.

## Etat initial de la base

La table `tickets` contient 12 tickets : les 2 du kit (`sql/helpdesk.sql`) et 10 tickets de test ajoutes lors de l'exercice 9.

| Statut | Nombre |
| --- | --- |
| open | 5 (ids 10, 8, 5, 3, 1) |
| in_progress | 3 (ids 12, 9, 4) |
| closed | 4 (ids 11, 7, 6, 2) |
| Total | 12 |

## 1. Liste et filtre par statut

| Essai | Resultat attendu | Resultat observe | OK |
| --- | --- | --- | --- |
| Ouvrir `index.php` | Les 12 tickets, du plus recent au plus ancien | 12 tickets, du n 12 au n 1 | Oui |
| Filtre `index.php?status=in_progress` | Seulement les tickets in_progress, mention "Filtre actif" | 3 tickets (12, 9, 4), "Filtre actif : in_progress" | Oui |
| Valeur inconnue dans l'URL | Liste complete, sans filtre ni erreur | Liste complete affichee | Oui |
| Liste vide (`$tickets = []` temporaire dans `index.php`, puis code retabli) | Message au lieu d'un tableau vide | "Aucun ticket pour le moment." | Oui |

Le statut lu dans l'URL n'est accepte que s'il figure dans la liste blanche `open`, `in_progress`, `closed`, puis il est transmis a une requete preparee.

## 2. Creation d'un ticket

| Essai | Resultat attendu | Resultat observe | OK |
| --- | --- | --- | --- |
| Formulaire envoye vide | Refus, une erreur sous chaque champ | "3 erreur(s) a corriger" : titre, description et email obligatoires | Oui |
| Email `test@` | Refus | Bloque par le navigateur (`type="email"`) avant l'envoi | Oui |
| Email `julie@pas-un-email` (accepte par le navigateur) | Refus par le serveur | "1 erreur(s) a corriger", "L'email n'est pas valide." ; titre, description et priorite conserves, aucun ticket cree | Oui |
| Ticket valide (titre "Test", email test@test.com, priorite Normal) | Creation et affichage de l'id | "Ticket cree avec l'id 15." | Oui |

Ecart constate : l'id attendu etait 13, l'id obtenu est 15. Les ids 13 et 14 avaient deja ete consommes par des tickets de test crees puis supprimes (exercice 9 et laboratoire CRUD). `AUTO_INCREMENT` ne reutilise jamais un identifiant : ce n'est pas une anomalie.

La validation serveur (`validateTicketData()`) controle le titre, la description, la priorite (1, 2 ou 3) et l'email (`FILTER_VALIDATE_EMAIL`), independamment des controles du navigateur.

## 3. Changement de statut par identifiant

| Essai | Resultat attendu | Resultat observe | OK |
| --- | --- | --- | --- |
| Ticket 15 passe en `in_progress` | Mise a jour confirmee | "Statut du ticket 15 change en in_progress." | Oui |
| Id 999 (inexistant) | Refus | "Le ticket 999 n'existe pas." | Oui |

## 4. Requetes preparees

Toutes les donnees externes passent par des requetes preparees (`prepare()` puis `execute()`) dans `logic/ticket_service.php` :

- `getTicketsByStatus()` : statut lu dans l'URL ;
- `getTicketById()` : identifiant saisi dans le formulaire ;
- `createTicket()` : champs du formulaire de creation ;
- `updateTicketStatus()` : identifiant et nouveau statut.

Seule `getAllTickets()` utilise `query()`, car elle ne contient aucune donnee externe.

## 5. Persistance apres rechargement

| Essai | Resultat attendu | Resultat observe | OK |
| --- | --- | --- | --- |
| Rechargement de `index.php` apres creation | Le ticket 15 apparait en tete de liste | Ticket 15 "Test", open, Normal, test@test.com, cree le 2026-12-11 14:57:00 | Oui |
| Rechargement de `index.php?status=in_progress` apres changement de statut | Le ticket 15 apparait avec le statut in_progress | 4 tickets in_progress (15, 12, 9, 4), dont le ticket 15 | Oui |

Conclusion : la creation et le changement de statut sont bien enregistres en base. Ils restent visibles apres rechargement de la page, puisque chaque affichage relit les donnees depuis MySQL.
