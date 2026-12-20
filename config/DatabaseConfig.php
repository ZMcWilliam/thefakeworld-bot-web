<?php
class DatabaseConfig {
    private string $host;
    private string $user;
    private string $password;
    private string $database;

    private ?mysqli $connection = null;

    public function __construct(string $host, string $user, string $password, string $database) {
        $this->host = $host;
        $this->user = $user;
        $this->password = $password;
        $this->database = $database;
    }

    public function getConnection(): mysqli {
        if ($this->connection === null) {
            $connection = mysqli_connect($this->host, $this->user, $this->password, $this->database);
            if ($connection === false) {
                throw new Exception("Failed to connect to database '{$this->database}' on '{$this->host}': " . mysqli_connect_error());
            }
            $this->connection = $connection;
        }

        return $this->connection;
    }
}
