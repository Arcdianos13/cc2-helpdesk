<?php

// Renvoie les tickets, du plus recent au plus ancien
function getAllTickets(PDO $pdo): array
{
    $sql = "SELECT id, title, status, priority, email, created_at
            FROM tickets
            ORDER BY created_at DESC, id DESC";

    return $pdo->query($sql)->fetchAll();
}

// Renvoie les tickets ayant un statut donne (requete preparee)
function getTicketsByStatus(PDO $pdo, string $status): array
{
    $sql = "SELECT id, title, status, priority, email, created_at
            FROM tickets
            WHERE status = :status
            ORDER BY created_at DESC, id DESC";

    $statement = $pdo->prepare($sql);
    $statement->execute(["status" => $status]);

    return $statement->fetchAll();
}

// Renvoie un ticket par son id, ou null s'il n'existe pas
function getTicketById(PDO $pdo, int $id): ?array
{
    $sql = "SELECT id, title, description, status, priority, email, created_at
            FROM tickets
            WHERE id = :id";

    $statement = $pdo->prepare($sql);
    $statement->execute(["id" => $id]);
    $ticket = $statement->fetch();

    return $ticket === false ? null : $ticket;
}

// Traduit la priorite numerique en libelle
function formatPriority(int $priority): string
{
    $labels = [
        1 => "High",
        2 => "Normal",
        3 => "Low",
    ];

    return $labels[$priority] ?? "Unknown";
}

// Valide les donnees d'un ticket et renvoie les erreurs par champ
function validateTicketData(array $data): array
{
    $errors = [];

    if ($data["title"] === "") {
        $errors["title"] = "Le titre est obligatoire.";
    }

    if ($data["description"] === "") {
        $errors["description"] = "La description est obligatoire.";
    }

    if (!in_array($data["status"], ["open", "in_progress", "closed"], true)) {
        $errors["status"] = "Le statut doit etre open, in_progress ou closed.";
    }

    if (!in_array($data["priority"], ["1", "2", "3"], true)) {
        $errors["priority"] = "La priorite doit etre 1, 2 ou 3.";
    }

    if ($data["email"] === "") {
        $errors["email"] = "L'email est obligatoire.";
    } elseif (filter_var($data["email"], FILTER_VALIDATE_EMAIL) === false) {
        $errors["email"] = "L'email n'est pas valide.";
    }

    return $errors;
}

// Cree un ticket et renvoie son nouvel id
function createTicket(PDO $pdo, array $data): int
{
    $sql = "INSERT INTO tickets (title, description, status, priority, email)
            VALUES (:title, :description, :status, :priority, :email)";

    $statement = $pdo->prepare($sql);
    $statement->execute([
        "title" => $data["title"],
        "description" => $data["description"],
        "status" => $data["status"],
        "priority" => (int) $data["priority"],
        "email" => $data["email"],
    ]);

    return (int) $pdo->lastInsertId();
}

// Change le statut d'un ticket ; renvoie true si une ligne a ete modifiee
function updateTicketStatus(PDO $pdo, int $id, string $status): bool
{
    $statement = $pdo->prepare("UPDATE tickets SET status = :status WHERE id = :id");
    $statement->execute(["status" => $status, "id" => $id]);

    return $statement->rowCount() === 1;
}