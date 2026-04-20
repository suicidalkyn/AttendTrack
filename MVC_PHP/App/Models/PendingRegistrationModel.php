<?php
// App/Models/PendingRegistrationModel.php

class PendingRegistrationModel extends BaseModel {
    
    // Create a new pending registration
    public function create(array $data): bool {
        return $this->execute(
            "INSERT INTO pending_registrations (email, password, first_name, last_name, phone, department_id, position, status) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['email'],
                $data['password'],
                $data['first_name'] ?? null,
                $data['last_name'] ?? null,
                $data['phone'] ?? null,
                $data['department_id'] ?? null,
                $data['position'] ?? null,
                $data['status'] ?? 'pending_form'
            ]
        );
    }
    
    // Find by email
    public function findByEmail(string $email): array|false {
        return $this->fetchOne(
            "SELECT * FROM pending_registrations WHERE LOWER(email) = LOWER(?)",
            [$email]
        );
    }
    
    // Find by ID
    public function findById(int $id): array|false {
        return $this->fetchOne(
            "SELECT * FROM pending_registrations WHERE id = ?",
            [$id]
        );
    }
    
    // Update registration
    public function update(int $id, array $data): bool {
        $fields = [];
        $values = [];
        // Only allow updating specific fields
        foreach ($data as $key => $value) {
            // Only allow updating specific fields
            if (in_array($key, ['email', 'password', 'first_name', 'last_name', 'phone', 'department_id', 'position', 'employee_code', 'otp_code', 'otp_verified', 'status'])) {
                $fields[] = "$key = ?";
                $values[] = $value;
            }
        }
        // If no valid fields to update, return false
        if (empty($fields)) return false;
        
        $values[] = $id;
        return $this->execute("UPDATE pending_registrations SET " . implode(", ", $fields) . ", updated_at = NOW() WHERE id = ?", $values);
    }
    
    // Get all pending approvals for staff
    public function getPendingApprovals(): array {
        return $this->fetchAll(
            "SELECT p.*, d.department_name FROM pending_registrations p 
             LEFT JOIN departments d ON p.department_id = d.id
             WHERE p.status IN ('pending_form', 'pending_approval')
             ORDER BY p.created_at DESC"
        );
    }
    
    // Set OTP
    public function setOtp(int $id, string $otpCode): bool {
        return $this->execute(
            "UPDATE pending_registrations SET otp_code = ?, otp_sent_at = NOW(), status = 'pending_otp' WHERE id = ?",
            [$otpCode, $id]
        );
    }
    
    // Verify OTP
    public function verifyOtp(int $id, string $otpCode): bool {
        $result = $this->fetchOne(
            "SELECT * FROM pending_registrations WHERE id = ? AND otp_code = ?",
            [$id, $otpCode]
        );
        // If OTP does not match, return false
        if (!$result) return false;
        
        return $this->execute(
            "UPDATE pending_registrations SET otp_verified = 1, status = 'pending_approval' WHERE id = ?",
            [$id]
        );
    }
    
    // Delete by email (after approval)
    public function deleteByEmail(string $email): bool {
        return $this->execute("DELETE FROM pending_registrations WHERE email = ?", [$email]);
    }
    
    // Check if email exists in pending
    public function emailExists(string $email): bool {
        $result = $this->fetchOne("SELECT id FROM pending_registrations WHERE email = ?", [$email]);
        return $result !== false;
    }
}
