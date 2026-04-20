<?php
// App/Models/EmployeeModel.php

class EmployeeModel extends BaseModel {
    // Get all employees with their department names
    public function getAllEmployees(): array {
        return $this->fetchAll(
            "SELECT e.*, d.department_name FROM employees e 
             LEFT JOIN departments d ON e.department_id = d.id 
             ORDER BY e.last_name ASC, e.first_name ASC"
        );
    }
    // Get only active employees with their department names
    public function getActiveEmployees(): array {
        return $this->fetchAll(
            "SELECT e.*, d.department_name FROM employees e 
             LEFT JOIN departments d ON e.department_id = d.id 
             WHERE e.status = 'active'
             ORDER BY e.last_name ASC, e.first_name ASC"
        );
    }
    // Get active employees by department
    public function getByDepartment(int $departmentId): array {
        return $this->fetchAll(
            "SELECT e.*, d.department_name FROM employees e 
             LEFT JOIN departments d ON e.department_id = d.id 
             WHERE e.department_id = ? AND e.status = 'active'
             ORDER BY e.last_name ASC, e.first_name ASC",
            [$departmentId]
        );
    }
    // Get employee details by ID
    public function findById(int $id): array|false {
        return $this->fetchOne(
            "SELECT e.*, d.department_name FROM employees e 
             LEFT JOIN departments d ON e.department_id = d.id 
             WHERE e.id = ?",
            [$id]
        );
    }
    // Create a new employee record
    public function createEmployee(array $data): bool {
        return $this->execute(
            "INSERT INTO employees 
             (employee_code, first_name, last_name, email, phone, department_id, position, status) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['employee_code'],
                $data['first_name'],
                $data['last_name'],
                $data['email'],
                $data['phone'],
                $data['department_id'] ?: null,
                $data['position'],
                $data['status'] ?? 'active'
            ]
        );
    }
    // Update an existing employee record
    public function updateEmployee(int $id, array $data): bool {
        return $this->execute(
            "UPDATE employees SET 
             employee_code = ?, first_name = ?, last_name = ?, email = ?,
             phone = ?, department_id = ?, position = ?, status = ?
             WHERE id = ?",
            [
                $data['employee_code'],
                $data['first_name'],
                $data['last_name'],
                $data['email'],
                $data['phone'],
                $data['department_id'] ?: null,
                $data['position'],
                $data['status'],
                $id
            ]
        );
    }
    // Delete an employee record
    public function deleteEmployee(int $id): bool {
        return $this->execute("DELETE FROM employees WHERE id = ?", [$id]);
    }
    // Find employee by email (used for profile and attendance linking)
    public function findByEmail(string $email): array|false {
        return $this->fetchOne(
            "SELECT e.*, d.department_name FROM employees e 
             LEFT JOIN departments d ON e.department_id = d.id 
             WHERE e.email = ?",
            [$email]
        );
    }
    //  Check if an employee code already exists (for validation)
    public function codeExists(string $code, int $excludeId = 0): bool {
        $result = $this->fetchOne(
            "SELECT id FROM employees WHERE employee_code = ? AND id != ?",
            [$code, $excludeId]
        );
        return $result !== false;
    }
    //  Check if an email already exists (for validation)
    public function countTotal(): int {
        $result = $this->fetchOne("SELECT COUNT(*) as cnt FROM employees");
        return (int)$result['cnt'];
    }
    //  Check if an email already exists (for validation)
    public function countActive(): int {
        $result = $this->fetchOne("SELECT COUNT(*) as cnt FROM employees WHERE status = 'active'");
        return (int)$result['cnt'];
    }
    // Get all departments for dropdowns and management
    public function getAllDepartments(): array {
        return $this->fetchAll("SELECT * FROM departments ORDER BY department_name ASC");
    }
    // Get department details by ID
    public function getDepartmentById(int $id): array|false {
        return $this->fetchOne("SELECT * FROM departments WHERE id = ?", [$id]);
    }
    //  Create a new department
    public function createDepartment(string $name, string $description): bool {
        return $this->execute(
            "INSERT INTO departments (department_name, description) VALUES (?, ?)",
            [$name, $description]
        );
    }
    // Update an existing department
    public function updateDepartment(int $id, string $name, string $description): bool {
        return $this->execute(
            "UPDATE departments SET department_name = ?, description = ? WHERE id = ?",
            [$name, $description, $id]
        );
    }
    // Delete a department (only if no employees are assigned to it)
    public function deleteDepartment(int $id): bool {
        return $this->execute("DELETE FROM departments WHERE id = ?", [$id]);
    }
}
