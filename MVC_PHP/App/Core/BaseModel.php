<?php
// App/Core/BaseModel.php
class BaseModel {
    // Common properties and methods for all models
    protected PDO $db;
    // Initialize database connection in constructor
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    // Common method to execute a query with parameters and return the statement
    protected function query(string $sql, array $params = []): PDOStatement {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    // Common methods to fetch results
    protected function fetchAll(string $sql, array $params = []): array {
        return $this->query($sql, $params)->fetchAll();
    }
    // Fetch a single record
    protected function fetchOne(string $sql, array $params = []): array|false {
        return $this->query($sql, $params)->fetch();
    }
    //  Execute a query that doesn't return results (e.g. INSERT, UPDATE, DELETE)
    protected function execute(string $sql, array $params = []): bool {
        return $this->query($sql, $params)->rowCount() > 0;
    }
    // Get last inserted ID
    protected function lastInsertId(): string {
        return $this->db->lastInsertId();
    }
}
