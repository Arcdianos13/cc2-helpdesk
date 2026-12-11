<?php
    // Chargement de la connexion et du service
    $pdo = require __DIR__ . "/config/pdo.php";
    require_once __DIR__ . "/logic/ticket_service.php";

    // Lecture du filtre dans l'URL (?status=open)
    $allowedStatuses = ["open", "in_progress", "closed"];
    $status = $_GET["status"] ?? "";

    // Recuperation des donnees selon le filtre
    if (in_array($status, $allowedStatuses, true)) {
        $tickets = getTicketsByStatus($pdo, $status);
    } else {
        $status = "";
        $tickets = getAllTickets($pdo);
    }

    require __DIR__ . "/templates/header.php";
?>

    <h2>Liste des tickets</h2>

    <p>
        <a href="ticket_create.php">Creer un ticket</a> |
        <a href="ticket_status.php">Changer un statut</a>
    </p>

    <p>
        Filtrer :
        <a href="index.php">Tous</a> |
        <a href="index.php?status=open">Ouverts</a> |
        <a href="index.php?status=in_progress">En cours</a> |
        <a href="index.php?status=closed">Fermes</a>
    </p>

    <?php if ($status !== "") { ?>
        <p>Filtre actif : <?= htmlspecialchars($status) ?></p>
    <?php } ?>
    
    <?php if (empty($tickets)) { ?>
        <p>Aucun ticket pour le moment.</p>
    <?php } else { ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Titre</th>
                    <th>Statut</th>
                    <th>Priorite</th>
                    <th>Email</th>
                    <th>Cree le</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $ticket) { ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $ticket["id"]) ?></td>
                        <td><?= htmlspecialchars($ticket["title"]) ?></td>
                        <td><?= htmlspecialchars($ticket["status"]) ?></td>
                        <td><?= htmlspecialchars(formatPriority((int) $ticket["priority"])) ?></td>
                        <td><?= htmlspecialchars($ticket["email"]) ?></td>
                        <td><?= htmlspecialchars($ticket["created_at"]) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>

<?php require __DIR__ . "/templates/footer.php"; ?>