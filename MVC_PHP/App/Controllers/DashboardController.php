<?php
// App/Controllers/DashboardController.php

class DashboardController extends BaseController {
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
    // Dashboard for Admins/Staff and Viewers
    public function index(): void {
        $this->requireLogin();
        require_once dirname(ROOT_PATH) . '/realtime_helper.php';

        $today = getCurrentDate();
        // Common data for all roles
        $data = [
            'title'            => 'Dashboard',
            'totalEmployees'   => $this->employeeModel->countTotal(),
            'activeEmployees'  => $this->employeeModel->countActive(),
            'todayPresent'     => $this->attendanceModel->countByStatusToday('present'),
            'todayAbsent'      => $this->attendanceModel->countByStatusToday('absent'),
            'todayLate'        => $this->attendanceModel->countByStatusToday('late'),
            'todayOnLeave'     => $this->attendanceModel->countByStatusToday('leave'),
            'todayRecords'     => $this->attendanceModel->getByDate($today),
            'today'            => $today,
            'canTimeIn'        => false,
            'canTimeOut'       => false,
            'timeInReason'     => '',
            'timeOutReason'    => '',
            'hasTimedIn'       => false,
            'hasTimedOut'      => false,
        ];

        // For viewers, get their employee info and today's attendance
        if ($_SESSION['role_id'] == 3) {
            $userEmail = $_SESSION['user_email'] ?? '';
            $employee = $userEmail ? $this->employeeModel->findByEmail($userEmail) : null;
            /// If employee record exists, check today's attendance and shift settings
            if ($employee) {
                $todayAttendance = $this->attendanceModel->getByEmployeeAndDate($employee['id'], $today);
                if ($todayAttendance) {
                    $data['hasTimedIn'] = !empty($todayAttendance['time_in']);
                    $data['hasTimedOut'] = !empty($todayAttendance['time_out']);
                }
                
                // Get shift settings for today
                $shiftSettings = $this->shiftSettingModel->getByDate($today);
                $recurringDays = []; // For recurring shifts info
                
                // If not found for today, check for recurring weekly shifts
                if (!$shiftSettings) {
                    $weekDay = date('w'); // 0=Sunday, 1=Monday, etc.
                    $shiftSettings = $this->shiftSettingModel->getByWeekDay($weekDay);
                    
                    // If recurring, get all days with this shift
                    if ($shiftSettings && $shiftSettings['recurring'] === 'weekly') {
                        $timeInStart = $shiftSettings['time_in_start'];
                        $timeInDeadline = $shiftSettings['time_in_deadline'];
                        $timeOutStart = $shiftSettings['time_out_start'];
                        // Find all recurring shifts with the same times to identify which days they apply to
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
                // Pass shift settings and recurring days to the view for display
                $data['shiftSettings'] = $shiftSettings;
                $data['recurringDays'] = $recurringDays;
                
                // Determine if employee can time in or time out based on current time and shift settings
                $currentTimeOnly = getCurrentTime(); // Get current time in HH:MM:SS format   

                
                if ($shiftSettings) {
                    // Compare times as strings (HH:MM:SS) for today only
                    $timeInStartStr = $shiftSettings['time_in_start'];
                    $timeInDeadlineStr = $shiftSettings['time_in_deadline'];
                    $timeOutStartStr = $shiftSettings['time_out_start'];
                    
                    // Check if current time is after time in start
                    if ($currentTimeOnly >= $timeInStartStr && !$data['hasTimedIn']) {
                        $data['canTimeIn'] = true;
                    }
                    // If cannot time in, provide reason
                    if (!$data['canTimeIn'] && !$data['hasTimedIn']) {
                        if ($currentTimeOnly < $timeInStartStr) {
                            $data['timeInReason'] = 'Time In opens at ' . date('g:i A', strtotime($timeInStartStr));
                        }
                    } elseif ($data['hasTimedIn'] && !$data['canTimeIn']) {
                        $data['timeInReason'] = 'Already timed in';
                    }
                    
                    // Check if current time is within time out window
                    if ($currentTimeOnly >= $timeOutStartStr && $data['hasTimedIn'] && !$data['hasTimedOut']) {
                        $data['canTimeOut'] = true;
                    }
                    // If cannot time out, provide reason
                    if (!$data['canTimeOut']) {
                        if ($currentTimeOnly < $timeOutStartStr && $data['hasTimedIn'] && !$data['hasTimedOut']) {
                            $data['timeOutReason'] = 'Time Out opens at ' . date('g:i A', strtotime($timeOutStartStr));
                        } elseif (!$data['hasTimedIn']) {
                            $data['timeOutReason'] = 'Must time in first';
                        } elseif ($data['hasTimedOut']) {
                            $data['timeOutReason'] = 'Already timed out';
                        }
                    }
                }
                // Pass employee and today's attendance to the view
                $data['employee'] = $employee;
                $data['todayAttendance'] = $todayAttendance;
            }
        }
        // Render the dashboard view with the collected data
        $this->view('dashboard.index', $data);
    }
}
