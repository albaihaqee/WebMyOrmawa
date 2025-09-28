<?php
class Database {
    private $host = 'localhost';
    private $dbname = 'myormawa_db';
    private $username = 'root';
    private $password = '';
    private $pdo;
    private static $instance = null;
    
    private function __construct() {
        try {
            $this->pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            throw new Exception("Database connection failed");
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    public function saveContact($data) {
        try {
            $sql = "INSERT INTO contacts (name, email, message, created_at) VALUES (?, ?, ?, NOW())";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$data['name'], $data['email'], $data['message']]);
        } catch (PDOException $e) {
            error_log("Error saving contact: " . $e->getMessage());
            return false;
        }
    }
    
    public function getStatistics() {
        // Return mock data or fetch from database
        return [
            'organizations' => 50,
            'events' => 500,
            'students' => 5000,
            'satisfaction' => 98
        ];
    }
}
?>