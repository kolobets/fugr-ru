<?php
class Database {
    private $host = 'MySQL-8.4';
    private $db_name = 'fugr';
    private $username = 'fugr';
    private $password = 'oO5iTDG!uZAsw]m(';
    private $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                    "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8",
                    $this->username,
                    $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            http_response_code(500);
            echo json_encode(['error' => 'Database connection error: ' . $exception->getMessage()]);
            exit();
        }

        return $this->conn;
    }
}