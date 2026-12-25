<?php
class DatabaseManager
{
    private static $isConnected = false;
    private static $connection = null;
    public static function getConnection()
    {
        try {
            if(self::$isConnected and self::$connection) {
                return self::$connection;
            }
            $HOST = getenv("HOST");
            $DB_NAME = getenv("DB_NAME");
            $USERNAME = getenv("USERNAME");
            $PASSWORD = getenv("PASSWORD");
            $pdo = new PDO("mysql:host=$HOST;dbname=$DB_NAME; charset=utf8mb4", $USERNAME, $PASSWORD);
            // $pdo = new PDO('mysql:host=localhost;dbname=weo; charset=utf8', 'root', '');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->exec("set names utf8mb4");
            self::$connection = $pdo;
            self::$isConnected = true;
        } catch (PDOException $e) {
            throw $e;
        }
        return $pdo;
    }
}
