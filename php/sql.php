<?php

class mysql
{
    private \mysqli $connection;
    private string $database_hostname;
    private string $database_username;
    private string $database_password;
    private string $database_name;
    
    public function __construct(string $database_hostname, string $database_username, string $database_password, string $database_name = "") {
        $this->database_hostname = $database_hostname;
        $this->database_username = $database_username;
        $this->database_password = $database_password;
        $this->database_name = $database_name;
    }

    public function connection(): bool{
        $this->connection = ($this->database_name == "") ? mysqli_connect(
                $this->database_hostname, $this->database_username, 
                $this->database_password) : 
                mysqli_connect($this->database_hostname, $this->database_username, 
                $this->database_password, $this->database_name);
        if (!$this->connection) return false;
        return true;
    }

    public function use_database(string $database_name): bool {
        return $this->connection->select_db($database_name);
    }

    public function insert(string $query, string $types = "", array $variables = []): bool {
        // TODO: Null args case
        $stmt = $this->connection->prepare($query);
        $args = [$types];
        $args = array_merge($args, $variables);
        call_user_func_array([$stmt, 'bind_param'], $args);
        return $stmt->execute();
    }

    public function select(string $query, string $types = "", array $variables = []): mysqli_result | bool {
        // TODO: Null args case
        $stmt = $this->connection->prepare($query);
        $args = [$types];
        $args = array_merge($args, $variables);
        call_user_func_array([$stmt, 'bind_param'], $args);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function disconnection(): void {
        $this->connection->close();
    }
}
