<?php
// App/Models/UserModel.php

class UserModel extends BaseModel {
    // Find user by email for authentication
    public function findByEmail(string $email): array|false {
        return $this->fetchOne(
            "SELECT u.*, r.role_name FROM users u 
             JOIN roles r ON u.role_id = r.id 
             WHERE LOWER(u.email) = LOWER(?)",
            [$email]
        );
    }
    // Find user by ID for profile and management
    public function findById(int $id): array|false {
        return $this->fetchOne(
            "SELECT u.*, r.role_name FROM users u 
             JOIN roles r ON u.role_id = r.id 
             WHERE u.id = ?",
            [$id]
        );
    }
    // Get all users with their role names for admin management
    public function getAllUsers(): array {
        return $this->fetchAll(
            "SELECT u.*, r.role_name FROM users u 
             JOIN roles r ON u.role_id = r.id 
             ORDER BY u.name ASC"
        );
    }
    // Create a new user with hashed password
    public function createUser(string $name, string $email, string $password, int $roleId): bool {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        return $this->execute(
            "INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)",
            [$name, $email, $hashed, $roleId]
        );
    }

    // Create user from registration approval - handle both plaintext and already-hashed passwords
    public function createUserFromRegistration(string $name, string $email, string $password, int $roleId): bool {
        // Check if password is already bcrypt hashed (starts with $2a$, $2b$, $2x$, or $2y$)
        if (preg_match('/^\$2[aby]\$/', $password)) {
            // Password is already hashed, use it as-is
            return $this->execute(
                "INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)",
                [$name, $email, $password, $roleId]
            );
        } else {
            // Password is plaintext, hash it
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            return $this->execute(
                "INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)",
                [$name, $email, $hashed, $roleId]
            );
        }
    }
    // Update user details (excluding password)
    public function updateUser(int $id, string $name, string $email, int $roleId): bool {
        return $this->execute(
            "UPDATE users SET name = ?, email = ?, role_id = ? WHERE id = ?",
            [$name, $email, $roleId, $id]
        );
    }
    // Update user password
    public function updatePassword(int $id, string $password): bool {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        return $this->execute(
            "UPDATE users SET password = ? WHERE id = ?",
            [$hashed, $id]
        );
    }
    // Update user email
    public function updateEmail(int $id, string $email): bool {
        return $this->execute(
            "UPDATE users SET email = ? WHERE id = ?",
            [$email, $id]
        );
    }
    // Delete a user by ID
    public function deleteUser(int $id): bool {
        return $this->execute("DELETE FROM users WHERE id = ?", [$id]);
    }
    // Check if email already exists (for registration and profile updates)
    public function emailExists(string $email, int $excludeId = 0): bool {
        $result = $this->fetchOne(
            "SELECT id FROM users WHERE email = ? AND id != ?",
            [$email, $excludeId]
        );
        return $result !== false;
    }
    // Get all roles for dropdowns and management
    public function getAllRoles(): array {
        return $this->fetchAll("SELECT * FROM roles ORDER BY id ASC");
    }
}
