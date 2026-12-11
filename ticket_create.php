<?php
    $pdo = require __DIR__ . "/config/pdo.php";
    require_once __DIR__ . "/logic/ticket_service.php";

    $values = ["title" => "", "description" => "", "status" => "open", "priority" => "2", "email" => ""];
    $errors = [];
    $message = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        foreach ($values as $field => $value) {
            $values[$field] = trim($_POST[$field] ?? "");
        }
        $values["status"] = "open"; // Un nouveau ticket est toujours ouvert

        $errors = validateTicketData($values);

        if (empty($errors)) {
            try {
                $newId = createTicket($pdo, $values);
                $message = "Ticket cree avec l'id " . $newId . ".";
                $values = ["title" => "", "description" => "", "status" => "open", "priority" => "2", "email" => ""];
            } catch (PDOException $exception) {
                error_log($exception->getMessage());
                $errors["database"] = "Erreur lors de l'enregistrement.";
            }
        }
    }

    require __DIR__ . "/templates/header.php";
?>

    <p><a href="index.php">&larr; Retour a la liste</a></p>
    <h2>Creer un ticket</h2>

    <?php if ($message !== "") { ?>
        <p><strong><?= htmlspecialchars($message) ?></strong></p>
    <?php } ?>
    <?php if (!empty($errors)) { ?>
        <p><strong><?= count($errors) ?> erreur(s) a corriger.</strong></p>
    <?php } ?>

    <form method="post" action="ticket_create.php">
        <p>
            <label for="title">Titre</label><br>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($values["title"]) ?>">
            <?php if (isset($errors["title"])) { ?><br><span><?= htmlspecialchars($errors["title"]) ?></span><?php } ?>
        </p>
        <p>
            <label for="description">Description</label><br>
            <textarea id="description" name="description" rows="4" cols="50"><?= htmlspecialchars($values["description"]) ?></textarea>
            <?php if (isset($errors["description"])) { ?><br><span><?= htmlspecialchars($errors["description"]) ?></span><?php } ?>
        </p>
        <p>
            <label for="priority">Priorite</label><br>
            <select id="priority" name="priority">
                <?php foreach (["1" => "High", "2" => "Normal", "3" => "Low"] as $key => $label) { ?>
                    <option value="<?= $key ?>" <?= $values["priority"] === (string) $key ? "selected" : "" ?>><?= $label ?></option>
                <?php } ?>
            </select>
            <?php if (isset($errors["priority"])) { ?><br><span><?= htmlspecialchars($errors["priority"]) ?></span><?php } ?>
        </p>
        <p>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($values["email"]) ?>">
            <?php if (isset($errors["email"])) { ?><br><span><?= htmlspecialchars($errors["email"]) ?></span><?php } ?>
        </p>
        <?php if (isset($errors["database"])) { ?><p><?= htmlspecialchars($errors["database"]) ?></p><?php } ?>
        <button type="submit">Creer le ticket</button>
    </form>

<?php require __DIR__ . "/templates/footer.php"; ?>