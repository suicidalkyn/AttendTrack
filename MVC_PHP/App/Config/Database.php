<?php
class Database {
    private static $instance = null;
    private $connection;

    private $host     = 'localhost';
    private $dbname   = 'attendance_db';
    private $username = 'root';
    private $password = '';
    private $charset  = 'utf8mb4';
    // Private constructor to prevent direct instantiation
    private function __construct() {
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            die('<h2>Database Error</h2><p>' . $e->getMessage() . '</p>');
        }
    }
    // Singleton pattern to get the database instance
    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    // Method to get the PDO connection
    public function getConnection(): PDO {
        return $this->connection;
    }
}
