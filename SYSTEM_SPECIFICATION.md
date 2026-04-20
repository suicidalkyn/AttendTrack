# Complete Attendance Management System - Comprehensive Specification

## PROJECT TITLE
**Real-Time Employee Attendance & Leave Management System**

---

## 1. SYSTEM OVERVIEW

### Purpose
A web-based attendance management system that tracks employee time-in/time-out with real-time validation against shift schedules, combined with registration approval workflow, OTP-based authentication, and leave request management.

### Platform
- **Architecture**: PHP MVC (Model-View-Controller)
- **Deployment**: Web-based (Apache/XAMPP)
- **Responsiveness**: Fully responsive for desktop, tablet, and mobile
- **Real-time Features**: WebSocket/AJAX-based real-time updates

### Key Users
- **Employees**: Register, clock in/out, request leave, view attendance history
- **Admin/Staff**: Approve registrations, manage shifts, view reports, validate attendances
- **System**: Automated OTP verification, email notifications, shift scheduling

---

## 2. AUTHENTICATION & REGISTRATION WORKFLOW

### 2.1 Registration Flow (New User)
```
1. Public Registration Form
   ├─ Full Name (required)
   ├─ Email (required, must be valid/existing)
   ├─ Phone Number (required)
   ├─ Department (dropdown selection)
   ├─ Position (text input)
   ├─ Employee ID (system-generated or user-entered)
   ├─ Password (min 8 chars, complexity rules)
   ├─ Confirm Password
   ├─ Terms & Conditions (checkbox)
   └─ CAPTCHA (reCAPTCHA v3 or similar)

2. OTP Verification (via Email)
   ├─ Generate 6-digit OTP on form submission
   ├─ Send OTP to registered email
   ├─ Display OTP input screen with countdown timer (5 minutes)
   ├─ Resend OTP option (max 3 times)
   ├─ Verify OTP before proceeding
   └─ Mark email as verified in database

3. Pending Approval Status
   ├─ Account created with status = 'pending_approval'
   ├─ Display "Awaiting Admin Approval" message
   ├─ Send email notification to Admin/Staff
   ├─ Cannot login until approved
   └─ Employee receives email when approved

4. Admin Approval Portal
   ├─ List all pending registrations with details
   ├─ View verification status (email verified)
   ├─ Approve button (sets status = 'active')
   ├─ Reject button (with reason, sets status = 'rejected')
   ├─ Assign default shift at approval (optional)
   └─ Bulk approval actions (select multiple and approve)
```

### 2.2 Login Flow
```
1. Login Form
   ├─ Email/Employee ID input
   ├─ Password input
   ├─ CAPTCHA verification (mandatory)
   ├─ "Remember Me" checkbox (optional)
   └─ Submit button

2. CAPTCHA Implementation
   ├─ Google reCAPTCHA v3 (invisible scoring)
   ├─ Validate server-side on every login attempt
   ├─ Block after 5 failed attempts (15-minute cooldown)
   ├─ Log all failed attempts with IP address
   └─ Display CAPTCHA challenge if suspicious activity detected

3. Login Validation
   ├─ Check email exists and verified
   ├─ Check account status = 'active'
   ├─ Verify password hash
   ├─ Create session/JWT token
   ├─ Log login timestamp with IP and browser
   └─ Redirect to Dashboard

4. Token Management
   ├─ Session timeout: 2 hours
   ├─ "Remember Me" cookie: 30 days (hashed)
   ├─ CSRF token generation per session
   └─ Token refresh mechanism
```

---

## 3. DATABASE SCHEMA

### 3.1 Users/Employees Table
```sql
CREATE TABLE employees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id VARCHAR(50) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password_hash VARCHAR(255) NOT NULL,
    department VARCHAR(100),
    position VARCHAR(100),
    status ENUM('pending_approval', 'active', 'inactive', 'rejected') DEFAULT 'pending_approval',
    email_verified BOOLEAN DEFAULT FALSE,
    email_verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    approved_at TIMESTAMP NULL,
    approved_by INT NULL,
    rejection_reason TEXT NULL,
    profile_image VARCHAR(255) NULL,
    FOREIGN KEY (approved_by) REFERENCES employees(id)
);
```

### 3.2 OTP Verification Table
```sql
CREATE TABLE otp_verifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) NOT NULL,
    otp_code VARCHAR(6) NOT NULL,
    attempts INT DEFAULT 0,
    verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL,
    verified_at TIMESTAMP NULL,
    UNIQUE KEY unique_pending_otp (email, verified)
);
```

### 3.3 Shift Settings Table
```sql
CREATE TABLE shift_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    shift_name VARCHAR(100) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    grace_period_minutes INT DEFAULT 5,
    early_clock_in_minutes INT DEFAULT 15,
    
    -- Restrictions
    allow_clock_in_before_start BOOLEAN DEFAULT FALSE,
    allow_clock_out_after_end BOOLEAN DEFAULT FALSE,
    
    -- Flags for out-of-shift allowance
    flag_early_clockin BOOLEAN DEFAULT TRUE,
    flag_late_clockin BOOLEAN DEFAULT TRUE,
    flag_early_clockout BOOLEAN DEFAULT TRUE,
    flag_late_clockout BOOLEAN DEFAULT FALSE,
    
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 3.4 Employee Shift Assignment Table
```sql
CREATE TABLE employee_shifts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL,
    shift_id INT NOT NULL,
    assigned_date DATE NOT NULL,
    assignment_type ENUM('temporary', 'permanent') DEFAULT 'permanent',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id),
    FOREIGN KEY (shift_id) REFERENCES shift_settings(id),
    UNIQUE KEY unique_employee_shift_date (employee_id, assigned_date)
);
```

### 3.5 Attendance Log Table
```sql
CREATE TABLE attendance_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL,
    shift_id INT NOT NULL,
    clock_in_time DATETIME NOT NULL,
    clock_out_time DATETIME NULL,
    
    -- Status flags
    is_on_time BOOLEAN DEFAULT TRUE,
    is_early_clockin BOOLEAN DEFAULT FALSE,
    is_late_clockin BOOLEAN DEFAULT FALSE,
    is_early_clockout BOOLEAN DEFAULT FALSE,
    is_late_clockout BOOLEAN DEFAULT FALSE,
    is_overtime BOOLEAN DEFAULT FALSE,
    
    -- Minutes calculations
    minutes_early INT DEFAULT 0,
    minutes_late INT DEFAULT 0,
    minutes_worked INT DEFAULT 0,
    
    work_date DATE NOT NULL,
    device_ip VARCHAR(45),
    device_user_agent TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (employee_id) REFERENCES employees(id),
    FOREIGN KEY (shift_id) REFERENCES shift_settings(id),
    UNIQUE KEY unique_daily_attendance (employee_id, work_date),
    INDEX idx_work_date (work_date)
);
```

### 3.6 Leave Request Table
```sql
CREATE TABLE leave_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL,
    leave_type ENUM('sick', 'vacation', 'urgent', 'personal', 'maternity') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    reason TEXT NOT NULL,
    documents VARCHAR(255) NULL,
    
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    approved_by INT NULL,
    rejection_reason TEXT NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approved_at TIMESTAMP NULL,
    
    FOREIGN KEY (employee_id) REFERENCES employees(id),
    FOREIGN KEY (approved_by) REFERENCES employees(id)
);
```

### 3.7 Login Attempts Table
```sql
CREATE TABLE login_attempts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    success BOOLEAN DEFAULT FALSE,
    captcha_passed BOOLEAN DEFAULT FALSE,
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email_attempted (email, attempted_at)
);
```

### 3.8 Attendance Requests Table
```sql
CREATE TABLE attendance_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL,
    attendance_log_id INT NOT NULL,
    request_type ENUM('adjust_time', 'add_missing', 'remove_incorrect') NOT NULL,
    
    requested_clock_in DATETIME NULL,
    requested_clock_out DATETIME NULL,
    reason TEXT NOT NULL,
    
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    approved_by INT NULL,
    rejection_reason TEXT NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approved_at TIMESTAMP NULL,
    
    FOREIGN KEY (employee_id) REFERENCES employees(id),
    FOREIGN KEY (attendance_log_id) REFERENCES attendance_logs(id),
    FOREIGN KEY (approved_by) REFERENCES employees(id)
);
```

---

## 4. TIME IN/TIME OUT FEATURE - DETAILED LOGIC

### 4.1 Clock-In Process
```
WHEN Employee clicks "Clock In":

1. Get Current Time
   └─ $currentTime = getCurrentRealTime()

2. Validate Employee Status
   ├─ Check: Employee status = 'active'
   ├─ Check: Employee not already clocked in today
   └─ Throw error if validation fails

3. Get Employee's Shift (Real-time)
   ├─ Query: SELECT * FROM employee_shifts 
      WHERE employee_id = {id} AND assigned_date = TODAY()
   ├─ If not found: Use default shift
   └─ Get shift: start_time, end_time, grace_period, early_clockin_minutes

4. Calculate Time Restrictions
   ├─ Current Shift:
   │  ├─ Shift Start: 08:00 AM
   │  ├─ Grace Period: 5 minutes
   │  ├─ Allowed Early Clock-In: 15 minutes before
   │  └─ Range: 07:45 AM - 08:05 AM (allowed window)
   │
   ├─ Status Determination:
   │  ├─ IF $currentTime < (start_time - early_clockin_minutes):
   │  │  └─ Status: TOO_EARLY (flag: is_early_clockin = TRUE)
   │  ├─ ELSE IF $currentTime > (start_time + grace_period):
   │  │  └─ Status: LATE (flag: is_late_clockin = TRUE)
   │  └─ ELSE:
   │     └─ Status: ON_TIME (is_on_time = TRUE)
   │
   └─ Calculate minutes_early or minutes_late

5. Check Restrictions (based on shift settings)
   ├─ IF allow_clock_in_before_start = FALSE 
   │  AND $currentTime < start_time:
   │  └─ BLOCK: Show error "Cannot clock in before shift starts"
   │
   ├─ IF flag_early_clockin = TRUE 
   │  AND $currentTime < start_time:
   │  └─ FLAG: Show warning "Early clock-in will be flagged for review"
   │
   └─ IF flag_late_clockin = TRUE 
      AND $currentTime > (start_time + grace_period):
      └─ FLAG: Show warning "Late clock-in will be flagged for review"

6. Store in Database
   ├─ INSERT INTO attendance_logs:
   │  ├─ employee_id
   │  ├─ shift_id
   │  ├─ clock_in_time = $currentTime
   │  ├─ is_on_time / is_early_clockin / is_late_clockin (status flags)
   │  ├─ minutes_early / minutes_late (calculations)
   │  ├─ work_date = TODAY()
   │  ├─ device_ip = $_SERVER['REMOTE_ADDR']
   │  └─ device_user_agent = $_SERVER['HTTP_USER_AGENT']
   │
   └─ RETURN: Success response with time display

7. UI Response
   ├─ Display: "Clock In Successful at HH:MM AM"
   ├─ Show warning if flagged (early/late)
   ├─ Show countdown to shift end
   ├─ Enable "Clock Out" button
   └─ Log success in real-time dashboard (all employees see update)
