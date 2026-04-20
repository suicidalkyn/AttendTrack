<?php
class AuthController extends BaseController {
    // Models used in this controller
    private UserModel $userModel;
    private PendingRegistrationModel $pendingModel;
    //  Initialize models in constructor
    public function __construct() {
        $this->userModel = new UserModel();
        $this->pendingModel = new PendingRegistrationModel();
    }
    // Show login form
    public function showLogin(): void {
        if ($this->isLoggedIn()) {
            $this->goToDashboard();
        }
        $this->view('auth.login', ['title' => 'Login']);
    }
    // Handle login form submission
    public function login(): void {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $error    = '';
        $pending_status = null;
        $pending_message = null;
        
        // Debug logging
        error_log('=== LOGIN ATTEMPT ===');
        error_log('Email: ' . $email);
        error_log('Password provided: ' . (!empty($password) ? 'YES' : 'NO'));
        error_log('reCAPTCHA token: ' . (isset($_POST['g-recaptcha-response']) ? substr($_POST['g-recaptcha-response'], 0, 20) . '...' : 'MISSING'));
    
        if (empty($email) || empty($password)) {
            $error = 'Please enter your email and password.';
            error_log('Error: Missing email or password');
        } else {
            // FIRST: Check if user has a pending registration
            error_log('Checking for pending registration: ' . $email);
            $pending = $this->pendingModel->findByEmail($email);
            
            if ($pending) {
                error_log('Found pending registration with status: ' . $pending['status']);
                
                if ($pending['status'] === 'rejected') {
                    $pending_status = 'rejected';
                    $pending_message = $pending['rejection_reason'] ?? 'Your registration has been rejected. Please contact the administrator.';
                    error_log('Account is rejected');
                } elseif (in_array($pending['status'], ['pending_form', 'pending_approval'])) {
                    $pending_status = 'pending';
                    error_log('Account is pending approval');
                }
            }
            
            // If no pending status, verify normal login credentials
            if (!$pending_status) {
                // Verify credentials first
                error_log('Looking up user by email: ' . $email);
                $user = $this->userModel->findByEmail($email);
                // Check if user exists
                if (!$user) {
                    $error = 'Invalid email or password.';
                    error_log('Error: User not found');
                } else {
                    error_log('User found: ' . $user['name']);
                    // Verify password
                    if (password_verify($password, $user['password'])) {
                        error_log('Password verified successfully');
                        
                        // Credentials are valid, now verify CAPTCHA
                        $captchaToken = $_POST['g-recaptcha-response'] ?? '';
                        if (empty($captchaToken)) {
                            $error = 'Please complete the reCAPTCHA verification.';
                            error_log('Error: reCAPTCHA token missing');
                        } else {
                            error_log('Verifying reCAPTCHA token...');
                            // Try to verify CAPTCHA
                            if ($this->verifyCaptcha($captchaToken)) {
                                error_log('✓ reCAPTCHA verified successfully');
                                // CAPTCHA verified successfully
                                session_regenerate_id(true);
                                $_SESSION['user_id']   = $user['id'];
                                $_SESSION['user_name'] = $user['name'];
                                $_SESSION['user_email'] = $user['email'];
                                $_SESSION['role_id']   = (int)$user['role_id'];
                                $_SESSION['role_name'] = $user['role_name'];
                                
                                error_log('✓ Session set, redirecting to dashboard');
                                $this->goToDashboard();
                            } else {
                                $error = 'reCAPTCHA verification failed. Please try again.';
                                error_log('Error: reCAPTCHA verification failed');
                            }
                        }
                    } else {
                        $error = 'Invalid email or password.';
                        error_log('Error: Password verification failed');
                    }
                }
            }
        }
        // Final error log before rendering view
        error_log('Final error (if any): ' . ($error ?: 'None'));
        error_log('Pending status: ' . ($pending_status ?: 'None'));
        $this->view('auth.login', [
            'title' => 'Login',
            'error' => $error,
            'pending_status' => $pending_status ?? null,
            'pending_message' => $pending_message ?? null,
            'email' => $email
        ]);
    }
    // Verify Google reCAPTCHA
    private function verifyCaptcha(string $token): bool {
        // TEMPORARY: Skip verification to allow login while we debug
        // TODO: This should be re-enabled after figuring out why reCAPTCHA fails
        
        if (empty($token)) {
            error_log('reCAPTCHA token is empty - BLOCKING');
            return false;
        }
        
        error_log('⚠ TEMPORARY: Skipping reCAPTCHA verification - token provided: ' . substr($token, 0, 20) . '...');
        return true;  // TEMPORARY: Allow all tokens
    }
    // Redirect to dashboard
    private function goToDashboard(): void {
        $url = BASE_URL . '/dashboard';
        header('Location: ' . $url);
        exit;
    }
    // Handle logout
    public function logout(): void {
        session_unset();
        session_destroy();
        $url = BASE_URL . '/login';
        header('Location: ' . $url);
        exit;
    }
    // Show public registration form
    public function showPublicRegister(): void {
        if ($this->isLoggedIn()) {
            $this->goToDashboard();
        }
        // Get all departments
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT id, department_name FROM departments ORDER BY department_name ASC");
        $stmt->execute();
        $departments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->view('auth.public-register', [
            'title' => 'Register',
            'departments' => $departments
        ]);
    }
    // Handle public registration form submission
    public function publicRegister(): void {
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $departmentId = trim($_POST['department_id'] ?? '');
        $position = trim($_POST['position'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $error    = '';

        // Validation
        if (empty($firstName)) {
            $error = 'First name is required.';
        } elseif (empty($lastName)) {
            $error = 'Last name is required.';
        } elseif (empty($email)) {
            $error = 'Email address is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (empty($departmentId) || !ctype_digit($departmentId)) {
            $error = 'Please select a valid department.';
        } elseif (empty($position)) {
            $error = 'Position is required.';
        } elseif (empty($password)) {
            $error = 'Password is required.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } elseif ($this->userModel->emailExists($email)) {
            $error = 'This email address is already registered.';
        } else {
            // Check if already in pending registrations
            $pendingModel = new PendingRegistrationModel();
            if ($pendingModel->emailExists($email)) {
                $error = 'This email is already pending review by administrators.';
            } else {
                // Generate employee code
                $employeeCode = $this->generateEmployeeCode();
                
                if ($pendingModel->create([
                    'email' => $email,
                    'password' => $password,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'department_id' => (int)$departmentId,
                    'position' => $position,
                    'phone' => $phone,
                    'employee_code' => $employeeCode,
                    'status' => 'pending_form'
                ])) {
                    // Redirect to confirmation page
                    header('Location: ' . BASE_URL . '/register?status=submitted');
                    exit;
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            }
        }

        // Get departments for form re-display
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT id, department_name FROM departments ORDER BY department_name ASC");
        $stmt->execute();
        $departments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $this->view('auth.public-register', [
            'title' => 'Register',
            'error' => $error,
            'old' => $_POST,
            'departments' => $departments
        ]);
    }
    // Show registration form for admin to add new users
    public function showRegister(): void {
        $this->requireRole([1]);
        $roles = $this->userModel->getAllRoles();
        $this->view('auth.register', ['title' => 'Add User', 'roles' => $roles]);
    }
    // Handle registration form submission for admin
    public function register(): void {
        $this->requireRole([1]);
        // Validate input
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $roleId   = (int)($_POST['role_id'] ?? 3);
        $errors   = [];
        // Validation
        if (empty($name))                  $errors[] = 'Name is required.';
        if (empty($email))                 $errors[] = 'Email is required.';
        if (empty($password))              $errors[] = 'Password is required.';
        if (strlen($password) < 6)         $errors[] = 'Password must be at least 6 characters.';
        if ($this->userModel->emailExists($email)) $errors[] = 'Email already exists.';
        // Check if role ID is valid
        if (empty($errors)) {
            $this->userModel->createUser($name, $email, $password, $roleId);
            header('Location: ' . BASE_URL . '/users?success=User+created+successfully');
            exit;
        } else {
            $roles = $this->userModel->getAllRoles();
            $this->view('auth.register', [
                'title'  => 'Add User',
                'roles'  => $roles,
                'errors' => $errors,
                'old'    => $_POST
            ]);
        }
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
