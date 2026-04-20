<?php
// App/Models/LeaveRequestModel.php

class LeaveRequestModel extends BaseModel {
    //  Create a new leave request for an employee
    public function createRequest(int $employeeId, string $leaveDate, string $reason = ''): bool {
        return $this->execute(
            "INSERT INTO leave_requests (employee_id, leave_date, reason, status, created_at) 
             VALUES (?, ?, ?, 'pending', NOW())",
            [$employeeId, $leaveDate, $reason]
        );
    }
    // Get leave requests for a specific employee
    public function getByEmployee(int $employeeId): array {
        return $this->fetchAll(
            "SELECT lr.*, CONCAT(e.first_name, ' ', e.last_name) AS employee_name, e.employee_code
             FROM leave_requests lr
             JOIN employees e ON lr.employee_id = e.id
             WHERE lr.employee_id = ?
             ORDER BY lr.leave_date DESC",
            [$employeeId]
        );
    }
    // Get all pending leave requests for admin/manager view
    public function getAllPending(): array {
        return $this->fetchAll(
            "SELECT lr.*, CONCAT(e.first_name, ' ', e.last_name) AS employee_name, e.employee_code, d.department_name
             FROM leave_requests lr
             JOIN employees e ON lr.employee_id = e.id
             LEFT JOIN departments d ON e.department_id = d.id
             WHERE lr.status = 'pending'
             ORDER BY lr.leave_date ASC, lr.created_at ASC"
        );
    }   
    // Get all leave requests with optional status filter for admin/manager view
    public function getAll(string $status = ''): array {
        $sql = "SELECT lr.*, CONCAT(e.first_name, ' ', e.last_name) AS employee_name, e.employee_code, d.department_name
                FROM leave_requests lr
                JOIN employees e ON lr.employee_id = e.id
                LEFT JOIN departments d ON e.department_id = d.id
                WHERE 1=1";
        $params = [];
        // Add status filter if provided
        if (!empty($status)) {
            $sql .= " AND lr.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY lr.leave_date DESC, lr.created_at DESC";
        return $this->fetchAll($sql, $params);
    }
    //  Check if a leave request already exists for the employee on the given date
    public function findById(int $id): array|false {
        return $this->fetchOne(
            "SELECT lr.*, CONCAT(e.first_name, ' ', e.last_name) AS employee_name, e.employee_code, d.department_name
             FROM leave_requests lr
             JOIN employees e ON lr.employee_id = e.id
             LEFT JOIN departments d ON e.department_id = d.id
             WHERE lr.id = ?",
            [$id]
        );
    }
    // Approve a leave request and auto-create attendance record with 'leave' status
    public function approve(int $id, int $approvedBy): bool {
        return $this->execute(
            "UPDATE leave_requests SET status = 'approved', approved_by = ?, approved_at = NOW() WHERE id = ?",
            [$approvedBy, $id]
        );
    }
    // Reject a leave request with optional reason
    public function reject(int $id, int $rejectedBy, string $reason = ''): bool {
        return $this->execute(
            "UPDATE leave_requests SET status = 'rejected', rejected_by = ?, rejected_at = NOW(), rejection_reason = ? WHERE id = ?",
            [$rejectedBy, $reason, $id]
        );
    }
    // Check if a leave request already exists for the employee on the given date (excluding rejected requests)
    public function existsForDate(int $employeeId, string $date): bool {
        $result = $this->fetchOne(
            "SELECT id FROM leave_requests WHERE employee_id = ? AND leave_date = ? AND status != 'rejected'",
            [$employeeId, $date]
        );
        return $result !== false;
    }
}