```

### 4.2 Clock-Out Process
```
WHEN Employee clicks "Clock Out":

1. Get Current Time & Validate
   ├─ $currentTime = getCurrentRealTime()
   ├─ Check: Clocked in today (attendance_logs.clock_out_time IS NULL)
   └─ Throw error if not clocked in

2. Get Shift & Clock-In Info
   ├─ Query attendance log for today
   ├─ Get shift end_time and settings
   └─ Calculate expected shift duration

3. Validate Clock-Out Time Against Shift
   ├─ Shift End: 05:00 PM
   ├─ Current Time: 4:45 PM
   │
   ├─ Status Determination:
   │  ├─ IF $currentTime < shift_end_time:
   │  │  └─ Status: EARLY_CLOCKOUT (flag: is_early_clockout = TRUE)
   │  ├─ ELSE IF $currentTime > shift_end_time:
   │  │  └─ Status: LATE_CLOCKOUT (flag: is_late_clockout = TRUE)
   │  └─ ELSE:
   │     └─ Status: ON_TIME (is_on_time = TRUE)
   │
   └─ Calculate minutes_early / minutes_late / is_overtime

4. Check Restrictions (based on shift settings)
   ├─ IF allow_clock_out_after_end = FALSE 
   │  AND $currentTime > shift_end_time:
   │  └─ LOCK: Show error "Cannot clock out after shift ends"
   │
   ├─ IF flag_early_clockout = TRUE 
   │  AND $currentTime < shift_end_time:
   │  └─ WARN: Show warning "Early clock-out will be flagged"
   │
   └─ IF is_overtime = TRUE:
       └─ NOTIFY: "Overtime recorded: XX minutes"

5. Calculate Work Duration
   ├─ Total Minutes = TIMEDIFF(clock_out_time, clock_in_time)
   ├─ Required Minutes = TIMEDIFF(shift_end, shift_start)
   ├─ IF Total Minutes > Required + 30:
   │  └─ is_overtime = TRUE
   └─ Store in: minutes_worked

6. Update Database
   ├─ UPDATE attendance_logs SET:
   │  ├─ clock_out_time = $currentTime
   │  ├─ is_early_clockout / is_late_clockout (status flags)
   │  ├─ minutes_early / minutes_late (calculations)
   │  ├─ minutes_worked (total duration)
   │  ├─ is_overtime (if applicable)
   │  └─ updated_at = NOW()
   │
   └─ RETURN: Success response

7. UI Response
   ├─ Display: "Clock Out Successful at HH:MM PM"
   ├─ Show total worked time: "HH:MM"
   ├─ Show any flags (early/late/overtime)
   ├─ Disable "Clock Out" button
   ├─ Update real-time dashboard
   └─ Option: "View Today's Summary"
```

### 4.3 Real-Time Validations
```
ON INITIAL LOAD (Dashboard/Clock Page):

1. Get Latest Attendance Status
   ├─ Query: SELECT * FROM attendance_logs 
      WHERE employee_id = {id} AND work_date = TODAY()
   └─ If exists: Show clocked-in status, elapsed time

2. Real-Time Clock Display
   ├─ Update system time every 1 second via JavaScript
   ├─ Display: Current Time (HH:MM:SS)
   ├─ Show: Shift Name, Start Time, End Time
   └─ Calculate: Time remaining in shift

3. Restrict Multiple Clock-Ins
   ├─ IF clock_in_time EXISTS for today:
   │  └─ Hide "Clock In" button
   │     Show "Already Clocked In" message
   │     Show elapsed time since clock-in
   │
   └─ IF clock_in_time AND clock_out_time EXIST:
      └─ Hide both buttons
         Show "Day Completed" message
         Show total work duration

4. Geolocation (Optional Enhancement)
   ├─ Request browser geolocation on clock-in
   ├─ Store latitude, longitude, accuracy
   ├─ Compare against office location (optional radius check)
   └─ Display location on admin dashboard
```

---

## 5. ADMIN APPROVAL FEATURES

### 5.1 Registration Approval Interface
```
PATH: /admin/registration-approvals

DISPLAY:
├─ Filter Options:
│  ├─ Status: Pending | Approved | Rejected
│  ├─ Department Filter
│  ├─ Date Range
│  └─ Search by Name/Email
│
├─ Pending Registrations Table:
│  ├─ Columns:
│  │  ├─ Employee ID (auto-generated)
│  │  ├─ Full Name
│  │  ├─ Email
│  │  ├─ Phone
│  │  ├─ Department
│  │  ├─ Position
│  │  ├─ Email Verified Status (badge: ✓ Verified / ✗ Unverified)
│  │  ├─ Applied Date
│  │  └─ Actions
│  │
│  └─ Pagination (20 per page)
│
├─ Bulk Actions:
│  ├─ Select Multiple checkbox
│  ├─ "Approve Selected" button
│  └─ "Reject Selected" button
│
└─ Individual Actions:
   ├─ View Profile (modal or detail page)
   ├─ Approve (single click with confirmation)
   │  └─ Optional: Assign default shift
   ├─ Reject (opens reason modal)
   └─ Edit (change department, position)

ACTION: APPROVE REGISTRATION
├─ Update employee status = 'active'
├─ Set approved_by = current_admin_id
├─ Set approved_at = NOW()
├─ Send approval email to employee
├─ Log admin action in audit trail
└─ Refresh table, remove from pending list

ACTION: REJECT REGISTRATION
├─ Show modal: "Enter rejection reason"
├─ Update employee status = 'rejected'
├─ Store rejection_reason in database
├─ Send rejection email with reason
├─ Keep record for audit purposes
└─ Refresh table, remove from pending list
```

### 5.2 Attendance Request Approval
```
PATH: /admin/attendance-requests or /requests/manage

DISPLAY:
├─ Filter Options:
│  ├─ Status: Pending | Approved | Rejected
│  ├─ Request Type: Adjust Time | Add Missing | Remove Incorrect
│  ├─ Date Range
│  └─ Employee Filter
│
├─ Pending Requests Table:
│  ├─ Columns:
│  │  ├─ Employee Name
│  │  ├─ Request Type
│  │  ├─ Reason
│  │  ├─ Requested Clock In/Out Times
│  │  ├─ Status
│  │  ├─ Requested Date
│  │  └─ Actions
│  │
│  └─ Pagination
│
└─ Individual Actions:
   ├─ View Details (modal showing full request)
   ├─ Approve (with confirmation)
   ├─ Reject (with reason modal)
   └─ Comment/Notes field

ACTION: APPROVE REQUEST
├─ Update request status = 'approved'
├─ Set approved_by = current_admin_id
├─ If "Adjust Time": Update attendance_logs with new times
├─ If "Add Missing": Insert new record
├─ If "Remove Incorrect": Delete record
├─ Send confirmation email to employee
└─ Log action in audit trail

ACTION: REJECT REQUEST
├─ Update request status = 'rejected'
├─ Store rejection_reason
├─ Send rejection email to employee
└─ Keep original attendance unchanged
```

### 5.3 Dashboard Overview (Admin)
```
PATH: /dashboard

DISPLAY:
├─ Key Metrics Cards:
│  ├─ Total Employees
│  ├─ Active Today (clocked in)
│  ├─ Pending Registrations
│  ├─ Pending Attendance Requests
│  └─ Pending Leave Requests
│
├─ Real-Time Employee Status:
│  ├─ Live feed of clock-in/out events
│  ├─ Display: Name | Time | Status (On-Time/Late/Early)
│  ├─ Auto-refresh every 5 seconds (AJAX/WebSocket)
│  └─ Show last 10 actions
│
├─ Attendance Summary Chart:
│  ├─ Line chart: Days vs. On-Time %
│  ├─ Bar chart: Departments comparison
│  └─ Pie chart: Attendance status distribution
│
└─ Alerts & Notifications:
   ├─ Late arrivals (flagged)
   ├─ Early departures (flagged)
   ├─ Overtime occurrences
   └─ Critical issues (e.g., missing clock-out)
```

---

## 6. USER INTERFACE DESIGN

### 6.1 Color Scheme & Branding
```
Primary Color: #007BFF (Professional Blue)
Secondary Color: #6C757D (Gray)
Success: #28A745 (Green)
Danger: #DC3545 (Red)
Warning: #FFC107 (Orange/Yellow)
Info: #17A2B8 (Cyan)

Font: Segoe UI, Roboto, sans-serif
Responsive Breakpoints: 320px, 768px, 1024px, 1440px
```

### 6.2 Layout Structure
```
Every page includes:
├─ Header/Navbar
│  ├─ Logo + System Name
│  ├─ Quick Time Display (current time)
│  ├─ Navigation Menu (role-based)
│  ├─ User Profile Dropdown
│  │  ├─ View Profile
│  │  ├─ Settings
│  │  └─ Logout
│  └─ Notifications Bell (badge with count)
│
├─ Sidebar Menu (collapsible on mobile)
│  ├─ Dashboard
│  ├─ Attendance (with Clock In/Clock Out)
│  ├─ Attendance History / Reports
│  ├─ Leave Requests
│  ├─ [Admin Only] Registration Approvals
│  ├─ [Admin Only] Request Management
│  ├─ [Admin Only] Reports & Analytics
│  ├─ [Admin Only] Shift Settings
│  ├─ [Admin Only] Manage Employees
│  └─ Profile / Settings
│
├─ Main Content Area
│  ├─ Breadcrumb navigation
│  ├─ Page title
│  └─ Dynamic content
│
└─ Footer
   ├─ System Status
   ├─ Support Link
   └─ Copyright
```

### 6.3 Key Pages with UI Details

#### A. Clock In/Out Page (Employee)
```
PAGE: /attendance/create

LAYOUT:
├─ Large Card: Clock Status
│  ├─ Current Time (digital clock, updates every 1 sec): 09:34:52 AM
│  ├─ Today's Date: March 27, 2026
│  ├─ Shift Information:
│  │  ├─ Shift: Morning Shift
│  │  ├─ Time: 08:00 AM - 05:00 PM
│  │  ├─ Duration: 9 hours
│  │  └─ Grace Period: 5 minutes
│  │
│  ├─ Current Status Badge:
│  │  ├─ IF clocked in: "CLOCKED IN (08:15 AM)" [Green]
│  │  ├─ IF clocked out: "DAY COMPLETED" [Gray]
│  │  └─ IF not clocked in: "NOT CLOCKED IN" [Red]
│  │
│  ├─ Elapsed Time Display (if clocked in):
│  │  └─ "Worked: 1 hour 45 minutes"
│  │
│  ├─ Main Button Section:
│  │  ├─ IF not clocked in:
│  │  │  ├─ Button: Clock In (Large, Primary Blue, Full Width)
│  │  │  ├─ Icon: Play Circle
│  │  │  └─ On Hover: "Click to record your time"
│  │  │
│  │  └─ IF clocked in:
│  │     ├─ Button: Clock Out (Large, Danger Red, Full Width)
│  │     ├─ Icon: Stop Circle
│  │     └─ On Hover: "Click to end your work day"
│  │
│  └─ Secondary Buttons:
│     ├─ "Today's Summary" (Light button)
│     ├─ "Attendance History" (Light button)
│     └─ "Request Adjustment" (Light button, if needed)
│
├─ Information Panel:
│  ├─ Today's Clock-In Details (if clocked in):
│  │  ├─ Clock-In Time: 08:15 AM
│  │  ├─ Clock-In Status: LATE (2 minutes past grace period)
│  │  ├─ Warning Badge: "Late arrival flagged for review"
│  │  └─ Device: Windows Desktop
│  │
│  └─ Upcoming Shifts (next 3 days):
│     ├─ Tomorrow: 08:00 AM - 05:00 PM
│     ├─ Day After: OFF
│     └─ Day 3: 08:00 AM - 05:00 PM
│
└─ Messages & Notifications:
   ├─ Success: "Clocked in successfully at 08:15 AM"
   ├─ Warning: "You clocked in 2 minutes late"
   └─ Error: "Already clocked out. Cannot clock in again today"
