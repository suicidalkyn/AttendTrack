<?php
// App/Controllers/LeaveRequestController.php

class LeaveRequestController extends BaseController {
    // Models used in this controller
    private LeaveRequestModel $leaveRequestModel;
    private EmployeeModel $employeeModel;
    private AttendanceModel $attendanceModel;
    private UserModel $userModel;
    // Initialize models in constructor
    public function __construct() {
        $this->leaveRequestModel = new LeaveRequestModel();
        $this->employeeModel = new EmployeeModel();
        $this->attendanceModel = new AttendanceModel();
        $this->userModel = new UserModel();
    }
    // View leave requests and submission form for viewers, and management interface for staff/admins
    public function index(): void {
        $this->requireLogin();

        // Viewers see their own requests with a form to submit new ones
        if ($_SESSION['role_id'] == 3) {
            $userEmail = $_SESSION['user_email'] ?? '';
            $employee = $userEmail ? $this->employeeModel->findByEmail($userEmail) : null;
            // Validate employee record
            if (!$employee) {
                $this->redirect('/dashboard?error=Your+employee+record+not+found');
            }

            $requests = $this->leaveRequestModel->getByEmployee($employee['id']);
            
            $this->view('requests.viewer', [
                'title' => 'Leave Requests',
                'employee' => $employee,
                'requests' => $requests,
                'success' => $_GET['success'] ?? '',
                'error' => $_GET['error'] ?? '',
            ]);
        } else {
            // Staff and Admin see all pending requests to manage
            $requests = $this->leaveRequestModel->getAllPending();
            
            $this->view('requests.manage', [
                'title' => 'Leave Requests - Manage',
                'requests' => $requests,
                'success' => $_GET['success'] ?? '',
                'error' => $_GET['error'] ?? '',
            ]);
        }
    }
    // Handle leave request submission by viewers
    public function submit(): void {
        $this->requireLogin();
        // Only viewers can submit leave requests
        if ($_SESSION['role_id'] != 3) {
            $this->redirect('/dashboard?error=Unauthorized');
        }
        //
        $userEmail = $_SESSION['user_email'] ?? '';
        $employee = $userEmail ? $this->employeeModel->findByEmail($userEmail) : null;
        // Validate employee record
        if (!$employee) {
            $this->redirect('/dashboard?error=Your+employee+record+not+found');
        }
        // Validate input
        $leaveDate = $_POST['leave_date'] ?? '';
        $reason = trim($_POST['reason'] ?? '');
        $errors = [];
        // Validate input
        if (empty($leaveDate)) {
            $errors[] = 'Leave date is required.';
        } elseif (strtotime($leaveDate) === false) {
            $errors[] = 'Invalid date format.';
        } elseif (strtotime($leaveDate) < strtotime(date('Y-m-d'))) {
            $errors[] = 'Cannot request leave for past dates.';
        } elseif ($this->leaveRequestModel->existsForDate($employee['id'], $leaveDate)) {
            $errors[] = 'A leave request already exists for this date.';
        }
        // Additional validation can be added here (e.g., maximum leave days, overlapping with existing attendance records, etc.)
        if (empty($errors)) {
            $this->leaveRequestModel->createRequest($employee['id'], $leaveDate, $reason);
            $this->redirect('/requests?success=Leave+request+submitted+successfully');
        } else {
            $requests = $this->leaveRequestModel->getByEmployee($employee['id']);
            $this->view('requests.viewer', [
                'title' => 'Leave Requests',
                'employee' => $employee,
                'requests' => $requests,
                'errors' => $errors,
            ]);
        }
    }
    // Approve a leave request and auto-create attendance record with 'leave' status
    public function approve(string $id): void {
        $this->requireRole([1, 2]);
        $id = (int)$id;
        $userId = $_SESSION['user_id'];
        // Check if request exists
        $request = $this->leaveRequestModel->findById($id);
        if (!$request) {
            $this->redirect('/requests?error=Request+not+found');
            return;
        }

        // Check if attendance record already exists for this date
        $existingAttendance = $this->attendanceModel->getByEmployeeAndDate($request['employee_id'], $request['leave_date']);
        if ($existingAttendance) {
            $this->redirect('/requests?error=Attendance+already+recorded+for+this+date');
            return;
        }

        // Update request status
        $this->leaveRequestModel->approve($id, $userId);

        // Auto-create leave attendance record
        $this->attendanceModel->create([
            'employee_id' => $request['employee_id'],
            'date' => $request['leave_date'],
            'time_in' => null,
            'time_out' => null,
            'status' => 'leave',
            'remarks' => 'Approved leave request',
            'recorded_by' => $userId,
        ]);

        $this->redirect('/requests?success=Leave+request+approved');
    }
    // Reject a leave request with optional reason
    public function reject(): void {
        $this->requireRole([1, 2]);
        $id = (int)($_POST['id'] ?? 0);
        $userId = $_SESSION['user_id'];
        $reason = trim($_POST['rejection_reason'] ?? '');
        // Validate input
        if (!$id) {
            $this->redirect('/requests?error=Invalid+request');
            return;
        }
        // Check if request exists
        $request = $this->leaveRequestModel->findById($id);
        if (!$request) {
            $this->redirect('/requests?error=Request+not+found');
            return;
        }
        // Update request status to rejected with optional reason
        $this->leaveRequestModel->reject($id, $userId, $reason);
        $this->redirect('/requests?success=Leave+request+rejected');
    }
}
