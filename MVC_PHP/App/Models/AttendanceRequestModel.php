<?php
// App/Models/AttendanceRequestModel.php

class AttendanceRequestModel extends BaseModel {
    // Create a new attendance request for an employee
    public function createRequest(int $employeeId, string $requestDate, string $requestTime, string $timezone = 'UTC', string $reason = ''): bool {
        return $this->execute(
            "INSERT INTO attendance_requests (employee_id, request_date, request_time, timezone, reason, status, created_at) 
             VALUES (?, ?, ?, ?, ?, 'pending', NOW())",
            [$employeeId, $requestDate, $requestTime, $timezone, $reason]
        );
    }
    // Get attendance requests for a specific employee
    public function getByEmployee(int $employeeId): array {
        return $this->fetchAll(
            "SELECT ar.*, CONCAT(e.first_name, ' ', e.last_name) AS employee_name, e.employee_code
             FROM attendance_requests ar
             JOIN employees e ON ar.employee_id = e.id
             WHERE ar.employee_id = ?
             ORDER BY ar.request_date DESC",
            [$employeeId]
        );
    }
    // Get all pending attendance requests for admin/manager view
    public function getAllPending(): array {
        return $this->fetchAll(
            "SELECT ar.*, CONCAT(e.first_name, ' ', e.last_name) AS employee_name, e.employee_code, d.department_name
             FROM attendance_requests ar
             JOIN employees e ON ar.employee_id = e.id
             LEFT JOIN departments d ON e.department_id = d.id
             WHERE ar.status = 'pending'
             ORDER BY ar.request_date ASC, ar.created_at ASC"
        );
    }
    // Get all attendance requests with optional status filter for admin/manager view
    public function getAll(string $status = ''): array {
        $sql = "SELECT ar.*, CONCAT(e.first_name, ' ', e.last_name) AS employee_name, e.employee_code, d.department_name
                FROM attendance_requests ar
                JOIN employees e ON ar.employee_id = e.id
                LEFT JOIN departments d ON e.department_id = d.id
                WHERE 1=1";
        $params = [];
        // Add status filter if provided
        if (!empty($status)) {
            $sql .= " AND ar.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY ar.request_date DESC, ar.created_at DESC";
        return $this->fetchAll($sql, $params);
    }
    //  Check if an attendance request already exists for the employee on the given date
    public function findById(int $id): array|false {
        return $this->fetchOne(
            "SELECT ar.*, CONCAT(e.first_name, ' ', e.last_name) AS employee_name, e.employee_code, d.department_name
             FROM attendance_requests ar
             JOIN employees e ON ar.employee_id = e.id
             LEFT JOIN departments d ON e.department_id = d.id
             WHERE ar.id = ?",
            [$id]
        );
    }
    // Approve an attendance request
    public function approve(int $id, int $approvedBy): bool {
        return $this->execute(
            "UPDATE attendance_requests SET status = 'approved', approved_by = ?, approved_at = NOW() WHERE id = ?",
            [$approvedBy, $id]
        );
    }
    // Reject an attendance request with optional reason
    public function reject(int $id, int $rejectedBy, string $reason = ''): bool {
        return $this->execute(
            "UPDATE attendance_requests SET status = 'rejected', rejected_by = ?, rejected_at = NOW(), rejection_reason = ? WHERE id = ?",
            [$rejectedBy, $reason, $id]
        );
    }
    // Check if an attendance request already exists for the employee on the given date
    public function existsForDate(int $employeeId, string $date): bool {
        $result = $this->fetchOne(
            "SELECT id FROM attendance_requests WHERE employee_id = ? AND request_date = ? AND status != 'rejected'",
            [$employeeId, $date]
        );
        return !empty($result);
    }
    // Get total pending attendance requests count
    public function getByEmployeeAndDate(int $employeeId, string $date): array|false {
        return $this->fetchOne(
            "SELECT * FROM attendance_requests WHERE employee_id = ? AND request_date = ?",
            [$employeeId, $date]
        );
    }
}
