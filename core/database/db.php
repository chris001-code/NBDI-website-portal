<?php
try {
    $db = new PDO(
        "mysql:host=localhost;dbname=nbdi_db",
        "root",
        "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die($e->getMessage());
}
