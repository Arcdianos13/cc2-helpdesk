<?php

// Chargement des parametres
$config = require __DIR__ . "/database.php";

$dsn = "mysql:host=" . $config["host"]
    . ";dbname=" . $config["dbname"]
    . ";charset=" . $config["charset"];

try {
    $pdo = new PDO($dsn, $config["user"], $config["password"], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       // Les erreurs SQL deviennent des exceptions
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // Les lignes arrivent en tableaux associatifs
    ]);
} catch (PDOException $exception) {
    // Detail technique dans le journal du serveur, message simple pour l'utilisateur
    error_log($exception->getMessage());
    http_response_code(500);
    exit("La base de donnees est momentanement inaccessible.");
}

return $pdo;