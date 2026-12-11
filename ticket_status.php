<?php
    $pdo = require __DIR__ . "/config/pdo.php";
    require_once __DIR__ . "/logic/ticket_service.php";

    $allowedStatuses = ["open", "in_progress", "closed"];
    $errors = [];
    $message = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        $status = $_POST["status"] ?? "";

        if ($id === false) {
            $errors[] = "L'identifiant doit etre un entier positif.";
        }
        if (!in_array($status, $allowedStatuses, true)) {
            $errors[] = "Le statut doit etre open, in_progress ou closed.";
        }

        if (empty($errors)) {
            try {
                if (getTicketById($pdo, $id) === null) {
                    $errors[] = "Le ticket " . $id . " n'existe pas.";
                } elseif (updateTicketStatus($pdo, $id, $status)) {
                    $message = "Statut du ticket " . $id . " change en " . $status . ".";
                } else {
                    $message = "Le ticket " . $id . " avait deja ce statut.";
                }
            } catch (PDOException $exception) {
                error_log($exception->getMessage());
                $errors[] = "Erreur lors de la mise a jour.";
            }
        }
    }

    require __DIR__ . "/templates/header.php";
?>

    <p><a href="index.php">&larr; Retour a la liste</a></p>
    <h2>Changer le statut d'un ticket</h2>

    <?php if ($message !== "") { ?>
        <p><strong><?= htmlspecialchars($message) ?></strong></p>
    <?php } ?>
    <?php foreach ($errors as $error) { ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php } ?>

    <form method="post" action="ticket_status.php">
        <p>
            <label for="id">Identifiant du ticket</label><br>
            <input type="number" id="id" name="id" min="1" value="<?= htmlspecialchars($_GET["id"] ?? "") ?>">
        </p>
        <p>
            <label for="status">Nouveau statut</label><br>
            <select id="status" name="status">
                <?php foreach ($allowedStatuses as $statusOption) { ?>
                    <option value="<?= $statusOption ?>"><?= $statusOption ?></option>
                <?php } ?>
            </select>
        </p>
        <button type="submit">Changer le statut</button>
    </form>

<?php require __DIR__ . "/templates/footer.php"; ?>