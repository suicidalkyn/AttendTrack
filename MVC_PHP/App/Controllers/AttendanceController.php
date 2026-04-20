<?php
// App/Controllers/AttendanceController.php

class AttendanceController extends BaseController {
    // Models used in this controller
    private AttendanceModel $attendanceModel;
    private EmployeeModel   $employeeModel;
    private ShiftSettingModel $shiftSettingModel;
    // Initialize models in constructor
    public function __construct() {
        $this->attendanceModel = new AttendanceModel();
        $this->employeeModel   = new EmployeeModel();
        $this->shiftSettingModel = new ShiftSettingModel();
    }

    // List attendance with filters
    public function index(): void {
        $this->requireLogin();

        $from    = $_GET['from']    ?? date('Y-m-d');
        $to      = $_GET['to']      ?? date('Y-m-d');
        $deptId  = (int)($_GET['dept_id'] ?? 0);
        $status  = $_GET['status']  ?? '';
        $success = $_GET['success'] ?? '';
        $error   = $_GET['error']   ?? '';

        $records     = $this->attendanceModel->getAll($from, $to, $deptId, $status);
        $departments = $this->employeeModel->getAllDepartments();

        $this->view('attendance.index', [
            'title'       => 'Attendance Records',
            'records'     => $records,
            'departments' => $departments,
            'from'        => $from,
            'to'          => $to,
            'deptId'      => $deptId,
            'status'      => $status,
            'success'     => $success,
            'error'       => $error,
        ]);
    }

    // Show form to log attendance for a date
    public function create(): void {
        $this->requireRole([1, 2]);
        
        // Redirect to single employee daily log interface
        $date = $_GET['date'] ?? date('Y-m-d');
        $deptId = $_GET['dept_id'] ?? 0;
        
        $redirectUrl = BASE_URL . '/employee-attendance?date=' . urlencode($date);
        if ($deptId) {
            $redirectUrl .= '&dept_id=' . $deptId;
        }
        
        header('Location: ' . $redirectUrl);
        exit;
    }

    // Save new attendance records (bulk)
    public function store(): void {
        $this->requireRole([1, 2]);

        $date    = $_POST['date'] ?? date('Y-m-d');
        $records = $_POST['records'] ?? [];

        foreach ($records as $employeeId => $rec) {
            $employeeId = (int)$employeeId;
            $existing   = $this->attendanceModel->getByEmployeeAndDate($employeeId, $date);
            $rowData    = [
                'employee_id' => $employeeId,
                'date'        => $date,
                'time_in'     => $rec['time_in']  ?? '',
                'time_out'    => $rec['time_out'] ?? '',
                'status'      => $rec['status']   ?? 'present',
                'remarks'     => $rec['remarks']  ?? '',
                'recorded_by' => $_SESSION['user_id'],
            ];

            if ($existing) {
                $this->attendanceModel->update($existing['id'], $rowData);
            } else {
                $this->attendanceModel->create($rowData);
            }
        }

        $this->redirect('/attendance?success=Attendance+saved+successfully&from=' . $date . '&to=' . $date);
    }

    // Show edit form for single record
    public function edit(string $id): void {
        $this->requireRole([1, 2]);
        $id     = (int)$id;
        $record = $this->attendanceModel->findById($id);
        if (!$record) { $this->redirect('/attendance?error=Record+not+found'); }

        $this->view('attendance.edit', [
            'title'  => 'Edit Attendance',
            'record' => $record,
        ]);
    }

    // Update single record
    public function update(string $id): void {
        $this->requireRole([1, 2]);
        $id = (int)$id;

        $this->attendanceModel->update($id, [
            'time_in'  => $_POST['time_in']  ?? '',
            'time_out' => $_POST['time_out'] ?? '',
            'status'   => $_POST['status']   ?? 'present',
            'remarks'  => $_POST['remarks']  ?? '',
        ]);

        $this->redirect('/attendance?success=Record+updated+successfully');
    }

    // Delete attendance record
    public function delete(string $id): void {
        $this->requireRole([1]);
        $id = (int)$id;
        $this->attendanceModel->delete($id);
        $this->redirect('/attendance?success=Record+deleted');
    }

    // View individual employee attendance
    public function employee(string $id): void {
        $this->requireLogin();
        $id       = (int)$id;
        $from     = $_GET['from'] ?? date('Y-m-01');
        $to       = $_GET['to']   ?? date('Y-m-d');
        $employee = $this->employeeModel->findById($id);
        if (!$employee) { $this->redirect('/employees'); }

        $records = $this->attendanceModel->getByEmployee($id, $from, $to);

        $this->view('attendance.employee', [
            'title'    => 'Attendance - ' . $employee['first_name'] . ' ' . $employee['last_name'],
            'employee' => $employee,
            'records'  => $records,
            'from'     => $from,
            'to'       => $to,
        ]);
    }

