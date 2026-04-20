<?php
// App/Controllers/AttendanceRequestController.php

class AttendanceRequestController extends BaseController {
    // Models used in this controller
    private AttendanceRequestModel $attendanceRequestModel;
    private EmployeeModel $employeeModel;
    private AttendanceModel $attendanceModel;
    private UserModel $userModel;
    // Initialize models in constructor
    public function __construct() {
        $this->attendanceRequestModel = new AttendanceRequestModel();
        $this->employeeModel = new EmployeeModel();
        $this->attendanceModel = new AttendanceModel();
        $this->userModel = new UserModel();
    }
    // View attendance requests and submission form for viewers, and management interface for staff/admins
    public function index(): void {
        $this->requireLogin();

        // Viewers see their own requests with a form to submit new ones
        if ($_SESSION['role_id'] == 3) {
            $userEmail = $_SESSION['user_email'] ?? '';
            $employee = $userEmail ? $this->employeeModel->findByEmail($userEmail) : null;
            
            if (!$employee) {
                $this->redirect('/dashboard?error=Your+employee+record+not+found');
            }

            $requests = $this->attendanceRequestModel->getByEmployee($employee['id']);
            
            $this->view('attendance-requests.viewer', [
                'title' => 'Attendance Requests',
                'employee' => $employee,
                'requests' => $requests,
                'success' => $_GET['success'] ?? '',
                'error' => $_GET['error'] ?? '',
            ]);
        } else {
            // Staff and Admin see all pending requests to manage
            $requests = $this->attendanceRequestModel->getAllPending();
            
            $this->view('attendance-requests.manage', [
                'title' => 'Attendance Requests - Manage',
                'requests' => $requests,
                'success' => $_GET['success'] ?? '',
                'error' => $_GET['error'] ?? '',
            ]);
        }
    }
    // Handle attendance request submission by viewers (marking themselves present)
    public function markPresent(): void {
        $this->requireLogin();
        
        if ($_SESSION['role_id'] != 3) {
            $this->redirect('/dashboard?error=Unauthorized');
        }

        $userEmail = $_SESSION['user_email'] ?? '';
        $employee = $userEmail ? $this->employeeModel->findByEmail($userEmail) : null;
        
        if (!$employee) {
            $this->redirect('/dashboard?error=Your+employee+record+not+found');
        }

        $today = date('Y-m-d');
        $currentTime = date('H:i:s');
        $timezone = date_default_timezone_get() ?? 'UTC';

        // Check if already submitted today
        if ($this->attendanceRequestModel->existsForDate($employee['id'], $today)) {
            $this->redirect('/attendance-requests?error=You+have+already+submitted+an+attendance+request+for+today');
            return;
        }

        // Create attendance request with current time
        $this->attendanceRequestModel->createRequest($employee['id'], $today, $currentTime, $timezone, 'Auto-submitted');
        $this->redirect('/attendance-requests?success=Attendance+request+submitted+successfully+and+pending+approval');
    }
    // Approve an attendance request and auto-create attendance record
    public function approve(string $id): void {
        $this->requireRole([1, 2]);
        $id = (int)$id;
        $userId = $_SESSION['user_id'];

        $request = $this->attendanceRequestModel->findById($id);
        if (!$request) {
            $this->redirect('/attendance-requests?error=Request+not+found');
            return;
        }

        // Check if attendance record already exists for this date
        $existingAttendance = $this->attendanceModel->getByEmployeeAndDate($request['employee_id'], $request['request_date']);
        if ($existingAttendance) {
            $this->redirect('/attendance-requests?error=Attendance+already+recorded+for+this+date');
            return;
        }

        // Approve the request
        $this->attendanceRequestModel->approve($id, $userId);

        // Auto-create attendance record with the requested time
        $this->attendanceModel->create([
            'employee_id' => $request['employee_id'],
            'date' => $request['request_date'],
            'time_in' => $request['request_time'],
            'time_out' => null,
            'status' => 'present',
            'recorded_by' => $userId,
        ]);

        $this->redirect('/attendance-requests?success=Attendance+request+approved');
    }
    // Reject an attendance request with optional reason
    public function reject(): void {
        $this->requireRole([1, 2]);
        $id = (int)($_POST['id'] ?? 0);
        $reason = trim($_POST['rejection_reason'] ?? '');

        if (!$id) {
            $this->redirect('/attendance-requests?error=Invalid+request');
            return;
        }

        $request = $this->attendanceRequestModel->findById($id);
        if (!$request) {
            $this->redirect('/attendance-requests?error=Request+not+found');
            return;
        }

        $this->attendanceRequestModel->reject($id, $_SESSION['user_id'], $reason);
        $this->redirect('/attendance-requests?success=Attendance+request+rejected');
    }
}
