<?php
namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static $connection;

    public static function connection()
    {
        if (self::$connection) {
            return self::$connection;
        }

        $host = getenv('DB_HOST') ? getenv('DB_HOST') : 'localhost';
        $port = getenv('DB_PORT') ? getenv('DB_PORT') : '3306';
        $database = getenv('DB_DATABASE') ? getenv('DB_DATABASE') : 'cpj_cobranca';
        $user = getenv('DB_USERNAME') ? getenv('DB_USERNAME') : 'root';
        $password = getenv('DB_PASSWORD') ? getenv('DB_PASSWORD') : '';

        $dsn = 'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $database . ';charset=utf8';

        try {
            self::$connection = new PDO($dsn, $user, $password, array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ));
        } catch (PDOException $exception) {
            throw new PDOException('Erro ao conectar no banco de dados.');
        }

        return self::$connection;
    }
}
