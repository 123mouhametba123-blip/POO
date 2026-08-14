<?php

function connexionDB(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "pgsql:host=localhost;dbname=gestion_classe;port=5432",
                "postgres",
                "mouha2007b"
            );
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (Exception $ex) {
            die('Erreur : ' . $ex->getMessage());
        }
    }

    return $pdo;
}

function deconnecteDB(?PDO &$pdo = null): void {
    $pdo = null;
}



