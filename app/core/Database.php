<?php

class Database
{
    private static $pdo = null;

    public static function connexion()
    {
        if (self::$pdo === null) {
            global $db_host, $db_name, $db_user, $db_pass;
            try {
                self::$pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
            } catch (PDOException $ex) {
                exit("Impossible de se connecter à MySQL. Vérifie que MySQL est démarré. "
                . e($ex->getMessage()));
            }
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }
        return self::$pdo;
    }
}
