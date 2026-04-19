<?php
class Database
{
    private const HOST = 'localhost';
    private const USER = 'root';
    private const PASS = '';
    private const NAME = 'usuarios';

    private static ?mysqli $connection = null;

    public static function getConnection(): mysqli
    {
        if (self::$connection === null) {
            self::$connection = new mysqli(self::HOST, self::USER, self::PASS, self::NAME);

            if (self::$connection->connect_error) {
                die('Error de conexión: ' . self::$connection->connect_error);
            }

            self::$connection->set_charset('utf8mb4');
        }

        return self::$connection;
    }
}
