<?php

class conexion
{
    private string $host = '127.0.0.1';
    private string $port = '3306';
    private string $dbName = 'cartolimp_bd';
    private string $charset = 'utf8mb4';
    private string $user = 'root';
    private string $pass = '';

    protected ?PDO $conn = null;

    public function conectarBD(): PDO
    {
        if ($this->conn === null) {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbName};charset={$this->charset}";
            $this->conn = new PDO($dsn, $this->user, $this->pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
            ]);
        }
        return $this->conn;
    }

    public function desconectarBD(): void
    {
        $this->conn = null;
    }

    public function beginTransaction(): void
    {
        $this->conectarBD()->beginTransaction();
    }

    public function commit(): void
    {
        if ($this->conn !== null && $this->conn->inTransaction()) {
            $this->conn->commit();
        }
    }

    public function rollBack(): void
    {
        if ($this->conn !== null && $this->conn->inTransaction()) {
            $this->conn->rollBack();
        }
    }
}