    // Record attendance for viewer (self-attendance logging)
    public function recordPresent(): void {
        require_once dirname(ROOT_PATH) . '/realtime_helper.php';
        $currentTime = getCurrentTime();
        try {
            // Must be logged in
            if (!$this->isLoggedIn()) {
                $this->json(['error' => 'You must be logged in']);
            }

            // Only viewers can use this endpoint
            if ($_SESSION['role_id'] != 3) {
                $this->json(['error' => 'Only employees can mark present']);
            }

            $userEmail = $_SESSION['user_email'] ?? '';
            
            if (empty($userEmail)) {
                $this->json(['error' => 'Email not found in session']);
            }

            $employee = $this->employeeModel->findByEmail($userEmail);

            if (!$employee) {
                $this->json(['error' => 'Employee record not found for your email']);
            }

            $today = getCurrentDate();
            

            // Check if already logged for today
            $existing = $this->attendanceModel->getByEmployeeAndDate($employee['id'], $today);

            if ($existing) {
                // Update time_out if time_in is already set
                if (!empty($existing['time_in'])) {
                    $this->attendanceModel->update($existing['id'], [
                        'time_out' => $currentTime,
                    ]);
                }
            } else {
                // Create new record
                $this->attendanceModel->create([
                    'employee_id' => $employee['id'],
                    'date' => $today,
                    'time_in' => $currentTime,
                    'status' => 'present',
                    'recorded_by' => $_SESSION['user_id'],
                ]);
            }

            $this->json(['success' => 'Attendance recorded at ' . date('h:i A')]);
        } catch (Exception $e) {
            $this->json(['error' => 'Database error: ' . $e->getMessage()]);
        }
    }

    // Time In for viewer
    public function timeIn(): void {
        require_once dirname(ROOT_PATH) . '/realtime_helper.php';
        $currentTime = getCurrentTime();
        try {
            $this->requireLogin();
            
            if ($_SESSION['role_id'] != 3) {
                $this->redirect('/dashboard?error=Unauthorized');
            }

            $userEmail = $_SESSION['user_email'] ?? '';
            $employee = $userEmail ? $this->employeeModel->findByEmail($userEmail) : null;

            if (!$employee) {
                $this->redirect('/dashboard?error=Employee+record+not+found');
            }

            $today = date('Y-m-d');
            
            // Get shift settings for today BEFORE capturing time
            $shiftSettings = $this->shiftSettingModel->getByDate($today);
            if (!$shiftSettings) {
                // Try to get recurring settings for this day of week
                $weekDay = date('w');
                $shiftSettings = $this->shiftSettingModel->getByWeekDay((int)$weekDay);
            }

            if (!$shiftSettings) {
                $this->redirect('/dashboard?error=Shift+times+not+set+for+today');
                return;
            }

            // Check if staff has set time for time in
            if (empty($shiftSettings['time_in_start'])) {
                $this->redirect('/dashboard?error=Staff+has+not+set+time+in+yet');
                return;
            }

            // CAPTURE REAL SERVER TIME AT EXACT MOMENT OF RECORDING
            $currentTime = date('H:i:s');
            $currentTimeFormatted = date('g:i A');

            // CRITICAL: Check if current time is BEFORE time_in_start - PREVENT EARLY TIME-IN
            if ($currentTime < $shiftSettings['time_in_start']) {
                $startTimeFormatted = date('g:i A', strtotime($shiftSettings['time_in_start']));
                $this->redirect('/dashboard?error=Cannot+time+in+yet.+Shift+starts+at+' . urlencode($startTimeFormatted) . '.+Current+time+is+' . urlencode($currentTimeFormatted));
                return;
            }

            // Check if already timed in today
            $existing = $this->attendanceModel->getByEmployeeAndDate($employee['id'], $today);

            if ($existing && !empty($existing['time_in'])) {
                $this->redirect('/dashboard?error=You+have+already+timed+in+today');
                return;
            }

            // Determine if late (after time_in_deadline)
            $status = ($currentTime > $shiftSettings['time_in_deadline']) ? 'late' : 'present';

            if ($existing) {
                // Update time_in if record exists but time_in is null
                $this->attendanceModel->updateTimeIn($existing['id'], $currentTime, $status);
            } else {
                // Create new record with time_in - store the captured real time
                $this->attendanceModel->create([
                    'employee_id' => $employee['id'],
                    'date' => $today,
                    'time_in' => $currentTime,  // Real time as HH:MM:SS
                    'time_out' => null,
                    'status' => $status,
                    'recorded_by' => $_SESSION['user_id'],
                ]);
            }

            $message = ($status === 'late') ? 'Timed+in+at+' . urlencode($currentTimeFormatted) . '+(%2Blate)' : 'Timed+in+successfully+at+' . urlencode($currentTimeFormatted);
            $this->redirect('/dashboard?success=' . $message);
        } catch (Exception $e) {
            $this->redirect('/dashboard?error=Error+recording+time+in:+' . urlencode($e->getMessage()));
        }
    }

