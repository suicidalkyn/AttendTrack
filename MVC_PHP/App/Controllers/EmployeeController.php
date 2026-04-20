<?php
// App/Controllers/EmployeeController.php
// Controller for managing employees and departments, accessible by Admin and Staff
class EmployeeController extends BaseController {
    // Models used in this controller
    private EmployeeModel $employeeModel;
    private UserModel $userModel;
    // Initialize models in constructor
    public function __construct() {
        $this->employeeModel = new EmployeeModel();
        $this->userModel = new UserModel();
    }
    // List all employees
    public function index(): void {
        $this->requireLogin();
        $success = $_GET['success'] ?? '';
        $error   = $_GET['error']   ?? '';
        // Render employee list view
        $this->view('employees.index', [
            'title'     => 'Employees',
            'employees' => $this->employeeModel->getAllEmployees(),
            'success'   => $success,
            'error'     => $error,
        ]);
    }
    // Show form to create new employee
    public function create(): void {
        $this->requireRole([1, 2]);
        $this->view('employees.create', [
            'title'       => 'Add Employee',
            'departments' => $this->employeeModel->getAllDepartments(),
        ]);
    }
    // Store new employee and optionally create user account if email is provided
    public function store(): void {
        $this->requireRole([1, 2]);
        $data   = $_POST;
        $errors = [];
        // Validate input
        if (empty($data['employee_code'])) $errors[] = 'Employee code is required.';
        if (empty($data['first_name']))    $errors[] = 'First name is required.';
        if (empty($data['last_name']))     $errors[] = 'Last name is required.';
        if ($this->employeeModel->codeExists($data['employee_code'])) {
            $errors[] = 'Employee code already exists.';
        }
        // If email is provided, check if it's already used by another user
        if (empty($errors)) {
            $this->employeeModel->createEmployee($data);
            
            // Auto-create user account if email is provided
            if (!empty($data['email']) && !$this->userModel->emailExists($data['email'])) {
                $fullName = $data['first_name'] . ' ' . $data['last_name'];
                // Generate a default password from employee code
                $defaultPassword = 'Employee@' . str_pad($data['employee_code'], 4, '0', STR_PAD_LEFT);
                $this->userModel->createUser($fullName, $data['email'], $defaultPassword, 3);
            }
            // Redirect to employee list with success message
            $this->redirect('/employees?success=Employee+added+successfully');
        } else {
            $this->view('employees.create', [
                'title'       => 'Add Employee',
                'departments' => $this->employeeModel->getAllDepartments(),
                'errors'      => $errors,
                'old'         => $data,
            ]);
        }
    }
    // Show edit form for an employee
    public function edit(string $id): void {
        $this->requireRole([1, 2]);
        $id       = (int)$id;
        $employee = $this->employeeModel->findById($id);
        // If employee record not found, redirect back with error
        if (!$employee) { $this->redirect('/employees?error=Employee+not+found'); }
        // Get associated user account if email exists
        $user = $employee['email'] ? $this->userModel->findByEmail($employee['email']) : false;
        // Render edit view
        $this->view('employees.edit', [
            'title'       => 'Edit Employee',
            'employee'    => $employee,
            'user'        => $user,
            'departments' => $this->employeeModel->getAllDepartments(),
        ]);
    }
    // Update employee details
    public function update(string $id): void {
        $this->requireRole([1, 2]);
        $id     = (int)$id;
        $data   = $_POST;
        $errors = [];
        // Validate input
        if (empty($data['employee_code'])) $errors[] = 'Employee code is required.';
        if (empty($data['first_name']))    $errors[] = 'First name is required.';
        if (empty($data['last_name']))     $errors[] = 'Last name is required.';
        if ($this->employeeModel->codeExists($data['employee_code'], $id)) {
            $errors[] = 'Employee code already taken.';
        }
        // If email is provided, check if it's already used by another user
        if (empty($errors)) {
            $this->employeeModel->updateEmployee($id, $data);
            $this->redirect('/employees?success=Employee+updated+successfully');
        } else {
            $employee = $this->employeeModel->findById($id);
            $this->view('employees.edit', [
                'title'       => 'Edit Employee',
                'employee'    => $employee,
                'departments' => $this->employeeModel->getAllDepartments(),
                'errors'      => $errors,
            ]);
        }
    }
    // Delete employee and associated user account
    public function delete(string $id): void {
        $this->requireRole([1]);
        $id = (int)$id;
        $this->employeeModel->deleteEmployee($id);
        $this->redirect('/employees?success=Employee+deleted');
    }

    // Departments CRUD
    public function departments(): void {
        $this->requireLogin();
        $this->view('employees.departments', [
            'title'       => 'Departments',
            'departments' => $this->employeeModel->getAllDepartments(),
            'success'     => $_GET['success'] ?? '',
        ]);
    }
    // Store new department
    public function storeDepartment(): void {
        $this->requireRole([1]);
        $name = trim($_POST['department_name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        if ($name) {
            $this->employeeModel->createDepartment($name, $desc);
        }
        $this->redirect('/departments?success=Department+added');
    }
    // Update department details
    public function updateDepartment(string $id): void {
        $this->requireRole([1]);
        $id   = (int)$id;
        $name = trim($_POST['department_name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        if ($name) {
            $this->employeeModel->updateDepartment($id, $name, $desc);
        }
        $this->redirect('/departments?success=Department+updated');
    }
    // Delete department only if no employees are assigned to it
    public function deleteDepartment(string $id): void {
        $this->requireRole([1]);
        $this->employeeModel->deleteDepartment((int)$id);
        $this->redirect('/departments?success=Department+deleted');
    }

    public function updatePassword(string $userId): void {
        // Only admin and staff can update passwords
        $this->requireRole([1, 2]);
        // Validate input
        $userId = (int)$userId;
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        // Validate input
        if (empty($newPassword) || empty($confirmPassword)) {
            $this->json(['error' => 'Passwords cannot be empty']);
        }
        // Validate password matching
        if ($newPassword !== $confirmPassword) {
            $this->json(['error' => 'Passwords do not match']);
        }
        // Optional: Add more password strength validation here (length, complexity, etc.)
        if (strlen($newPassword) < 6) {
            $this->json(['error' => 'Password must be at least 6 characters']);
        }
        //  Update password
        $this->userModel->updatePassword($userId, $newPassword);
        $this->json(['success' => 'Password updated successfully']);
    }
}
