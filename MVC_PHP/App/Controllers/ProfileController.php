<?php
// App/Controllers/ProfileController.php

class ProfileController extends BaseController {
    // Models used in this controller
    private EmployeeModel $employeeModel;
    private AttendanceModel $attendanceModel;
    private UserModel $userModel;
    // Initialize models in constructor
    public function __construct() {
        $this->employeeModel = new EmployeeModel();
        $this->attendanceModel = new AttendanceModel();
        $this->userModel = new UserModel();
    }
    // View profile with attendance records and statistics
    public function index(): void {
        $this->requireLogin();

        $userEmail = $_SESSION['user_email'] ?? '';
        $employee = null;
        $user = null;
        
        // Try to find employee by email
        if ($userEmail) {
            $employee = $this->employeeModel->findByEmail($userEmail);
            $user = $this->userModel->findByEmail($userEmail);
        }

        // If no employee found but is a user, just show user account
        if (!$employee && !$user) {
            $this->redirect('/dashboard?error=Your+account+information+not+found');
        }

        // Get attendance records for current month (only if employee exists)
        $from = date('Y-m-01');
        $to = date('Y-m-d');
        $attendanceRecords = [];
        // If employee record exists, fetch attendance records for the date range
        if ($employee) {
            $attendanceRecords = $this->attendanceModel->getByEmployee($employee['id'], $from, $to);
        }

        // Calculate statistics
        $stats = $this->calculateStats($attendanceRecords);

        $this->view('profile.index', [
            'title' => 'My Profile',
            'employee' => $employee,
            'user' => $user,
            'attendanceRecords' => $attendanceRecords,
            'stats' => $stats,
            'from' => $from,
            'to' => $to,
        ]);
    }
    // Helper function to calculate attendance statistics
    private function calculateStats(array $records): array {
        $stats = [
            'total' => count($records),
            'present' => 0,
            'absent' => 0,
            'late' => 0,
            'half_day' => 0,
            'leave' => 0,
        ];
        // Count each status in the records
        foreach ($records as $record) {
            match($record['status']) {
                'present' => $stats['present']++,
                'absent' => $stats['absent']++,
                'late' => $stats['late']++,
                'half-day' => $stats['half_day']++,
                'leave' => $stats['leave']++,
                default => null
            };
        }

        return $stats;
    }
    // View attendance records with date range filter
    public function attendance(): void {
        $this->requireLogin();

        $userEmail = $_SESSION['user_email'] ?? '';
        $employee = null;
        // Try to find employee by email
        if ($userEmail) {
            $employee = $this->employeeModel->findByEmail($userEmail);
        }
        // Validate employee record
        if (!$employee) {
            $this->redirect('/dashboard?error=Your+employee+record+not+found');
        }
        // Get date range from query parameters or default to current month
        $from = $_GET['from'] ?? date('Y-m-01');
        $to = $_GET['to'] ?? date('Y-m-d');
        $attendanceRecords = $this->attendanceModel->getByEmployee($employee['id'], $from, $to);
        //  Render attendance view with records and date range
        $this->view('profile.attendance', [
            'title' => 'My Attendance Records',
            'employee' => $employee,
            'attendanceRecords' => $attendanceRecords,
            'from' => $from,
            'to' => $to,
        ]);
    }
    // Change password functionality for all users
    public function changePassword(): void {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'] ?? null;
        $oldPassword = $_POST['old_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        //  Validate input
        if (empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {
            $this->json(['error' => 'All fields are required']);
        }
        
        // Verify old password
        $user = $this->userModel->findById($userId);
        if (!$user || !password_verify($oldPassword, $user['password'])) {
            $this->json(['error' => 'Current password is incorrect']);
        }
        // Validate new password and confirmation
        if ($newPassword !== $confirmPassword) {
            $this->json(['error' => 'New passwords do not match']);
        }
        // Optional: Add more password strength validation here (length, complexity, etc.)
        if (strlen($newPassword) < 6) {
            $this->json(['error' => 'Password must be at least 6 characters']);
        }
        // Optional: Add more password strength validation here (length, complexity, etc.)
        if ($oldPassword === $newPassword) {
            $this->json(['error' => 'New password must be different from current password']);
        }
        
        $this->userModel->updatePassword($userId, $newPassword);
        $this->json(['success' => 'Password updated successfully']);
    }
    // Edit profile information (name, email) for all users
    public function edit(): void {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'] ?? null;
        $user = $this->userModel->findById($userId);
        //  Validate user record
        if (!$user) {
            $this->redirect('/profile?error=User+not+found');
        }

        // Get employee data if available
        $userEmail = $_SESSION['user_email'] ?? '';
        $employee = null;
        if ($userEmail) {
            $employee = $this->employeeModel->findByEmail($userEmail);
        }

        // Get all departments for dropdown
        $departments = $this->employeeModel->getAllDepartments();

        $this->view('profile.edit', [
            'title' => 'Edit Profile',
            'user' => $user,
            'employee' => $employee,
            'departments' => $departments,
        ]);
    }
    // Handle profile update submission
    public function updateProfile(): void {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'] ?? null;
        $userEmail = $_SESSION['user_email'] ?? '';
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $departmentId = $_POST['department_id'] ?? null;
        $position = trim($_POST['position'] ?? '');
        $errors = [];
        
        // Validate input
        if (empty($name)) {
            $errors[] = 'Name is required.';
        }
        if (empty($email)) {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } elseif ($this->userModel->emailExists($email, $userId)) {
            $errors[] = 'This email address is already in use.';
        }
        
        // Update profile if no errors
        if (empty($errors)) {
            $this->userModel->updateUser($userId, $name, $email, $_SESSION['role_id']);
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            
            // Update employee data if employee record exists
            $employee = $this->employeeModel->findByEmail($userEmail);
            if ($employee) {
                $this->employeeModel->updateEmployee($employee['id'], [
                    'employee_code' => $employee['employee_code'],
                    'first_name' => $employee['first_name'],
                    'last_name' => $employee['last_name'],
                    'email' => $email,
                    'phone' => $phone,
                    'department_id' => $departmentId,
                    'position' => $position,
                    'status' => $employee['status'],
                ]);
            }
            
            $this->redirect('/profile?success=Profile+updated+successfully');
        } else {
            $user = $this->userModel->findById($userId);
            $employee = $this->employeeModel->findByEmail($userEmail);
            $departments = $this->employeeModel->getAllDepartments();
            $this->view('profile.edit', [
                'title' => 'Edit Profile',
                'user' => $user,
                'employee' => $employee,
                'departments' => $departments,
                'errors' => $errors,
            ]);
        }
    }
}
