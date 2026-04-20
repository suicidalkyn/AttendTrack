<?php
// App/Models/AttendanceModel.php

class AttendanceModel extends BaseModel {
    // Get attendance records for a specific date with employee details
    public function getByDate(string $date): array {
        return $this->fetchAll(
            "SELECT a.*, 
                    CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
                    e.employee_code, d.department_name
             FROM attendance a
             JOIN employees e ON a.employee_id = e.id
             LEFT JOIN departments d ON e.department_id = d.id
             WHERE a.date = ?
             ORDER BY e.last_name ASC, e.first_name ASC",
            [$date]
        );
    }
    // Get today's attendance for a specific employee
    public function getByEmployeeAndDate(int $employeeId, string $date): array|false {
        return $this->fetchOne(
            "SELECT * FROM attendance WHERE employee_id = ? AND date = ?",
            [$employeeId, $date]
        );
    }
    // Get attendance records for an employee within a date range
    public function getByEmployee(int $employeeId, string $from = '', string $to = ''): array {
        $sql = "SELECT a.*, u.name as recorded_by_name 
                FROM attendance a 
                LEFT JOIN users u ON a.recorded_by = u.id
                WHERE a.employee_id = ?";
        $params = [$employeeId];
        // Add date range filters if provided
        if ($from) { $sql .= " AND a.date >= ?"; $params[] = $from; }
        if ($to)   { $sql .= " AND a.date <= ?"; $params[] = $to; }
        $sql .= " ORDER BY a.date DESC";
        return $this->fetchAll($sql, $params);
    }
    // Get attendance records with optional filters for date range, department, and status
    public function getAll(string $from = '', string $to = '', int $deptId = 0, string $status = ''): array {
        $sql = "SELECT a.*, 
                       CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
                       e.employee_code, d.department_name
                FROM attendance a
                JOIN employees e ON a.employee_id = e.id
                LEFT JOIN departments d ON e.department_id = d.id
                WHERE 1=1";
        $params = [];
        // Add filters if provided
        if ($from)   { $sql .= " AND a.date >= ?"; $params[] = $from; }
        if ($to)     { $sql .= " AND a.date <= ?"; $params[] = $to; }
        if ($deptId) { $sql .= " AND e.department_id = ?"; $params[] = $deptId; }
        if ($status) { $sql .= " AND a.status = ?"; $params[] = $status; }
        $sql .= " ORDER BY a.date DESC, e.last_name ASC";
        return $this->fetchAll($sql, $params);
    }
    // Create an attendance record
    public function create(array $data): bool {
        return $this->execute(
            "INSERT INTO attendance (employee_id, date, time_in, time_out, status, remarks, recorded_by) 
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['employee_id'],
                $data['date'],
                isset($data['time_in']) ? ($data['time_in'] ?: null) : null,
                isset($data['time_out']) ? ($data['time_out'] ?: null) : null,
                $data['status'],
                $data['remarks'] ?? null,
                $data['recorded_by']
            ]
        );
    }
    // Update attendance record (used by admins/managers to edit records)
    public function update(int $id, array $data): bool {
        return $this->execute(
            "UPDATE attendance SET time_in = ?, time_out = ?, status = ?, remarks = ? WHERE id = ?",
            [
                $data['time_in'] ?: null,
                $data['time_out'] ?: null,
                $data['status'],
                $data['remarks'] ?? null,
                $id
            ]
        );
    }

    // Update only time_in and status (used by employees when they time in)
    public function updateTimeIn(int $id, string $timeIn, string $status): bool {
        return $this->execute(
            "UPDATE attendance SET time_in = ?, status = ? WHERE id = ?",
            [$timeIn, $status, $id]
        );
    }

    // Update only time_out (used by employees when they time out)
    public function updateTimeOut(int $id, string $timeOut): bool {
        return $this->execute(
            "UPDATE attendance SET time_out = ? WHERE id = ?",
            [$timeOut, $id]
        );
    }
    // Delete an attendance record (used by admins/managers)
    public function delete(int $id): bool {
        return $this->execute("DELETE FROM attendance WHERE id = ?", [$id]);
    }
    // Get a single attendance record by ID with employee details
    public function findById(int $id): array|false {
        return $this->fetchOne(
            "SELECT a.*, CONCAT(e.first_name, ' ', e.last_name) AS employee_name, e.employee_code
             FROM attendance a
             JOIN employees e ON a.employee_id = e.id
             WHERE a.id = ?",
            [$id]
        );
    }

    // ── Dashboard summary counts ──────────────────────────────────────
    public function countByStatusToday(string $status): int {
        $today = date('Y-m-d');
        $result = $this->fetchOne(
            "SELECT COUNT(*) as cnt FROM attendance WHERE date = ? AND status = ?",
            [$today, $status]
        );
        return (int)$result['cnt'];
    }
    // Get total attendance records for today
    public function countTodayTotal(): int {
        $today = date('Y-m-d');
        $result = $this->fetchOne(
            "SELECT COUNT(*) as cnt FROM attendance WHERE date = ?",
            [$today]
        );
        return (int)$result['cnt'];
    }

    // ── Monthly report summary ────────────────────────────────────────
    public function getMonthlySummary(int $employeeId, int $year, int $month): array {
        return $this->fetchAll(
            "SELECT status, COUNT(*) as cnt
             FROM attendance
             WHERE employee_id = ? AND YEAR(date) = ? AND MONTH(date) = ?
             GROUP BY status",
            [$employeeId, $year, $month]
        );
    }
    // Get monthly summary for all employees with optional department filter
    public function getMonthlySummaryForEmployee(int $employeeId, int $year, int $month): array {
        $result = $this->fetchOne(
            "SELECT e.id, CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
                    e.employee_code, d.department_name,
                    SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) AS present,
                    SUM(CASE WHEN a.status = 'absent'  THEN 1 ELSE 0 END) AS absent,
                    SUM(CASE WHEN a.status = 'late'    THEN 1 ELSE 0 END) AS late,
                    SUM(CASE WHEN a.status = 'half-day' THEN 1 ELSE 0 END) AS half_day,
                    SUM(CASE WHEN a.status = 'leave'   THEN 1 ELSE 0 END) AS on_leave,
                    COUNT(a.id) AS total_recorded
             FROM employees e
             LEFT JOIN departments d ON e.department_id = d.id
             LEFT JOIN attendance a ON e.id = a.employee_id 
                  AND YEAR(a.date) = ? AND MONTH(a.date) = ?
             WHERE e.id = ?
             GROUP BY e.id",
            [$year, $month, $employeeId]
        );
        return $result ?: ['id' => $employeeId, 'present' => 0, 'absent' => 0, 'late' => 0, 'half_day' => 0, 'on_leave' => 0, 'total_recorded' => 0];
    }
    // Get monthly summary for all employees with optional department filter
    public function getMonthlyAll(int $year, int $month, int $deptId = 0): array {
        $sql = "SELECT e.id, CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
                       e.employee_code, d.department_name,
                       SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) AS present,
                       SUM(CASE WHEN a.status = 'absent'  THEN 1 ELSE 0 END) AS absent,
                       SUM(CASE WHEN a.status = 'late'    THEN 1 ELSE 0 END) AS late,
                       SUM(CASE WHEN a.status = 'half-day' THEN 1 ELSE 0 END) AS half_day,
                       SUM(CASE WHEN a.status = 'leave'   THEN 1 ELSE 0 END) AS on_leave,
                       COUNT(a.id) AS total_recorded
                FROM employees e
                LEFT JOIN departments d ON e.department_id = d.id
                LEFT JOIN attendance a ON e.id = a.employee_id 
                     AND YEAR(a.date) = ? AND MONTH(a.date) = ?
                WHERE e.status = 'active'";
        $params = [$year, $month];
        // Add department filter if provided
        if ($deptId) { $sql .= " AND e.department_id = ?"; $params[] = $deptId; }
        $sql .= " GROUP BY e.id ORDER BY e.last_name ASC";
        return $this->fetchAll($sql, $params);
    }
    // Bulk create attendance records (used for auto-creating records from approved requests)
    public function bulkCreate(array $records): void {
        // For each record, check if an attendance already exists for that employee and date to avoid duplicates
        foreach ($records as $r) {
            $existing = $this->getByEmployeeAndDate($r['employee_id'], $r['date']);
            // If no existing record, create a new one
            if (!$existing) {
                $this->create($r);
            }
        }
    }
}
