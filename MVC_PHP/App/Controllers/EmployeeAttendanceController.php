<?php
// App/Controllers/EmployeeAttendanceController.php

require_once dirname(ROOT_PATH) . '/realtime_helper.php';

class EmployeeAttendanceController extends BaseController {
    // Models used in this controller
    private AttendanceModel $attendanceModel;
    private EmployeeModel $employeeModel;
    private ShiftSettingModel $shiftSettingModel;
    // Initialize models in constructor
    public function __construct() {
        $this->attendanceModel = new AttendanceModel();
        $this->employeeModel = new EmployeeModel();
        $this->shiftSettingModel = new ShiftSettingModel();
    }

    // Show interface for staff to set daily shift times and log single employee attendance
    public function index(): void {
        $this->requireRole([1, 2]);
        // Get date and department filter from query parameters
        $date = $_GET['date'] ?? getCurrentDate();
        $deptId = (int)($_GET['dept_id'] ?? 0);

        // Get shift settings for this date
        $shiftSettings = $this->shiftSettingModel->getByDate($date);
        $recurringDays = []; // Track which days have recurring shifts
        // If no specific settings for this date, check for recurring weekly settings
        if (!$shiftSettings) {
            // Try to get recurring settings for this day of week
            $weekDay = date('w', strtotime($date));
            $shiftSettings = $this->shiftSettingModel->getByWeekDay($weekDay);
            
            // If recurring, fetch all days this shift is set for
            if ($shiftSettings && $shiftSettings['recurring'] === 'weekly') {
                $timeInStart = $shiftSettings['time_in_start'];
                $timeInDeadline = $shiftSettings['time_in_deadline'];
                $timeOutStart = $shiftSettings['time_out_start'];
                
                // Get all recurring entries with matching times
                $recurringShifts = $this->shiftSettingModel->getRecurringShifts();
                foreach ($recurringShifts as $shift) {
                    if ($shift['time_in_start'] === $timeInStart && 
                        $shift['time_in_deadline'] === $timeInDeadline && 
                        $shift['time_out_start'] === $timeOutStart && 
                        $shift['recurring'] === 'weekly') {
                        $recurringDays[] = (int)$shift['week_day'];
                    }
                }
            }
        }

        // Get employees
        $employees = $deptId ? 
            $this->employeeModel->getByDepartment($deptId) : 
            $this->employeeModel->getActiveEmployees();

        // Get existing attendance for this date
        $existingAttendance = $this->attendanceModel->getByDate($date);
        $attendanceByEmployeeId = array_column($existingAttendance, null, 'employee_id');

        // Get departments for filter
        $departments = $this->employeeModel->getAllDepartments();
        // Render view
        $this->view('attendance.daily-log', [
            'title' => 'Daily Attendance Log',
            'date' => $date,
            'deptId' => $deptId,
            'employees' => $employees,
            'existingAttendance' => $attendanceByEmployeeId,
            'shiftSettings' => $shiftSettings,
            'recurringDays' => $recurringDays,
            'departments' => $departments,
            'success' => $_GET['success'] ?? '',
            'error' => $_GET['error'] ?? '',
        ]);
    }