```

#### B. Dashboard (Employee)
```
PAGE: /dashboard

LAYOUT:
├─ Welcome Section
│  └─ "Welcome, John Doe" + Current Status
│
├─ Quick Stats Row:
│  ├─ Today's Status (card): On Time | Late | Not Clocked In
│  ├─ This Month Stats (card): 
│  │  ├─ Working Days: 20
│  │  ├─ Days Present: 18
│  │  └─ Attendance Rate: 90%
│  ├─ This Month Hours (card):
│  │  ├─ Total Worked: 180 hours
│  │  └─ Overtime: 5 hours
│  └─ Pending Requests (card):
│     ├─ Leave Requests: 1 pending
│     └─ Attendance Requests: 0 pending
│
├─ Attendance Chart (Last 7 Days):
│  ├─ Line chart: Time patterns
│  ├─ X-axis: Days
│  ├─ Y-axis: Clock-in time
│  └─ Color code: On-Time (Green) | Late (Red) | Absent (Gray)
│
├─ Recent Attendance:
│  ├─ Table: Last 5 days
│  ├─ Columns: Date | Clock In | Clock Out | Status | Worked Hours
│  └─ Link: "View Full History"
│
└─ Quick Actions:
   ├─ Button: Request Leave
   ├─ Button: Request Attendance Adjustment
   ├─ Button: View My Reports
   └─ Button: Manage Profile
```

#### C. Registration Approvals (Admin)
```
PAGE: /admin/registration-approvals

LAYOUT:
├─ Header Section:
│  ├─ Title: "Pending Registration Approvals"
│  ├─ Filter Section (Sticky):
│  │  ├─ Status dropdown: [Pending | Approved | Rejected]
│  │  ├─ Department filter
│  │  ├─ Date range picker
│  │  ├─ Search box (by name/email)
│  │  ├─ Button: Apply Filters
│  │  └─ Button: Clear Filters
│  │
│  └─ Stats Summary:
│     ├─ "Pending: 5 registrations"
│     ├─ "Approved (This Week): 12"
│     └─ "Rejected (This Week): 2"
│
├─ Bulk Actions Bar:
│  ├─ Checkbox: Select All
│  ├─ Selected Count: "2 registrations selected"
│  ├─ Button: Approve Selected (Primary)
│  └─ Button: Reject Selected (Danger)
│  └─ Info: "(Appears only when items selected)"
│
├─ Registrations Table:
│  ├─ Columns:
│  │  ├─ Checkbox (for bulk selection)
│  │  ├─ Employee ID (searchable link)
│  │  ├─ Full Name
│  │  ├─ Email (with copy button)
│  │  ├─ Phone
│  │  ├─ Department
│  │  ├─ Position
│  │  ├─ Email Verified: ✓ Verified | ✗ Not Verified (badge)
│  │  ├─ Applied Date (formatted: "2 days ago")
│  │  └─ Actions
│  │
│  ├─ Row Actions (on hover):
│  │  ├─ Button: View Profile (icon: eye)
│  │  ├─ Button: Approve (icon: check, green)
│  │  ├─ Button: Reject (icon: times, red)
│  │  └─ Button: Edit (icon: pencil, gray)
│  │
│  └─ Pagination:
│     ├─ Rows per page: 20 | 50 | 100
│     ├─ "Showing 1-20 of 47"
│     └─ Previous | Page Numbers | Next
│
├─ View Profile Modal (on "View" click):
│  ├─ Title: "Profile: John Doe"
│  ├─ Details:
│  │  ├─ Employee ID: EMP12345
│  │  ├─ Full Name: John Doe
│  │  ├─ Email: john@example.com (Verified ✓)
│  │  ├─ Phone: +1-555-1234
│  │  ├─ Department: IT
│  │  ├─ Position: Developer
│  │  └─ Registration Date: 2026-03-25
│  │
│  └─ Buttons:
│     ├─ Approve (Primary)
│     ├─ Reject (Danger)
│     └─ Close
│
└─ Approve/Reject Confirmation Modals:
   ├─ On Approve:
   │  ├─ "Are you sure you want to approve this registration?"
   │  ├─ Optional: Assign shift on approval
   │  └─ Buttons: Approve, Cancel
   │
   └─ On Reject:
      ├─ "Are you sure you want to reject this registration?"
      ├─ Text field: "Rejection reason (required)"
      └─ Buttons: Reject, Cancel
```

#### D. Leave Management
```
PAGE: /leave-requests (Employee view)

LAYOUT:
├─ My Leave Requests Section:
│  ├─ Tab 1: Pending (red badge if any)
│  ├─ Tab 2: Approved (green checkmark)
│  ├─ Tab 3: Rejected (red X)
│  │
│  └─ Leave Request Cards (or table):
│     ├─ Leave Type: Sick | Vacation | Urgent | Personal | Maternity
│     ├─ From - To: "March 28 - March 30, 2026"
│     ├─ Duration: "3 days"
│     ├─ Reason: "Personal reasons"
│     ├─ Status Badge: Pending | Approved | Rejected
│     ├─ Applied Date: "March 27, 2026"
│     └─ Action: View Details | Cancel (if pending)
│
└─ Request New Leave Button:
   └─ Opens form modal:
      ├─ Leave Type (dropdown)
      ├─ Start Date (date picker)
      ├─ End Date (date picker)
      ├─ Reason (text area)
      ├─ Attachments (file upload, optional)
      ├─ Duration preview: "X days"
      └─ Buttons: Submit, Cancel

PAGE: /admin/leave-requests (Admin view)

LAYOUT: Similar to registration approvals
├─ Filter by: Status, Employee, Leave Type, Date Range
├─ Table with: Employee Name | Leave Type | Duration | Reason | Status | Actions
├─ Bulk Approve/Reject actions
└─ Modal for approve/reject with confirmation

```

---

## 7. JAVASCRIPT & REAL-TIME FEATURES

### 7.1 Client-Side JavaScript (app.js)
```javascript
// Real-time Clock Display
class RealTimeClock {
    init() {
        this.updateClock();
        setInterval(() => this.updateClock(), 1000);
    }
    
    updateClock() {
        let now = new Date();
        let timeString = now.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        });
        document.getElementById('current-time').textContent = timeString;
    }
}