    // Time Out for viewer
    public function timeOut(): void {
        require_once dirname(ROOT_PATH) . '/realtime_helper.php';
        $currentTime = getCurrentTime();
        try {
            $this->requireLogin();
            
            if ($_SESSION['role_id'] != 3) {
                $this->redirect('/dashboard?error=Unauthorized');
            }

            $userEmail = $_SESSION['user_email'] ?? '';
            $employee = $userEmail ? $this->employeeModel->findByEmail($userEmail) : null;

            if (!$employee) {
                $this->redirect('/dashboard?error=Employee+record+not+found');
            }

            $today = date('Y-m-d');
            
            // Get shift settings for today BEFORE capturing time
            $shiftSettings = $this->shiftSettingModel->getByDate($today);
            if (!$shiftSettings) {
                // Try to get recurring settings for this day of week
                $weekDay = date('w');
                $shiftSettings = $this->shiftSettingModel->getByWeekDay((int)$weekDay);
            }

            if (!$shiftSettings) {
                $this->redirect('/dashboard?error=Shift+times+not+set+for+today');
                return;
            }

            // Check if staff has set time for time out
            if (empty($shiftSettings['time_out_start'])) {
                $this->redirect('/dashboard?error=Staff+has+not+set+time+out+yet');
                return;
            }

            // CAPTURE REAL SERVER TIME AT EXACT MOMENT OF RECORDING
            $currentTime = date('H:i:s');
            $currentTimeFormatted = date('g:i A');

            // CRITICAL: Check if current time is BEFORE time_out_start - PREVENT EARLY TIME-OUT
            if ($currentTime < $shiftSettings['time_out_start']) {
                $outTimeFormatted = date('g:i A', strtotime($shiftSettings['time_out_start']));
                $this->redirect('/dashboard?error=Cannot+time+out+yet.+Time+out+starts+at+' . urlencode($outTimeFormatted) . '.+Current+time+is+' . urlencode($currentTimeFormatted));
                return;
            }

            // Check if employee has timed in today
            $existing = $this->attendanceModel->getByEmployeeAndDate($employee['id'], $today);
            
            if (!$existing || empty($existing['time_in'])) {
                $this->redirect('/dashboard?error=You+must+time+in+before+timing+out');
                return;
            }
            
            if (!empty($existing['time_out'])) {
                $this->redirect('/dashboard?error=You+have+already+timed+out+today');
                return;
            }
            
            // Update time_out with real time
            $this->attendanceModel->updateTimeOut($existing['id'], $currentTime);
            
            $message = 'Timed+out+successfully+at+' . urlencode($currentTimeFormatted);
            $this->redirect('/dashboard?success=' . $message);
        } catch (Exception $e) {
            $this->redirect('/dashboard?error=Error+recording+time+out:+' . urlencode($e->getMessage()));
        }
    }

    // API endpoint to get current server time
    public function getServerTime(): void {
        header('Content-Type: application/json');
        echo json_encode([
            'time' => date('H:i:s'),
            'formatted' => date('g:i A'),
            'timestamp' => time()
        ]);
    }

    // Debug endpoint to show what will be recorded on time in
    public function debugTimeIn(): void {
        $this->requireLogin();
        
        if ($_SESSION['role_id'] != 3) {
            $this->redirect('/dashboard?error=Unauthorized');
        }

        header('Content-Type: application/json');

        $userEmail = $_SESSION['user_email'] ?? '';
        $employee = $userEmail ? $this->employeeModel->findByEmail($userEmail) : null;

        if (!$employee) {
            echo json_encode(['error' => 'Employee record not found']);
            exit();
        }

        $today = date('Y-m-d');
        $currentTime = date('H:i:s');
        $currentTimeFormatted = date('g:i A');

        // Get shift settings
        $shiftSettings = $this->shiftSettingModel->getByDate($today);
        if (!$shiftSettings) {
            $weekDay = date('w');
            $shiftSettings = $this->shiftSettingModel->getByWeekDay((int)$weekDay);
        }

        // Debug response
        echo json_encode([
            'status' => 'debug',
            'server_time' => $currentTime,
            'server_time_formatted' => $currentTimeFormatted,
            'timestamp' => time(),
            'today' => $today,
            'week_day' => date('w'),
            'employee' => [
                'id' => $employee['id'],
                'name' => $employee['first_name'] . ' ' . $employee['last_name'],
            ],
            'shift_settings' => $shiftSettings ? [
                'time_in_start' => $shiftSettings['time_in_start'],
                'time_in_deadline' => $shiftSettings['time_in_deadline'],
                'time_out_start' => $shiftSettings['time_out_start'],
                'recurring' => $shiftSettings['recurring'],
                'week_day' => $shiftSettings['week_day'],
            ] : null,
            'can_time_in' => $shiftSettings && $currentTime >= $shiftSettings['time_in_start'],
            'validation_checks' => [
                'has_shift_settings' => $shiftSettings ? true : false,
                'current_time_ge_start' => $shiftSettings ? ($currentTime >= $shiftSettings['time_in_start'] ? 'YES ✓ (Can time in)' : 'NO ✗ (Too early)') : 'N/A',
                'would_be_late' => $shiftSettings ? ($currentTime > $shiftSettings['time_in_deadline'] ? 'YES (Will mark as LATE)' : 'NO (Will mark as PRESENT)') : 'N/A',
            ]
        ]);
    }
}
