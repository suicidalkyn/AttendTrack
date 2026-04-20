<?php
// App/Controllers/RegistrationApprovalController.php

class RegistrationApprovalController extends BaseController {
    // Models used in this controller
    private PendingRegistrationModel $pendingModel;
    private UserModel $userModel;
    private EmployeeModel $employeeModel;
    // Initialize models in constructor
    public function __construct() {
        $this->pendingModel = new PendingRegistrationModel();
        $this->userModel = new UserModel();
        $this->employeeModel = new EmployeeModel();
    }

    // View pending registrations
    public function index(): void {
        $this->requireRole([1, 2]);
        // Fetch all pending registrations to display in the view
        $pending = $this->pendingModel->getPendingApprovals();

        $this->view('admin.registration-approvals', [
            'title' => 'Pending Registration Approvals',
            'pending' => $pending,
            'success' => $_GET['success'] ?? '',
            'error' => $_GET['error'] ?? '',
        ]);
    }

    // Approve a registration
    public function approve(string $id): void {
        $this->requireRole([1, 2]);
        $id = (int)$id;
        // Find the pending registration by ID
        $pending = $this->pendingModel->findById($id);
        if (!$pending) {
            $this->redirect('/registration-approvals?error=Registration+not+found');
            return;
        }

        // Generate unique employee code if not set
        $employeeCode = $pending['employee_code'] ?? $this->generateEmployeeCode();

        // Create employee record
        $employeeData = [
            'employee_code' => $employeeCode,
            'first_name' => $pending['first_name'] ?? '',
            'last_name' => $pending['last_name'] ?? '',
            'email' => $pending['email'],
            'phone' => $pending['phone'] ?? '',
            'department_id' => $pending['department_id'] ?? null,
            'position' => $pending['position'] ?? '',
            'status' => 'active'
        ];
        // Validate employee data before creation
        if (!$this->employeeModel->createEmployee($employeeData)) {
            $this->redirect('/registration-approvals?error=Failed+to+create+employee+record');
            return;
        }

        // Create user account - createUser() will hash the plaintext password
        if (!$this->userModel->createUser($pending['first_name'] . ' ' . $pending['last_name'], $pending['email'], $pending['password'], 3)) {
            $this->redirect('/registration-approvals?error=Failed+to+create+user+account');
            return;
        }

        // Delete pending registration
        $this->pendingModel->deleteByEmail($pending['email']);
        // Redirect back with success message
        $this->redirect('/registration-approvals?success=Registration+approved+for+' . htmlspecialchars($pending['first_name'] . ' ' . $pending['last_name']));
    }

    // Reject a registration
    public function reject(string $id): void {
        $this->requireRole([1, 2]);
        $id = (int)$id;
        // Find the pending registration by ID
        $pending = $this->pendingModel->findById($id);
        if (!$pending) {
            $this->redirect('/registration-approvals?error=Registration+not+found');
            return;
        }
        
        // Mark as rejected using direct database update
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE pending_registrations SET status = 'rejected', updated_at = NOW() WHERE id = ?");
        $success = $stmt->execute([$id]);
        
        if (!$success) {
            $this->redirect('/registration-approvals?error=Failed+to+reject+registration');
            return;
        }
        
        // Redirect back with success message
        $this->redirect('/registration-approvals?success=Registration+rejected+for+' . htmlspecialchars($pending['first_name'] . ' ' . $pending['last_name']));
    }

    // Generate unique employee code
    private function generateEmployeeCode(): string {
        $db = Database::getInstance()->getConnection();
        
        // Find the highest numbered employee code
        $stmt = $db->prepare(
            "SELECT employee_code FROM employees 
             WHERE employee_code REGEXP '^EMP-[0-9]+$' 
             ORDER BY CAST(SUBSTRING(employee_code, 5) AS UNSIGNED) DESC 
             LIMIT 1"
        );
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $nextNumber = 1;
        if ($result) {
            $lastNum = (int)substr($result['employee_code'], 4);
            $nextNumber = $lastNum + 1;
        }
        
        return 'EMP-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
