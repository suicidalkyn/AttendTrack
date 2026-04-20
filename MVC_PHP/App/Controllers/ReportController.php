<?php
// App/Controllers/ReportController.php

class ReportController extends BaseController {
    // Models used in this controller
    private AttendanceModel $attendanceModel;
    private EmployeeModel   $employeeModel;
    // Initialize models in constructor
    public function __construct() {
        $this->attendanceModel = new AttendanceModel();
        $this->employeeModel   = new EmployeeModel();
    }
    // Monthly attendance report for staff and admin, and personal report for viewers
    public function monthly(): void {
        $this->requireLogin();
        // Get filter parameters with defaults
        $year   = (int)($_GET['year']    ?? date('Y'));
        $month  = (int)($_GET['month']   ?? date('n'));
        $deptId = (int)($_GET['dept_id'] ?? 0);

        // Viewers can only see their own attendance report
        if ($_SESSION['role_id'] == 3) {
            $userEmail = $_SESSION['user_email'] ?? '';
            $employee = $userEmail ? $this->employeeModel->findByEmail($userEmail) : null;
            // If no employee record found, redirect back with error
            if (!$employee) {
                $this->redirect('/dashboard?error=Your+employee+record+not+found');
            }
            $summary = [$this->attendanceModel->getMonthlySummaryForEmployee($employee['id'], $year, $month)];
            $departments = [];
        } 
        // Staff and Admin can see reports for all employees, optionally filtered by department
        else {
            $summary     = $this->attendanceModel->getMonthlyAll($year, $month, $deptId);
            $departments = $this->employeeModel->getAllDepartments();
        }
        // Render the monthly report view with the fetched data
        $this->view('reports.monthly', [
            'title'       => 'Monthly Report',
            'summary'     => $summary,
            'departments' => $departments,
            'year'        => $year,
            'month'       => $month,
            'deptId'      => $deptId,
            'isViewerReport' => $_SESSION['role_id'] == 3,
        ]);
    }
    // User management interface for Admins
    public function users(): void {
        $this->requireRole([1]);
        $userModel = new UserModel();
        $this->view('reports.users', [
            'title' => 'User Management',
            'users' => $userModel->getAllUsers(),
            'roles' => $userModel->getAllRoles(),
            'success' => $_GET['success'] ?? '',
            'error'   => $_GET['error']   ?? '',
        ]);
    }
    // Handle user update submission
    public function updateUser(string $id): void {
        $this->requireRole([1]);
        $id        = (int)$id;
        $userModel = new UserModel();

        $name   = trim($_POST['name']    ?? '');
        $email  = trim($_POST['email']   ?? '');
        $roleId = (int)($_POST['role_id'] ?? 3);
        //  Validate input
        if ($userModel->emailExists($email, $id)) {
            $this->redirect('/users?error=Email+already+taken');
        }

        $userModel->updateUser($id, $name, $email, $roleId);
        // If password is provided, update it as well
        if (!empty($_POST['password'])) {
            $userModel->updatePassword($id, $_POST['password']);
        }
        // Redirect back with success message
        $this->redirect('/users?success=User+updated+successfully');
    }
    // Handle user deletion
    public function deleteUser(string $id): void {
        $this->requireRole([1]);
        $id = (int)$id;
        // Prevent admin from deleting their own account
        if ($id === $_SESSION['user_id']) {
            $this->redirect('/users?error=Cannot+delete+yourself');
        }
        (new UserModel())->deleteUser($id);
        $this->redirect('/users?success=User+deleted');
    }
}
