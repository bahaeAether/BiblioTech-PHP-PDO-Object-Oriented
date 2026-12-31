<?php

require_once __DIR__ . '/../config/Database.php';

try {
    $database = new Database();

    $pdo = $database->getConnection();

    echo "Connexion a PostgreSQL reussie.";

} catch (PDOException $e) {
    echo "Erreur de connexion a la base de donnees.";
}
