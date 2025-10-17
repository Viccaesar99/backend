<?php
namespace App\Config;

use PDO;
use PDOException;

class DataBase {
    private static $instance = null;

    public static function getConnection(){
        if (self::$instance == null) {
            $host = $_ENV['DB_HOST'];
            $user = $_ENV['DB_USER'];
            $pass = $_ENV['DB_PASS'];
            $dbname = $_ENV['DB_NAME'];

            try {
                self::$instance = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass, [PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION]);
            }catch (PDOException $e) {
                die("Error: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}
?>