    // Save shift times for a date
    public function setShiftTimes(): void {
        $this->requireRole([1, 2]);
        // Validate input
        $date = $_POST['date'] ?? getCurrentDate();
        $timeInStart = $_POST['time_in_start'] ?? '';
        $timeInDeadline = $_POST['time_in_deadline'] ?? '';
        $timeOutStart = $_POST['time_out_start'] ?? '';
        $recurring = $_POST['recurring'] ?? 'none';
        $calendarDates = $_POST['calendar_dates'] ?? [];

        $errors = [];
        // Validate input
        if (empty($date)) $errors[] = 'Date is required';
        if (empty($timeInStart)) $errors[] = 'Time In start is required';
        if (empty($timeInDeadline)) $errors[] = 'Time In deadline is required';
        if (empty($timeOutStart)) $errors[] = 'Time Out start is required';
        // Validate time formats
        if ($errors) {
            $this->redirect('/employee-attendance?error=' . urlencode(implode(', ', $errors)));
            return;
        }
        // If recurring is calendar, at least one date must be selected
        if ($recurring === 'calendar' && empty($calendarDates)) {
            $this->redirect('/employee-attendance?error=Select+at+least+one+date+from+the+calendar');
            return;
        }
        
        // If user selects calendar dates, create shift times for each selected date
        if ($recurring === 'calendar' && !empty($calendarDates)) {
            // For each selected date in the calendar, create a one-time shift record
            foreach ($calendarDates as $calDate) {
                $calDate = trim($calDate); // Remove any whitespace
                // Validate that it's a valid date
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $calDate)) {
                    $this->shiftSettingModel->setShiftTimes($calDate, $timeInStart, $timeInDeadline, $timeOutStart, $_SESSION['user_id']);
                }
            }
            $this->redirect('/employee-attendance?date=' . $date . '&success=' . count($calendarDates) . '+dates+set+with+shift+times');
        } else {
            // One-time shift for single date
            $this->shiftSettingModel->setShiftTimes($date, $timeInStart, $timeInDeadline, $timeOutStart, $_SESSION['user_id']);
            $this->redirect('/employee-attendance?date=' . $date . '&success=Shift+times+set+successfully');
        }
    }

    // Save single employee attendance
    public function saveEmployeeAttendance(): void {
        $this->requireRole([1, 2]);
        // Validate input
        $employeeId = (int)($_POST['employee_id'] ?? 0);
        $date = $_POST['date'] ?? getCurrentDate();
        $timeIn = $_POST['time_in'] ?? '';
        $timeOut = $_POST['time_out'] ?? '';
        $status = $_POST['status'] ?? 'present';
        $remarks = $_POST['remarks'] ?? '';
        // Validate input
        $errors = [];
        if (!$employeeId) {
            $this->redirect('/employee-attendance?date=' . $date . '&error=Employee+not+found');
            return;
        }

        $employee = $this->employeeModel->findById($employeeId);
        // If employee record not found, redirect back with error
        if (!$employee) {
            $this->redirect('/employee-attendance?date=' . $date . '&error=Employee+not+found');
            return;
        }

        $existing = $this->attendanceModel->getByEmployeeAndDate($employeeId, $date);
        // If existing record for this employee and date, update it. Otherwise, create new.
        if ($existing) {
            $this->attendanceModel->update($existing['id'], [
                'time_in' => $timeIn ?: null,
                'time_out' => $timeOut ?: null,
                'status' => $status,
                'remarks' => $remarks,
            ]);
        } else {
            $this->attendanceModel->create([
                'employee_id' => $employeeId,
                'date' => $date,
                'time_in' => $timeIn ?: null,
                'time_out' => $timeOut ?: null,
                'status' => $status,
                'remarks' => $remarks,
                'recorded_by' => $_SESSION['user_id'],
            ]);
        }
        // Redirect back with success message
        $this->redirect('/employee-attendance?date=' . $date . '&success=Attendance+recorded+for+' . $employee['first_name']);
    }

    // Delete shift times for a date
    public function deleteShiftTimes(): void {
        $this->requireRole([1, 2]);

        $date = $_POST['date'] ?? getCurrentDate();
        $weekDay = date('w', strtotime($date));

        // Delete one-time shift settings for this specific date
        $this->shiftSettingModel->deleteByDate($date);
        
        // Also delete recurring shifts for this day of week
        $this->shiftSettingModel->deleteRecurringByWeekDay($weekDay);
        
        $this->redirect('/employee-attendance?date=' . $date . '&success=Shift+times+removed+successfully');
    }

    // API endpoint to get current server time (for JavaScript clock button)
    public function getServerTime(): void {
        header('Content-Type: application/json');
        echo json_encode([
            'time' => date('H:i:s'),
            'formatted' => date('g:i A'),
            'timestamp' => time()
        ]);
        exit();
    }
}
