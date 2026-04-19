<?php
class Database
{
    private string $host = 'localhost';
    private string $dbName = 'visitas_db';
    private string $user = 'root';
    private string $password = '';
    private ?mysqli $connection = null;

    public function getConnection(): mysqli
    {
        if ($this->connection === null) {
            $this->connection = new mysqli($this->host, $this->user, $this->password, $this->dbName);
            if ($this->connection->connect_error) {
                throw new RuntimeException('Error de conexión: ' . $this->connection->connect_error);
            }
            $this->connection->set_charset('utf8mb4');
        }

        return $this->connection;
    }
}