// Attendance Action Handler
class AttendanceManager {
    async clockIn() {
        // 1. Get current server time
        const response = await fetch('/attendance/clock-in', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken
            },
            body: JSON.stringify({
                device_info: this.getDeviceInfo()
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            this.showSuccessMessage(data.message);
            this.updateUIState('clocked_in');
            this.refreshRealTimeDashboard();
        } else {
            this.showErrorMessage(data.message, data.error_type);
        }
    }
    
    async clockOut() {
        // Similar structure for clock out
    }
    
    getDeviceInfo() {
        return {
            user_agent: navigator.userAgent,
            language: navigator.language,
            timezone: Intl.DateTimeFormat().resolvedOptions().timeZone
        };
    }
    
    updateUIState(state) {
        if (state === 'clocked_in') {
            document.getElementById('clock-in-btn').disabled = true;
            document.getElementById('clock-out-btn').disabled = false;
            this.startElapsedTimeCounter();
        } else if (state === 'clocked_out') {
            document.getElementById('clock-in-btn').disabled = false;
            document.getElementById('clock-out-btn').disabled = true;
            this.stopElapsedTimeCounter();
        }
    }
    
    startElapsedTimeCounter() {
        let clockInTime = new Date(document.getElementById('clock-in-time').dataset.time);
        setInterval(() => {
            let now = new Date();
            let diff = now - clockInTime;
            let hours = Math.floor(diff / 3600000);
            let minutes = Math.floor((diff % 3600000) / 60000);
            document.getElementById('elapsed-time').textContent = 
                `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
        }, 60000); // Update every minute
    }
}

// Real-time Dashboard Updates
class DashboardUpdater {
    init() {
        this.startRealtimeSync();
    }
    
    startRealtimeSync() {
        setInterval(() => {
            this.fetchLatestEvents();
        }, 5000); // Update every 5 seconds
    }
    
    async fetchLatestEvents() {
        const response = await fetch('/api/latest-attendance-events');
        const events = await response.json();
        this.updateLiveActivityFeed(events);
    }
    
    updateLiveActivityFeed(events) {
        const feedContainer = document.getElementById('activity-feed');
        feedContainer.innerHTML = '';
        
        events.forEach(event => {
            const eventHTML = `
                <div class="activity-item ${event.status}">
                    <span class="employee-name">${event.employee_name}</span>
                    <span class="action">${event.action}</span>
                    <span class="time">${event.time}</span>
                    <span class="status-badge ${event.status}">${event.status.toUpperCase()}</span>
                </div>
            `;
            feedContainer.insertAdjacentHTML('afterbegin', eventHTML);
        });
    }
}

// CAPTCHA Integration
class CaptchaManager {
    init() {
        // Initialize reCAPTCHA v3
        grecaptcha.ready(() => {
            this.setupCaptcha();
        });
    }
    
    setupCaptcha() {
        document.getElementById('login-form').addEventListener('submit', (e) => {
            e.preventDefault();
            
            grecaptcha.execute('RECAPTCHA_SITE_KEY', { action: 'login' }).then(token => {
                this.verifyAndSubmit(token);
            });
        });
    }
    
    async verifyAndSubmit(token) {
        const formData = new FormData(document.getElementById('login-form'));
        formData.append('captcha_token', token);
        
        const response = await fetch('/auth/login', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        if (data.success) {
            window.location.href = '/dashboard';
        } else {
            this.showCaptchaError(data.message);
        }
    }
}

// OTP Verification Handler
class OTPVerifier {
    init() {
        this.setupInput();
        this.startTimer();
    }
    
    setupInput() {
        const inputs = document.querySelectorAll('.otp-input');
        inputs.forEach((input, index) => {
            input.addEventListener('keyup', (e) => {
                if (e.key >= 0 && e.key <= 9) {
                    if (input.nextElementSibling) {
                        input.nextElementSibling.focus();
                    }
                }
                
                if (index === inputs.length - 1 && input.value) {
                    this.verifyOTP();
                }
            });
        });
    }
    
    async verifyOTP() {
        const otp = Array.from(document.querySelectorAll('.otp-input'))
            .map(input => input.value)
            .join('');
        
        const response = await fetch('/auth/verify-otp', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ otp, email: this.getEmail() })
        });
        
        const data = await response.json();
        if (data.success) {
            document.getElementById('otp-status').textContent = 'OTP Verified!';
            document.getElementById('otp-status').classList.add('success');
            setTimeout(() => window.location.href = data.redirect_url, 2000);
        } else {
            this.handleOTPError(data.message);
        }
    }
    
    startTimer() {
        let timeLeft = 300; // 5 minutes
        const timer = setInterval(() => {
            timeLeft--;
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            document.getElementById('otp-timer').textContent = 
                `${minutes}:${seconds.toString().padStart(2, '0')}`;
            
            if (timeLeft <= 0) {
                clearInterval(timer);
                this.expireOTP();
            }
        }, 1000);
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    new RealTimeClock().init();
    
    if (document.getElementById('attendance-manager')) {
        new AttendanceManager();
    }
    
    if (document.getElementById('activity-feed')) {
        new DashboardUpdater().init();
    }
    
    if (document.getElementById('login-form')) {
        new CaptchaManager().init();
    }
    
    if (document.getElementById('otp-input')) {
        new OTPVerifier().init();
    }
});
```

### 7.2 AJAX Communication & API Endpoints
```
Endpoint: POST /attendance/clock-in
Request:
{
    "device_info": {
        "user_agent": "Mozilla/5.0...",
        "language": "en-US",
        "timezone": "America/New_York"
    }
}

Response (Success):
{
    "success": true,
    "message": "Clocked in successfully",
    "data": {
        "clock_in_time": "2026-03-27 09:34:52",
        "shift_name": "Morning Shift",
        "status": "on_time",
        "warnings": []
    }
}

Response (Error - Early):
{
    "success": false,
    "message": "Too early to clock in",
    "error_type": "TOO_EARLY",
    "data": {
        "earliest_allowed": "2026-03-27 07:45:00",
        "current_time": "2026-03-27 07:30:00"
    }
}

Response (Error - Already clocked in):
{
    "success": false,
    "message": "Already clocked in today",
    "error_type": "ALREADY_CLOCKED_IN",
    "data": {
        "clock_in_time": "2026-03-27 08:15:00",
        "elapsed_time": "1 hour 45 minutes"
    }
}

---

Endpoint: POST /attendance/clock-out
(Similar request/response structure)

---

Endpoint: POST /auth/login
Request:
{
    "email": "john@example.com",
    "password": "SecurePassword123",
    "captcha_token": "token_from_recaptcha"
}

Response (Success):
{
    "success": true,
    "message": "Login successful",
    "redirect_url": "/dashboard"
}

Response (Error - Captcha failed):
{
    "success": false,
    "message": "Captcha verification failed",
    "error_type": "CAPTCHA_FAILED"
}

---

Endpoint: POST /auth/verify-otp
Request:
{
    "email": "john@example.com",
    "otp": "123456"
}

Response (Success):
{
    "success": true,
    "message": "OTP verified successfully",
    "redirect_url": "/registration-pending"
}

Response (Error):
{
    "success": false,
    "message": "Invalid OTP",
    "attempts_left": 2
}

---

Endpoint: GET /api/latest-attendance-events
Query params: limit=10, offset=0

Response:
{
    "success": true,
    "events": [
        {
            "id": 1,
            "employee_name": "John Doe",
            "action": "Clock In",
            "time": "09:34:52 AM",
            "status": "on_time",
            "timestamp": "2026-03-27T09:34:52Z"
        },
        {
            "id": 2,
            "employee_name": "Jane Smith",
            "action": "Clock Out",
            "time": "05:15:30 PM",
            "status": "late",
            "timestamp": "2026-03-27T17:15:30Z"
        }
    ]
}
```

---

## 8. FEATURES SUMMARY

### Currently Implemented Features
- ✅ Employee attendance tracking (clock in/out)
- ✅ Shift management and settings
- ✅ Basic dashboard
- ✅ Attendance reports
- ✅ Leave request management

### Features to Implement (as per requirements)
- ✅ **Real-time system clock** (automatic updates every second)
- ✅ **OTP verification system** (email-based, 6-digit code, 5-minute expiry)
- ✅ **Registration approval workflow** (pending → approved/rejected)
- ✅ **CAPTCHA on login** (Google reCAPTCHA v3)
- ✅ **Email verification** (real email validation, OTP delivery)
- ✅ **Time in/out restrictions** (based on shift settings)
- ✅ **Shift time validation logic** (early/late detection, flagging)
- ✅ **Real-time dashboard** (AJAX updates every 5 seconds)
- ✅ **Admin approval panel** (registration and attendance requests)
- ✅ **Mobile responsive design** (all pages work on mobile)
- ✅ **Geolocation tracking** (optional, store lat/long on clock-in)
- ✅ **Overtime detection** (automatic calculation)
- ✅ **Audit trail** (log all admin actions)

---

## 9. TECHNICAL REQUIREMENTS

### Server Requirements
- PHP 7.4+
- MySQL 5.7+
- Apache with mod_rewrite enabled
- OpenSSL extension (for email encryption)

### PHP Libraries
- PHPMailer (for email delivery)
- PHPSecureSessionHandler (for secure sessions)
- Google reCAPTCHA v3 client library

### Frontend Libraries
- Bootstrap 5 (CSS framework)
- Chart.js (for analytics charts)
- jQuery (for AJAX)
- Moment.js (for date/time handling)
- Google reCAPTCHA v3 script

### Security Implementations
- CSRF token validation on all forms
- Password hashing (bcrypt)
- SQL prepared statements
- XSS protection (output escaping)
- HTTPS enforcement
- Rate limiting on login attempts
- Secure session handling
- Email verification before account activation

---

## 10. DATABASE QUERIES (EXAMPLES)

### Get Employee's Shift for Today
```sql
SELECT ts.* FROM shift_settings ts
JOIN employee_shifts es ON ts.id = es.shift_id
WHERE es.employee_id = ? AND es.assigned_date = CURDATE()
LIMIT 1;
```

### Clock In Validation Query
```sql
SELECT attendance_logs.id FROM attendance_logs
WHERE employee_id = ? 
AND work_date = CURDATE()
LIMIT 1;
```

### Get Pending Approvals
```sql
SELECT e.*, 
       CASE 
           WHEN e.email_verified = 1 THEN 'Verified'
           ELSE 'Not Verified'
       END as verification_status
FROM employees e
WHERE e.status = 'pending_approval'
ORDER BY e.created_at DESC
LIMIT 20 OFFSET ?;
```

### Get Late Arrivals for Today
```sql
SELECT e.first_name, e.last_name, al.clock_in_time, al.minutes_late
FROM attendance_logs al
JOIN employees e ON al.employee_id = e.id
WHERE al.work_date = CURDATE() 
AND al.is_late_clockin = TRUE
ORDER BY al.minutes_late DESC;
```

---

## 11. DEPLOYMENT CHECKLIST

- [ ] Create all database tables from schema
- [ ] Configure email service (SMTP settings)
- [ ] Set up Google reCAPTCHA v3 account and get keys
- [ ] Configure environment variables (.env file)
- [ ] Set up SSL certificate
- [ ] Configure file upload directories with proper permissions
- [ ] Set up automated backups
- [ ] Configure error logging and monitoring
- [ ] Test all approval workflows
- [ ] Test OTP delivery and verification
- [ ] Test clock-in/out with shift time restrictions
- [ ] Load test real-time dashboard updates
- [ ] Mobile responsive testing
- [ ] Security penetration testing

---

## 12. FUTURE ENHANCEMENTS (Optional)

- Biometric clock-in (fingerprint/face recognition)
- Mobile app (React Native/Flutter)
- Geofencing with automated clock-in
- Integration with PayHRM/Accounting systems
- Multi-language support
- Dark mode theme
- Advanced analytics and predictive reports
- Team-based shift scheduling
- Schedule swap requests
- Performance analytics per employee

---

## 13. ROLE-BASED ACCESS CONTROL (RBAC) & USER ROLES

### 13.1 User Roles & Hierarchy
```
1. SUPER_ADMIN (Owner/System Administrator)
   ├─ Full system control
   ├─ Manage all users/roles
   ├─ Configure system settings
   ├─ View system logs
   ├─ Override any decision
   └─ Cannot be deleted (must reassign first)

2. ADMIN (System Administrator)
   ├─ Approve/reject registrations
   ├─ Approve/reject leave requests
   ├─ Approve/reject attendance adjustments
   ├─ Manage shifts and schedules
   ├─ View all reports
   ├─ Manage departments
   ├─ Create/remove staff users
   └─ Export data

3. HR_STAFF (Human Resources)
   ├─ Approve/reject registrations (assigned departments only)
   ├─ View employee records
   ├─ Manage leave requests
   ├─ Generate HR reports
   ├─ Send bulk notifications
   └─ Cannot configure system settings

4. MANAGER (Department Manager)
   ├─ Approve/reject leave requests (team members only)
   ├─ View team attendance
   ├─ Approve/reject attendance adjustments (team only)
   ├─ Generate team reports
   ├─ Assign shifts to team members
   └─ Cannot approve new registrations

5. EMPLOYEE (Regular User)
   ├─ Clock in/out
   ├─ Request leave
   ├─ Request attendance adjustments
   ├─ View own attendance history
   ├─ View own profile
   └─ Cannot access admin features

6. GUEST (Unauthenticated)
   ├─ View public registration form
   ├─ View login page
   └─ Cannot access any other features
```

### 13.2 Permission Matrix
```
PERMISSION                          | SUPER_ADMIN | ADMIN | HR_STAFF | MANAGER | EMPLOYEE | GUEST
------------------------------------|-------------|-------|----------|---------|----------|-------
authentication.login                | ✓           | ✓     | ✓        | ✓       | ✓        | -
authentication.logout               | ✓           | ✓     | ✓        | ✓       | ✓        | -
authentication.register             | ✓           | ✓     | ✓        | ✓       | ✓        | ✓
authentication.forgot_password      | ✓           | ✓     | ✓        | ✓       | ✓        | ✓
registration.view_pending           | ✓           | ✓     | ✓(dept)  | ✓(team) | -        | -
registration.approve               | ✓           | ✓     | ✓(dept)  | -       | -        | -
registration.reject                | ✓           | ✓     | ✓(dept)  | -       | -        | -
attendance.clock_in                | ✓           | ✓     | ✓        | ✓       | ✓        | -
attendance.clock_out               | ✓           | ✓     | ✓        | ✓       | ✓        | -
attendance.view_own                | ✓           | ✓     | ✓        | ✓       | ✓        | -
attendance.view_all                | ✓           | ✓     | ✓(dept)  | ✓(team) | -        | -
attendance.view_reports            | ✓           | ✓     | ✓        | ✓(team) | -        | -
attendance.request_adjustment      | ✓           | ✓     | ✓        | ✓       | ✓        | -
attendance.approve_adjustment      | ✓           | ✓     | ✓        | ✓(team) | -        | -
leave.request                      | ✓           | ✓     | ✓        | ✓       | ✓        | -
leave.approve                      | ✓           | ✓     | ✓        | ✓(team) | -        | -
leave.view_own                     | ✓           | ✓     | ✓        | ✓       | ✓        | -
leave.view_all                     | ✓           | ✓     | ✓(dept)  | ✓(team) | -        | -
shift.manage                       | ✓           | ✓     | -        | -       | -        | -
shift.assign                       | ✓           | ✓     | -        | ✓(team) | -        | -
employee.manage                    | ✓           | ✓     | ✓        | -       | -        | -
employee.view_profile              | ✓           | ✓     | ✓        | ✓(team) | ✓(own)   | -
employee.deactivate                | ✓           | ✓     | -        | -       | -        | -
department.manage                  | ✓           | ✓     | -        | -       | -        | -
system.settings                    | ✓           | ✓     | -        | -       | -        | -
system.view_logs                   | ✓           | ✓     | -        | -       | -        | -
system.backup                      | ✓           | ✓     | -        | -       | -        | -
reports.generate                   | ✓           | ✓     | ✓        | ✓(team) | -        | -
reports.export                     | ✓           | ✓     | ✓        | ✓(team) | -        | -
notifications.send_bulk            | ✓           | ✓     | ✓        | -       | -        | -
audit_trail.view                   | ✓           | ✓     | -        | -       | -        | -

KEY: ✓ = Allowed | - = Denied | (dept) = Department restricted | (team) = Team restricted only | (own) = Own record only
```

### 13.3 Role Assignment Table (Database)
```sql
CREATE TABLE user_roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL UNIQUE,
    role_name ENUM('SUPER_ADMIN', 'ADMIN', 'HR_STAFF', 'MANAGER', 'EMPLOYEE', 'GUEST') 
        DEFAULT 'EMPLOYEE',
    assigned_by INT,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    effective_from DATE NOT NULL,
    effective_to DATE NULL,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (employee_id) REFERENCES employees(id),
    FOREIGN KEY (assigned_by) REFERENCES employees(id)
);

CREATE TABLE role_permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_name VARCHAR(50) NOT NULL,
    permission VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_role_permission (role_name, permission)
);
```

---

## 14. FORM VALIDATION & INPUT HANDLING

### 14.1 Field Validation Rules
```
REGISTRATION FORM:
├─ Full Name
│  ├─ Required: Yes
│  ├─ Type: String
│  ├─ Min length: 3
│  ├─ Max length: 100
│  ├─ Pattern: Letters, spaces, hyphens only
│  └─ Error: "Name must contain only letters and spaces"
│
├─ Email
│  ├─ Required: Yes
│  ├─ Type: Email
│  ├─ Max length: 255
│  ├─ Validation: RFC 5322 compliant
│  ├─ Check: Must be unique
│  ├─ Check: Must be deliverable (DNS MX record check)
│  └─ Error: "Invalid or already registered email"
│
├─ Phone
│  ├─ Required: Yes
│  ├─ Type: Phone
│  ├─ Pattern: +1-555-1234 or (555) 555-1234
│  ├─ Length: 10-15 digits
│  └─ Error: "Invalid phone format"
│
├─ Password
│  ├─ Required: Yes
│  ├─ Min length: 8 characters
│  ├─ Complexity: Must contain:
│  │  ├─ At least 1 uppercase letter (A-Z)
│  │  ├─ At least 1 lowercase letter (a-z)
│  │  ├─ At least 1 number (0-9)
│  │  └─ At least 1 special character (!@#$%^&*)
│  ├─ Check: Not in common password list
│  ├─ Check: Different from username/email
│  └─ Error: "Password must meet complexity requirements"
│
├─ Department
│  ├─ Required: Yes
│  ├─ Type: Dropdown (predefined values)
│  └─ Options: IT, HR, Finance, Operations, etc.
│
└─ Terms & Conditions
   ├─ Required: Yes
   ├─ Type: Checkbox
   └─ Error: "You must accept terms and conditions"

LOGIN FORM:
├─ Email/Employee ID
│  ├─ Required: Yes
│  ├─ Type: String or Email
│  └─ Max length: 255
│
├─ Password
│  ├─ Required: Yes
│  ├─ Type: Password
│  ├─ Min length: 1 (don't validate on login)
│  └─ Trimming: No (spaces matter)
│
└─ CAPTCHA
   ├─ Required: Yes
   └─ Type: reCAPTCHA v3 token

LEAVE REQUEST FORM:
├─ Leave Type
│  ├─ Required: Yes
│  └─ Type: Enum (sick, vacation, urgent, personal, maternity)
│
├─ Start Date
│  ├─ Required: Yes
│  ├─ Type: Date
│  ├─ Min: Today
│  ├─ Check: Not a weekend (unless configured)
│  └─ Check: Not a holiday
│
├─ End Date
│  ├─ Required: Yes
│  ├─ Type: Date
│  ├─ Min: Start Date
│  ├─ Check: Max 30 days difference
│  └─ Check: Not a past date
│
└─ Reason
   ├─ Required: Yes
   ├─ Type: Text area
   ├─ Min length: 10
   ├─ Max length: 500
   └─ Error: "Reason must be between 10 and 500 characters"
```

### 14.2 Server-Side Validation
```php
// Example validation function
public function validateRegistrationForm($data) {
    $errors = [];
    
    // Full Name validation
    if (empty($data['full_name'])) {
        $errors['full_name'] = 'Full name is required';
    } elseif (!preg_match('/^[a-zA-Z\s\-]{3,100}$/', $data['full_name'])) {
        $errors['full_name'] = 'Name must contain only letters and spaces';
    }
    
    // Email validation
    if (empty($data['email'])) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    } elseif ($this->emailExists($data['email'])) {
        $errors['email'] = 'Email already registered';
    }
    
    // Password validation
    if (empty($data['password'])) {
        $errors['password'] = 'Password is required';
    } elseif (strlen($data['password']) < 8) {
        $errors['password'] = 'Password must be at least 8 characters';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', 
                         $data['password'])) {
        $errors['password'] = 'Password must contain uppercase, lowercase, number and special character';
    }
    
    return empty($errors) ? true : $errors;
}
```

---

## 15. ERROR HANDLING & HTTP STATUS CODES

### 15.1 HTTP Status Codes
```
200 OK - Successful request
201 CREATED - Resource created successfully
204 NO CONTENT - Successful but no content to return
400 BAD REQUEST - Invalid input/malformed request
401 UNAUTHORIZED - Authentication required/failed
403 FORBIDDEN - Authenticated but not authorized
404 NOT FOUND - Resource not found
409 CONFLICT - Resource already exists/conflict
422 UNPROCESSABLE ENTITY - Validation error
429 TOO MANY REQUESTS - Rate limit exceeded
500 INTERNAL SERVER ERROR - Server error
503 SERVICE UNAVAILABLE - Maintenance/service down
```

### 15.2 Error Response Structure
```json
{
    "success": false,
    "error_code": "AUTH_INVALID_CREDENTIALS",
    "message": "User-friendly error message",
    "details": {
        "field": "email",
        "issue": "Email not found in system"
    },
    "timestamp": "2026-03-27T10:30:45Z",
    "request_id": "req_xyz123456"
}
```

### 15.3 Error Codes Reference
```
AUTH_INVALID_CREDENTIALS = Invalid email or password
AUTH_ACCOUNT_INACTIVE = Account not active or rejected
AUTH_ACCOUNT_LOCKED = Too many failed attempts
AUTH_SESSION_EXPIRED = Session timeout
AUTH_CAPTCHA_FAILED = CAPTCHA verification failed
AUTH_OTP_INVALID = Invalid OTP code
AUTH_OTP_EXPIRED = OTP expired
AUTH_EMAIL_NOT_VERIFIED = Email not verified yet
AUTH_UNAUTHORIZED = User not authenticated
AUTH_INSUFFICIENT_PERMISSION = User lacks required permission

REG_EMAIL_EXISTS = Email already registered
REG_EMPLOYEE_ID_EXISTS = Employee ID already exists
REG_INVALID_PHONE = Invalid phone format
REG_WEAK_PASSWORD = Password doesn't meet requirements

ATT_ALREADY_CLOCKED_IN = Already clocked in today
ATT_NOT_CLOCKED_IN = No clock-in record for today
ATT_TOO_EARLY = Cannot clock in, too early
ATT_NOT_TIME_YET = Not time to clock out yet
ATT_SHIFT_NOT_FOUND = No shift assigned for today
ATT_INVALID_TIME = Invalid time submission

LEAVE_DATE_CONFLICT = Leave dates conflict with existing request
LEAVE_INVALID_DATES = Invalid date range
LEAVE_INSUFFICIENT_BALANCE = Not enough leave balance
LEAVE_WEEKEND_NOT_ALLOWED = Weekend leave not allowed

VALID_UNKNOWN_ERROR = Unknown error occurred
VALID_FORM_REQUIRED = Form data required
VALID_DATABASE_ERROR = Database operation failed
```

---

## 16. EMAIL TEMPLATES & NOTIFICATIONS

### 16.1 Email Templates
```
1. REGISTRATION_CONFIRMATION (To: New Employee)
Subject: "Verify Your Email - [Company Name] Attendance System"

Body:
---
Dear [Employee Name],

Welcome to [Company Name] Attendance System!

You have successfully started your registration. To complete the process, 
please verify your email address using the code below:

OTP CODE: [6-digit code]
This code expires in 5 minutes.

If you did not request this, please ignore this email.

Best regards,
[Company Name] HR Department
---

2. REGISTRATION_APPROVAL (To: New Employee)
Subject: "Your Registration Has Been Approved - [Company Name]"

Body:
---
Dear [Employee Name],

Congratulations! Your registration has been approved.

Your account details:
- Employee ID: [ID]
- Username: [Email]
- Department: [Department]
- Position: [Position]
- Start Date: [Date]

You can now log in at: [Login URL]

Best regards,
[Company Name] HR Department
---

3. REGISTRATION_REJECTION (To: New Employee)
Subject: "Registration Status Update - [Company Name]"

Body:
---
Dear [Employee Name],

We reviewed your registration but unfortunately it was rejected.

Reason: [Rejection Reason]

If you have questions, please contact: [HR Email]

Best regards,
[Company Name] HR Department
---

4. OTP_VERIFICATION_EMAIL (To: Employee)
Subject: "Verify Your Email with OTP"

Body:
---
Your OTP verification code is: [6-digit code]

This code is valid for 5 minutes. Do not share this code with anyone.

If you didn't request this, please ignore.

---

5. LEAVE_REQUEST_SUBMITTED (To: Manager/Admin)
Subject: "New Leave Request - [Employee Name]"

Body:
---
Leave Request Details:
- Employee: [Name]
- Leave Type: [Type]
- Duration: [Start Date] to [End Date] ([Number] days)
- Reason: [Reason]

Please review and approve/reject at: [Approval URL]

---

6. LEAVE_REQUEST_APPROVED (To: Employee)
Subject: "Your Leave Request Has Been Approved"

Body:
---
Dear [Employee Name],

Your leave request has been approved.

Details:
- Type: [Leave Type]
- Duration: [Start Date] to [End Date]  
- Days: [Number of days]

Please ensure handover is completed before your leave.

---

7. LEAVE_REQUEST_REJECTED (To: Employee)
Subject: "Your Leave Request Has Been Rejected"

Body:
---
Dear [Employee Name],

Your leave request has been rejected.

Details:
- Type: [Leave Type]
- Duration: [Start Date] to [End Date]

Reason for rejection: [Reason]

You can submit a new request or contact [HR Email] for clarification.

---

8. LATE_ARRIVAL_NOTIFICATION (To: Admin, Daily)
Subject: "Daily Attendance Report - Late Arrivals"

Body:
---
The following employees clocked in late today ([Date]):

[Table of employees with names, clock-in times, and minutes late]

Please review for attendance flags/warnings.

---

9. ATTENDANCE_ADJUSTMENT_APPROVED (To: Employee)
Subject: "Your Attendance Adjustment Has Been Approved"

Body:
---
Dear [Employee Name],

Your attendance adjustment request has been approved.

Request Details:
- Type: [Adjust Time/Add Missing/Remove]
- Original Time: [Original]
- Adjusted Time: [Adjusted]

The change has been applied to your attendance record.

---

10. PASSWORD_RESET (To: Employee)
Subject: "Reset Your Password - [Company Name]"

Body:
---
You requested to reset your password.

Click this link (valid for 1 hour): [Reset Link]

If you didn't request this, ignore this email.

---
```

### 16.2 Notification Types
```
EMAIL NOTIFICATIONS:
├─ Registration confirmation & approval
├─ Login/logout alerts (optional)
├─ Leave request status updates
├─ Attendance adjustment approvals
├─ Daily summary reports
├─ Important alerts (missing clock-out, etc.)
└─ Password reset/security alerts

IN-APP NOTIFICATIONS (Dashboard/Sidebar):
├─ Pending approvals count
├─ Leave requests status
├─ Attendance flags
├─ System messages
└─ Real-time updates

SMS NOTIFICATIONS (Optional):
├─ OTP codes
├─ Leave approvals
└─ Critical alerts

PUSH NOTIFICATIONS (Mobile, Optional):
├─ Shift reminders
├─ Clock-in/out confirmations
└─ Approvals/rejections
```

---

## 17. AUDIT TRAIL & ACTIVITY LOGGING

### 17.1 Audit Trail Table
```sql
CREATE TABLE audit_trail (
    id INT PRIMARY KEY AUTO_INCREMENT,
    actor_id INT NOT NULL,
    action_type VARCHAR(50) NOT NULL,
    resource_type VARCHAR(50) NOT NULL,
    resource_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    http_method VARCHAR(10),
    endpoint VARCHAR(255),
    response_code INT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (actor_id) REFERENCES employees(id),
    INDEX idx_action_type (action_type),
    INDEX idx_timestamp (timestamp),
    INDEX idx_actor_id (actor_id)
);
```

### 17.2 Auditable Actions
```
AUTHENTICATION:
├─ user.login (success & failure)
├─ user.logout
├─ user.password_change
├─ user.password_reset
└─ user.account_locked

REGISTRATION:
├─ registration.submit
├─ registration.approve
├─ registration.reject
└─ user.email_verified

ATTENDANCE:
├─ attendance.clock_in
├─ attendance.clock_out
├─ attendance.adjustment_requested
├─ attendance.adjustment_approved
└─ attendance.adjustment_rejected

LEAVE:
├─ leave.request_submitted
├─ leave.request_approved
├─ leave.request_rejected
└─ leave.request_cancelled

EMPLOYEE MANAGEMENT:
├─ employee.created
├─ employee.updated
├─ employee.deactivated
├─ employee.role_assigned
└─ employee.department_changed

SYSTEM:
├─ system.setting_changed
├─ system.permission_modified
├─ shift.created
├─ shift.modified
└─ report.generated
```

### 17.3 Audit Log Entry Example
```json
{
    "id": 1234,
    "actor_id": 5,
    "actor_name": "Admin User",
    "action_type": "registration.approve",
    "resource_type": "employee",
    "resource_id": 42,
    "resource_name": "John Doe",
    "old_values": {
        "status": "pending_approval"
    },
    "new_values": {
        "status": "active",
        "approved_by": 5,
        "approved_at": "2026-03-27T10:30:45Z"
    },
    "ip_address": "192.168.1.100",
    "user_agent": "Mozilla/5.0...",
    "http_method": "POST",
    "endpoint": "/api/registrations/42/approve",
    "response_code": 200,
    "timestamp": "2026-03-27T10:30:45Z"
}
```

---

## 18. ADVANCED SECURITY MEASURES

### 18.1 Password Security
```
├─ Hashing Algorithm: bcrypt (cost: 12)
├─ Password History: Store last 5 password hashes
├─ Password Expiry: Optional (configurable)
├─ Password Minimum Age: 24 hours between changes
├─ Account Lockout: After 5 failed attempts
├─ Lockout Duration: 15 minutes
├─ Failed Attempt Log: Store all with IP/browser
└─ Password Reset Link: Valid for 1 hour only
```

### 18.2 Session Security
```
├─ Session Handler: Database-backed (not files)
├─ Session Timeout: 2 hours of inactivity
├─ Session Fixation Protection: Regenerate ID on login
├─ Session Hijacking Protection: IP + User-Agent validation
├─ CSRF Protection:
│  ├─ Generate unique token per page
│  ├─ Validate on all POST/PUT/DELETE
│  └─ Token rotation after 30 minutes
├─ Secure Cookies:
│  ├─ HttpOnly flag: Yes
│  ├─ Secure flag: Yes (HTTPS only)
│  ├─ SameSite: Strict
│  └─ Expiry: 30 days (remember me)
└─ Multiple Session Support: Limited to 3 active sessions per user
```

### 18.3 Data Encryption
```
├─ Transmission: HTTPS/TLS 1.3 minimum
├─ Sensitive Fields Encrypted in Database:
│  ├─ Phone numbers
│  ├─ SSN (if stored)
│  ├─ API tokens
│  └─ Emergency contact info
├─ Encryption Algorithm: AES-256-GCM
├─ Key Management:
│  ├─ Keys stored in environment (not database)
│  ├─ Key rotation: Annual
│  └─ Separate keys per sensitive data type
└─ Database Backups: Encrypted at rest
```

### 18.4 API Security
```
├─ Rate Limiting:
│  ├─ Login endpoint: 5 requests per 15 minutes per IP
│  ├─ General endpoints: 100 requests per minute per user
│  └─ Public endpoints: 30 requests per minute per IP
├─ API Authentication:
│  ├─ Token-based (JWT or session)
│  ├─ Signature validation
│  └─ Timestamp validation (prevent replay)
├─ Input Validation:
│  ├─ Type checking
│  ├─ Length limits
│  ├─ Format validation
│  └─ Sanitization (SQL injection prevention)
├─ Output Encoding:
│  ├─ JSON escaping
│  ├─ HTML entity encoding
│  └─ XSS prevention
└─ CORS Policy:
   ├─ Allowed origins: Configured
   ├─ Methods: GET, POST, PUT, DELETE only
   └─ Credentials: SameSite only
```

### 18.5 File Upload Security
```
Allowed File Types:
├─ Leave request documents: PDF, DOC, DOCX (max 5MB)
├─ Profile photos: JPG, PNG, GIF (max 2MB)
└─ Attachments: PDF, XLS (max 10MB)

Validation:
├─ Check MIME type (server-side)
├─ Check file signature (magic bytes)
├─ Scan for viruses (ClamAV)
├─ Store outside webroot
├─ Rename with random UUID
├─ Set execute permission to false
└─ Implement download with Content-Disposition
```

---

## 19. HOLIDAY & WEEKEND MANAGEMENT

### 19.1 Holiday Configuration
```sql
CREATE TABLE holidays (
    id INT PRIMARY KEY AUTO_INCREMENT,
    holiday_name VARCHAR(100) NOT NULL,
    holiday_date DATE NOT NULL UNIQUE,
    holiday_type ENUM('national', 'regional', 'company') DEFAULT 'national',
    is_recurring BOOLEAN DEFAULT FALSE,
    recurring_month INT,
    recurring_day INT,
    is_paid BOOLEAN DEFAULT TRUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT,
    FOREIGN KEY (created_by) REFERENCES employees(id),
    INDEX idx_date (holiday_date)
);
```

### 19.2 Weekend Configuration
```
DEFAULT WEEKENDS: Saturday & Sunday

CONFIGURATION OPTIONS:
├─ Weekend days (per country)
├─ Half-day holidays (e.g., some Fridays)
├─ Working Saturdays (if applicable)
└─ Extended weekends (holiday + adjacent weekend)

NON-WORKING DAY IMPLICATIONS:
├─ Cannot clock in/out on non-working days
├─ Attendance not required on non-working days
├─ Leave request cannot span non-working unless specified
├─ Absence on non-working day = not marked as absent
└─ Shift settings may differ on holidays
```

### 19.3 Shift Logic for Holidays
```
IF date is holiday:
├─ Check: Is employee required to work?
├─ IF no: Cannot clock in, not marked absent
├─ IF yes: Apply special shift settings
│  ├─ May have different start/end times
│  ├─ Overtime pay multiplier
│  └─ Separate tracking rules
└─ Leave on holiday: Requires approval
```

---

## 20. COMPREHENSIVE REPORT TYPES

### 20.1 Available Reports
```
EMPLOYEE REPORTS:
├─ Personal Attendance Summary
│  └─ Daily, weekly, monthly, annual breakdown
├─ Leave Balance Report
│  ├─ Used, available, pending
│  └─ By leave type
├─ Overtime Report
│  ├─ Total overtime hours
│  └─ By department/role
└─ Personal Attendance History
   └─ Detailed daily log

DEPARTMENT REPORTS:
├─ Attendance Summary
│  ├─ By employee
│  └─ Totals and percentages
├─ Late Arrivals Report
│  ├─ Frequency analysis
│  └─ Impact measurement
├─ Leave Distribution
│  └─ By type and employee
├─ Overtime Distribution
│  └─ Top overtime employees
└─ Team Efficiency Metrics
   ├─ Punctuality percentage
   ├─ Attendance rate
   └─ Productivity indicators

ADMIN REPORTS:
├─ System-wide Attendance Dashboard
│  ├─ Organization overview
│  ├─ Department comparison
│  └─ Trends and patterns
├─ Compliance Report
│  ├─ Unapproved registrations
│  ├─ Pending requests
│  └─ Policy violations
├─ Audit Trail Report
│  ├─ All user actions
│  ├─ Admin approvals/rejections
│  └─ System changes
├─ Data Export Report
│  ├─ For payroll systems
│  ├─ For compliance audits
│  └─ GDPR data exports
└─ System Performance Report
   ├─ Database performance
   ├─ API response times
   └─ Error rates

REPORT FILTERING:
├─ Date range (From/To)
├─ Department(s)
├─ Employee(s)
├─ Status (approved, pending, rejected)
├─ Type (leave type, shift, etc.)
└─ Custom filters
```

### 20.2 Data Export Formats
```
SUPPORTED FORMATS:
├─ PDF (with charts and formatting)
├─ CSV (for Excel)
├─ XLSX (Excel sheets)
├─ JSON (for data integration)
└─ XML (for legacy systems)

EXPORT SCHEDULING:
├─ On-demand export
├─ Scheduled exports (daily, weekly, monthly)
├─ Email delivery of exports
└─ Automatic archive after X days
```

---

## 21. DATA RETENTION & PRIVACY

### 21.1 Data Retention Policy
```
RETENTION BY DATA TYPE:

Active Employees:
├─ Attendance logs: Keep indefinitely
├─ Leave requests: Keep indefinitely
├─ Login history: 1 year
└─ Audit trail: 2 years

Inactive/Deleted Employees:
├─ Employee record: 7 years (legal/tax requirement)
├─ Attendance data: 7 years
├─ Leave history: 7 years
├─ Login history: 90 days
└─ Audit trail: 2 years

Temporary Data:
├─ OTP codes: 5 minutes after use
├─ Failed login attempts: 90 days
├─ Session data: Until expiry or logout
└─ File uploads: Until related request deleted

DATA ARCHIVAL:
├─ Quarterly backup of older data
├─ Move to cold storage after 1 year
├─ Compress and encrypt archives
└─ Keep retrieval logs

DATA DELETION:
├─ Soft delete (mark as deleted, keep data)
├─ Hard delete after retention period (secure wipe)
└─ Audit log of deletions
```

### 21.2 GDPR & Privacy Compliance
```
RIGHT TO BE FORGOTTEN:
├─ Employee can request data deletion
├─ Admin initiates deletion process
├─ Records anonymized instead of deleted (for retention)
├─ Personal data removed, statistical data kept
└─ Confirmation email sent

DATA SUBJECT ACCESS REQUEST (DSAR):
├─ Employee can request personal data copy
├─ Generate CSV/JSON export of all data
├─ Include all personal information
├─ Response within 30 days
└─ Format: PDF or standard electronic format

PRIVACY NOTICE:
├─ Display on registration page
├─ Consent checkbox required
├─ Regular reminders of privacy policy
└─ Easy access to policy document

DATA BREACH NOTIFICATION:
├─ Immediate detection & investigation
├─ Notify affected employees within 72 hours
├─ Report to data protection authority
├─ Public communication if required
└─ Incident log in audit trail
```

---

## 22. SYSTEM CONFIGURATION & ENVIRONMENT SETUP

### 22.1 Configuration File (.env)
```
# Database
DB_HOST=localhost
DB_PORT=3306
DB_NAME=attendance_db
DB_USER=root
DB_PASSWORD=password
DB_CHARSET=utf8mb4

# Application
APP_NAME="Attendance Management System"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://attendance.company.com
APP_TIMEZONE=America/New_York

# Security
ENCRYPTION_KEY=your_32_byte_key_here
JWT_SECRET=your_jwt_secret_key
SESSION_TIMEOUT=7200
ENCRYPTION_ALGORITHM=AES-256-GCM

# Email Configuration
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=noreply@company.com
MAIL_PASSWORD=smtp_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@company.com
MAIL_FROM_NAME="Company Attendance"

# reCAPTCHA
RECAPTCHA_SITE_KEY=your_recaptcha_site_key
RECAPTCHA_SECRET_KEY=your_recaptcha_secret_key
RECAPTCHA_THRESHOLD=0.5

# File Upload
MAX_UPLOAD_SIZE=10485760  # 10MB in bytes
UPLOAD_PATH=/var/www/uploads
ALLOWED_EXTENSIONS=pdf,doc,docx,jpg,png,gif

# Logging
LOG_CHANNEL=single
LOG_LEVEL=warning
LOG_PATH=/var/log/attendance

# Rate Limiting
RATE_LIMIT_ENABLED=true
RATE_LIMIT_LOGIN=5:900  # 5 attempts per 15 minutes
RATE_LIMIT_API=100:60   # 100 requests per minute

# Backup
BACKUP_ENABLED=true
BACKUP_SCHEDULE=daily
BACKUP_RETENTION_DAYS=30
BACKUP_PATH=/backups
```

### 22.2 Initial Setup Checklist
```
PRE-DEPLOYMENT:
├─ [ ] Create MySQL database
├─ [ ] Run all migration SQL scripts
├─ [ ] Create upload directories with correct permissions
├─ [ ] Configure .env file
├─ [ ] Generate encryption keys
├─ [ ] Set up SMTP email account
├─ [ ] Register reCAPTCHA v3 account
├─ [ ] Install SSL certificate
├─ [ ] Configure Apache virtual host
├─ [ ] Enable mod_rewrite and mod_ssl
├─ [ ] Set appropriate file permissions (644 for files, 755 for dirs)
├─ [ ] Create Super Admin account
├─ [ ] Test email delivery
├─ [ ] Verify CAPTCHA integration
├─ [ ] Run database backups
├─ [ ] Set up automated backups
├─ [ ] Configure error logging
├─ [ ] Enable HTTPS redirect
└─ [ ] Test complete workflow

PRODUCTION CONSIDERATIONS:
├─ Disable app debug mode
├─ Set error logging (not display)
├─ Implement WAF (Web Application Firewall)
├─ Set up monitoring/alerts
├─ Configure automatic backups
├─ Implement rate limiting
├─ Set up CDN for static files
├─ Enable gzip compression
├─ Implement caching strategy
└─ Set up DDoS protection
```

---

## 23. PERFORMANCE OPTIMIZATION

### 23.1 Database Optimization
```
INDEXING STRATEGY:
├─ attendance_logs
│  ├─ INDEX (employee_id, work_date)
│  ├─ INDEX (work_date)
│  └─ INDEX (created_at)
├─ employees
│  ├─ UNIQUE INDEX (email)
│  ├─ UNIQUE INDEX (employee_id)
│  └─ INDEX (department)
├─ leave_requests
│  ├─ INDEX (employee_id, status)
│  ├─ INDEX (start_date, end_date)
│  └─ INDEX (created_at)
└─ employees_shifts
   ├─ INDEX (employee_id, assigned_date)
   └─ INDEX (shift_id)

QUERY OPTIMIZATION:
├─ Use prepared statements
├─ Implement query caching (Redis)
├─ Regular ANALYZE and OPTIMIZE
├─ Monitor slow query log
├─ Use EXPLAIN on complex queries
└─ Batch operations when possible

PARTITIONING:
├─ attendance_logs partitioned by month (work_date)
├─ Archive old partitions
└─ Reduces query time on large tables
```

### 23.2 Caching Strategy
```
CACHE LAYERS:

Redis Cache:
├─ User sessions
├─ Employee data (5-minute expiry)
├─ Shift settings (hourly expiry)
├─ Department info (daily expiry)
├─ Holiday calendar (daily expiry)
└─ Report data (varies by type)

Browser Cache:
├─ Static assets (CSS, JS): 30 days
├─ Images: 30 days
└─ API responses: No cache (always fresh)

HTTP Caching:
├─ Set Cache-Control headers
├─ Use ETags for conditional requests
├─ Implement 304 Not Modified responses
└─ Vary by Accept-Encoding

Cache Invalidation:
├─ On data update
├─ On admin action
├─ On schedule (time-based)
└─ Manual flush on emergency
```

### 23.3 Frontend Optimization
```
├─ Minify CSS/JavaScript
├─ Enable gzip compression
├─ Lazy load images
├─ Async/defer script loading
├─ Remove unused CSS
├─ Optimize images (WebP, compression)
├─ Bundle splitting
├─ CDN delivery for static files
└─ Implement service worker for offline support
```

---

## 24. INTEGRATION POINTS

### 24.1 Third-Party Integrations
```
EMAIL SERVICE:
├─ Primary: SMTP (Gmail, Office365, etc.)
├─ Fallback: SendGrid or Mailgun
├─ Backup: Amazon SES
└─ Template engine: Blade or Twig

PAYMENT INTEGRATION (Optional):
├─ Stripe (for premium features)
├─ Webhook for payment verification
└─ License key validation

SMS INTEGRATION (Optional):
├─ Twilio for OTP delivery
├─ Fallback: AWS SNS
└─ Rate limiting to prevent abuse

CALENDAR INTEGRATION (Optional):
├─ Google Calendar (sync shifts)
├─ Outlook Calendar
└─ iCal export

PAYROLL INTEGRATION:
├─ Monthly attendance export
├─ Format: CSV/XLSX for payroll system
├─ Include: Hours worked, overtime, deductions
└─ Secure transfer (SFTP or secure API)

IDENTITY PROVIDER (Optional):
├─ Active Directory/LDAP
├─ Azure AD
├─ Google Workspace
└─ Single sign-on (SSO)

STORAGE INTEGRATION (Optional):
├─ AWS S3 for file backups
├─ Google Drive for document storage
└─ Dropbox for sync
```

---

## 25. TESTING & QUALITY ASSURANCE

### 25.1 Testing Strategy
```
UNIT TESTS:
├─ Test individual functions/methods
├─ Coverage: 80% minimum
├─ Framework: PHPUnit
├─ Mock external dependencies
└─ Test edge cases

INTEGRATION TESTS:
├─ Test module interactions
├─ Test database operations
├─ Test API endpoints
├─ Test email delivery
└─ Mock third-party services

END-TO-END TESTS:
├─ Full workflow testing (registration to time-in)
├─ Admin approval flows
├─ Leave request process
├─ Report generation
└─ Framework: Selenium or Puppeteer

PERFORMANCE TESTS:
├─ Load testing (concurrent users)
├─ Stress testing (spike handling)
├─ Endurance testing (long duration)
├─ Tool: Apache JMeter or Locust
└─ Target: 1000 concurrent users

SECURITY TESTS:
├─ SQL injection attempts
├─ XSS attack vectors
├─ CSRF validation
├─ Authentication bypass
├─ Authorization flaws
├─ Password strength
├─ API rate limiting
└─ Tool: OWASP ZAP, Burp Suite

USABILITY TESTS:
├─ Mobile responsiveness
├─ Browser compatibility
├─ Accessibility (WCAG 2.1 AA)
├─ Navigation flow
└─ User feedback collection
```

### 25.2 Test Data Management
```
TEST DATABASE:
├─ Separate from production
├─ Contains mock data
├─ Refreshed from backup before tests
├─ Includes edge cases

TEST USERS:
├─ Test Admin account
├─ Test Manager account
├─ Test Employee account(s)
├─ Test locked/inactive accounts
└─ Unique emails for each instance

TEST DATA CLEANUP:
├─ Reset database after major tests
├─ Archive test results
├─ Document test scenarios
└─ Maintain test data versioning
```

---

## 26. MONITORING & LOGGING

### 26.1 Application Logging
```
LOG LEVELS (by severity):

DEBUG (0):
├─ Variable values
├─ Function entry/exit
├─ Query execution details
└─ Used in development only

INFO (1):
├─ User login/logout
├─ Registrations
├─ Approvals
└─ Normal system events

WARNING (2):
├─ Late arrivals
├─ Failed OTP attempts
├─ Unusual activity patterns
└─ Configuration issues

ERROR (3):
├─ Database connection failures
├─ Email delivery failures
├─ Failed validations
└─ API errors

CRITICAL (4):
├─ System outages
├─ Security breaches detected
├─ Data inconsistencies
└─ Requires immediate action

LOG RETENTION:
├─ Daily rotation
├─ Compress old logs
├─ Archive logs >90 days
└─ Delete logs >1 year
```

### 26.2 Error Monitoring
```
MONITORING TOOLS:
├─ Application Performance Monitoring (APM): New Relic, DataDog
├─ Error tracking: Sentry, Rollbar
├─ Uptime monitoring: Pingdom, StatusCake
├─ Log aggregation: ELK Stack, Splunk
└─ Alerts: PagerDuty, Opsgenie

ALERTS CONFIGURED:
├─ High error rate (>5% errors)
├─ Database connection failures
├─ API response time >2 seconds
├─ Storage capacity >80%
├─ System CPU >90%
├─ System memory >85%
├─ Failed backup notifications
└─ Security breach alerts
```

---

## 27. BACKUP & DISASTER RECOVERY

### 27.1 Backup Strategy
```
DAILY BACKUPS:
├─ Full database backup (midnight)
├─ Incremental backups (hourly)
├─ File uploads backup
├─ Configuration backup
└─ Retention: 30 days

WEEKLY BACKUPS:
├─ Full database backup (Sunday midnight)
├─ All files and documents
├─ System configurations
└─ Retention: 13 weeks

MONTHLY BACKUPS:
├─ Full system backup
├─ Archive to cold storage
├─ Retention: 12 months
└─ Off-site storage

BACKUP VERIFICATION:
├─ Test restore monthly
├─ Document restore procedure
├─ Maintain restoration runbook
└─ Calculate RTO/RPO
```

### 27.2 Disaster Recovery Plan
```
RECOVERY TIME OBJECTIVE (RTO): 4 hours
RECOVERY POINT OBJECTIVE (RPO): 1 hour

FAILOVER SCENARIOS:

Database Server Down:
├─ Switch to replica (hot standby)
├─ Auto-promote replica to primary
├─ Notify administrators
└─ Estimated downtime: 5 minutes

Application Server Down:
├─ Auto-scale to backup server (load balancer)
├─ Session data from Redis
├─ No user-visible downtime
└─ Estimated downtime: < 1 minute

Complete Data Loss:
├─ Restore from latest backup
├─ Replay transaction logs
├─ Verify data integrity
├─ Notify affected users
└─ Estimated downtime: 4 hours

DISASTER RECOVERY TESTING:
├─ Monthly backup restoration test
├─ Quarterly failover test
├─ Annual full DR drill
└─ Document lessons learned
```

---

## 28. TROUBLESHOOTING GUIDE

### 28.1 Common Issues & Solutions

```
ISSUE: User Cannot Clock In
├─ Cause 1: Status not 'active'
│  └─ Solution: Admin approves registration
├─ Cause 2: Already clocked in
│  └─ Solution: User must clock out first or admin resets
├─ Cause 3: Outside shift hours
│  └─ Solution: Check shift settings, try within allowed window
├─ Cause 4: Geofencing issue
│  └─ Solution: Check location settings, disable if not needed
└─ Cause 5: Browser/cache issue
   └─ Solution: Clear cache, try different browser

ISSUE: OTP Not Received
├─ Cause 1: Email configuration issue
│  └─ Solution: Check SMTP settings in .env
├─ Cause 2: Email marked as spam
│  └─ Solution: Check spam folder, add to safe senders
├─ Cause 3: Email service down
│  └─ Solution: Check email provider status, use fallback
├─ Cause 4: Invalid email address
│  └─ Solution: Verify email is correct
└─ Cause 5: Resend limit exceeded
   └─ Solution: Wait 15 minutes before new OTP

ISSUE: Login Blocked (CAPTCHA Failed)
├─ Cause 1: Network issue
│  └─ Solution: Check internet connection
├─ Cause 2: reCAPTCHA keys incorrect
│  └─ Solution: Regenerate keys, update .env
├─ Cause 3: Account locked (too many attempts)
│  └─ Solution: Wait 15 minutes or contact admin
└─ Cause 4: Browser compatibility
   └─ Solution: Try incognito/private mode

ISSUE: Reports Not Generating
├─ Cause 1: Database timeout
│  └─ Solution: Increase query timeout, optimize query
├─ Cause 2: Memory limit exceeded
│  └─ Solution: Increase PHP memory_limit
├─ Cause 3: Missing data
│  └─ Solution: Check data integrity
└─ Cause 4: Permission denied
   └─ Solution: Check user role/permissions

ISSUE: Email Notifications Not Sending
├─ Cause 1: SMTP not configured
│  └─ Solution: Set up email in .env
├─ Cause 2: Rate limit exceeded
│  └─ Solution: Check email service quota
├─ Cause 3: Email template error
│  └─ Solution: Check template syntax
└─ Cause 4: Invalid recipient email
   └─ Solution: Verify employee email address

ISSUE: Real-Time Dashboard Not Updating
├─ Cause 1: JavaScript error
│  └─ Solution: Check browser console for errors
├─ Cause 2: AJAX request failing
│  └─ Solution: Check network tab, verify API endpoint
├─ Cause 3: Session expired
│  └─ Solution: Log out and log in again
└─ Cause 4: Cache issue
   └─ Solution: Hard refresh (Ctrl+Shift+R)
```

### 28.2 Administrative Troubleshooting

```
CHECK SYSTEM HEALTH:
├─ Database connections: mysql -u root -p
├─ Apache status: sudo service apache2 status
├─ PHP-FPM status: sudo service php7.4-fpm status
├─ Email service: Send test email via admin panel
├─ CAPTCHA: Test on login page
└─ API endpoints: curl http://localhost/api/ping

RESET USER ACCOUNT:
├─ Clear sessions: DELETE FROM sessions WHERE user_id = X
├─ Unlock account: UPDATE employees SET locked = 0 WHERE id = X
├─ Reset password: Send password reset email
├─ Clear cache: FLUSH_ALL in Redis
└─ Log out all sessions: DELETE FROM sessions WHERE user_id = X

CLEAR CACHES:
├─ Browser cache: User's browser
├─ App cache: flush cache via Redis
├─ Query cache: RESET QUERY CACHE
├─ Session cache: DELETE old sessions
└─ File cache: rm -rf storage/cache/*

DATABASE UTILITIES:
├─ Check corruption: CHECK TABLE attendance_logs;
├─ Optimize tables: OPTIMIZE TABLE attendance_logs;
├─ Repair tables: REPAIR TABLE attendance_logs;
├─ Update statistics: ANALYZE TABLE attendance_logs;
└─ Backup: mysqldump -u root -p attendance_db > backup.sql
```

---

## 29. API DOCUMENTATION

### 29.1 General API Info

```
BASE URL: https://attendance.company.com/api/v1
AUTHENTICATION: Bearer JWT Token (or Session)
RATE LIMIT: 100 requests per minute
RESPONSE FORMAT: JSON

HEADERS REQUIRED:
├─ Content-Type: application/json
├─ Accept: application/json
├─ Authorization: Bearer {token}
└─ X-CSRF-Token: {csrf_token}

ENDPOINTS (Extended):

GET /api/v1/employees - List all employees (ADMIN only)
POST /api/v1/employees - Create employee (ADMIN only)
GET /api/v1/employees/{id} - Get employee details
PUT /api/v1/employees/{id} - Update employee
DELETE /api/v1/employees/{id} - Deactivate employee (ADMIN only)

GET /api/v1/shifts - List all shifts
POST /api/v1/shifts - Create shift (ADMIN only)
PUT /api/v1/shifts/{id} - Update shift
DELETE /api/v1/shifts/{id} - Delete shift (ADMIN only)

GET /api/v1/attendance - Get attendance records
POST /api/v1/attendance/clock-in - Clock in
POST /api/v1/attendance/clock-out - Clock out
GET /api/v1/attendance/{id} - Get specific record

GET /api/v1/leave - List leave requests
POST /api/v1/leave - Request leave
PUT /api/v1/leave/{id}/approve - Admin approve leave
PUT /api/v1/leave/{id}/reject - Admin reject leave

GET /api/v1/registrations - List pending registrations (ADMIN only)
POST /api/v1/registrations/{id}/approve - Approve registration
POST /api/v1/registrations/{id}/reject - Reject registration

GET /api/v1/reports/{type} - Generate report (by type)

GET /api/v1/audit-trail - View audit logs (ADMIN only)
```

---

## 30. ADDITIONAL FEATURES & ENHANCEMENTS

### 30.1 Optional Advanced Features

```
BIOMETRIC INTEGRATION:
├─ Fingerprint clock-in
├─ Face recognition
└─ Integration with biometric hardware

MOBILE APP:
├─ Native iOS app
├─ Native Android app
├─ Cross-platform React Native
└─ Push notifications

GEOFENCING:
├─ GPS-based location verification
├─ Radius check (e.g., within 100m of office)
├─ Automatic clock-in/out on location
└─ Location history tracking

TEAM ANALYTICS:
├─ Performance dashboards
├─ Productivity metrics
├─ Attendance trends
└─ Predictive analytics

SCHEDULE MANAGEMENT:
├─ Shift swaps between employees
├─ Overtime volunteer system
├─ Schedule optimization
└─ Demand-based scheduling

ADVANCED LEAVE SYSTEM:
├─ Carry-over of leave days
├─ pro-rata calculation for new employees
├─ Encashment of unused leave
└─ Different leave policies by department

INTEGRATION SUITE:
├─ HR management system
├─ Payroll system link
├─ Accounting software
├─ CRM integration
└─ Slack/Teams notifications

AI/ML FEATURES:
├─ Attendance predictions
├─ Anomaly detection
├─ Resource optimization
└─ Chatbot support
```

### 30.2 Compliance Requirements

```
DATA PROTECTION:
├─ GDPR compliance (EU)
├─ CCPA compliance (California)
├─ LGPD compliance (Brazil)
├─ PDPA compliance (Thailand)
└─ Local data residency requirements

LABOR LAWS:
├─ Work hour regulations
├─ Overtime limits by jurisdiction
├─ Rest day requirements
├─ Minimum wage tracking
└─ Statutory leave compliance

AUDIT READINESS:
├─ Maintain audit trails
├─ Compliance reports
├─ Data export capabilities
├─ Record retention
└─ Audit scheduling
```

---

**END OF EXPANDED SPECIFICATION**
```

---

Now I've created a comprehensive system specification document. You can:

1. **Review this specification** for any modifications or additional features
2. **Share this with emergent** (or any developer) to have them build the system
3. **Provide the link/preview** when you have it, and I can help adapt the specification or replicate the design

**Key features covered:**
- ✅ Real-time clock display
- ✅ OTP email verification (6-digit, 5-minute expiry)
- ✅ Registration approval workflow
- ✅ CAPTCHA on login (reCAPTCHA v3)
- ✅ Time in/out with shift restrictions (early/late detection)
- ✅ Admin approval panels
- ✅ Real-time dashboard updates
- ✅ Mobile responsive design
- ✅ Complete database schema
- ✅ JavaScript implementation details
- ✅ API endpoints with request/response examples

Want me to refine any section or add more details?