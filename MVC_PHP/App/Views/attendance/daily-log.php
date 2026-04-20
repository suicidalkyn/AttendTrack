<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<?php require_once dirname(ROOT_PATH) . '/realtime_helper.php'; ?>

<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-calendar2-check me-2"></i>Daily Attendance Log
            </h4>
            <p class="text-muted small mb-0">Set shift times and log individual employee attendance</p>
        </div>
    </div>

    <?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Shift Times Section -->
    <?php if (isset($shiftSettings) && $shiftSettings && !empty($shiftSettings['time_in_start']) && !empty($shiftSettings['time_in_deadline']) && !empty($shiftSettings['time_out_start'])): ?>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-primary text-white rounded-top-4">
            <h6 class="mb-0 fw-bold">
                <i class="bi bi-clock me-2"></i>Shift Times for <?= date('F j, Y', strtotime($shiftSettings['date'] ?? date('Y-m-d'))) ?>
            </h6>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded">
                        <p class="text-muted small mb-1">Time In Starts</p>
                        <strong id="displayTimeInStart" class="fs-5">
                            <?= date('g:i A', strtotime($shiftSettings['time_in_start'])) ?>
                        </strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded">
                        <p class="text-muted small mb-1">Time In Deadline (Late after)</p>
                        <strong id="displayTimeInDeadline" class="fs-5">
                            <?= date('g:i A', strtotime($shiftSettings['time_in_deadline'])) ?>
                        </strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded">
                        <p class="text-muted small mb-1">Time Out Starts</p>
                        <strong id="displayTimeOutStart" class="fs-5">
                            <?= date('g:i A', strtotime($shiftSettings['time_out_start'])) ?>
                        </strong>
                    </div>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#updateShiftModal" onclick="clearFormForSet()">
                    <i class="bi bi-plus-circle me-1"></i>Set Shift Times
                </button>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#updateShiftModal" id="updateBtn" onclick="populateFormForUpdate()">
                    <i class="bi bi-pencil-square me-1"></i>Update Shift Times
                </button>
                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteShiftModal" id="removeBtn">
                    <i class="bi bi-trash me-1"></i>Remove
                </button>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-warning border-0 rounded-4 mb-4">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>No shift times set yet.</strong> Please set shift times to log employee attendance.
        <button class="btn btn-sm btn-warning ms-2" data-bs-toggle="modal" data-bs-target="#updateShiftModal" onclick="clearFormForSet()">
            <i class="bi bi-plus-circle me-1"></i>Set Now
        </button>
    </div>
    <?php endif; ?>

    <!-- Shift Times Modal -->
    <div class="modal fade" id="updateShiftModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content rounded-4">
                <div class="modal-header bg-primary text-white rounded-top-4 border-0">
                    <h6 class="modal-title fw-bold" id="shiftModalTitle">Set Shift Times</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="<?= BASE_URL ?>/employee-attendance/set-shift-times">
                    <div class="modal-body p-4">
                        <input type="hidden" name="date" value="<?= date('Y-m-d') ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Date</label>
                            <input type="date" id="shiftDate" class="form-control" value="<?= date('Y-m-d') ?>" readonly>
                            <small class="text-muted">Today's date</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Time In Starts <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="time" name="time_in_start" id="timeInStart" class="form-control" required>
                            </div>
                            <small class="text-muted">Employees can start timing in from this time</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Time In Deadline <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="time" name="time_in_deadline" id="timeInDeadline" class="form-control" required>
                            </div>
                            <small class="text-muted">After this time, employees are marked as LATE</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Time Out Starts <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="time" name="time_out_start" id="timeOutStart" class="form-control" required>
                            </div>
                            <small class="text-muted">Employees can start timing out from this time</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Recurring</label>
                            <select name="recurring" class="form-control" onchange="toggleRecurringPanel()">
                                <option value="none" selected>No, this day only</option>
                                <option value="calendar">Yes, select multiple dates</option>
                            </select>
                        </div>

                        <div id="recurringPanel" style="display: none;">
                            <label class="form-label fw-semibold">Select Dates <span class="text-danger">*</span></label>
                            <input type="text" id="recurringDates" class="form-control" placeholder="Click to select multiple dates" readonly>
                            <small class="text-muted">You can select dates for today and beyond</small>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Shift Times</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Include Flatpickr CSS and JS for multi-date calendar -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <!-- Delete Shift Times Confirmation Modal -->
    <div class="modal fade" id="deleteShiftModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content rounded-4">
                <div class="modal-header bg-danger text-white rounded-top-4 border-0">
                    <h6 class="modal-title fw-bold">Remove Shift Times</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-0">Are you sure you want to remove the shift times for <strong><?= date('F j, Y', strtotime($date)) ?></strong>?</p>
                    <p class="text-muted small mt-2">This action cannot be undone.</p>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" action="<?= BASE_URL ?>/employee-attendance/delete-shift-times" style="display: inline;">
                        <input type="hidden" name="date" value="<?= $date ?>">
                        <button type="submit" class="btn btn-danger">Yes, Remove Shift Times</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Employees Log Section -->
    <?php if (empty($shiftSettings)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        Please set shift times first before logging employee attendance.
    </div>
    <?php else: ?>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-light">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-people me-2"></i>Employee Attendance Log
                </h6>
                <div>
                    <input type="date" class="form-control form-control-sm" id="dateFilter" value="<?= $date ?>" 
                           onchange="changeDate(this.value)" style="width: 150px; display: inline-block;">
                    <select class="form-control form-control-sm" id="deptFilter" onchange="changeDept(this.value)" 
                            style="width: 150px; display: inline-block; margin-left: 10px;">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['id'] ?>" <?= $deptId == $dept['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dept['department_name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">Employee</th>
                        <th>Department</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($employees)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No employees found</td></tr>
                    <?php else: ?>
                        <?php foreach ($employees as $emp): 
                            $attendance = $existingAttendance[$emp['id']] ?? null;
                            $status = $attendance['status'] ?? '';
                            $timeIn = $attendance['time_in'] ?? '';
                            $timeOut = $attendance['time_out'] ?? '';
                        ?>
                        <tr>
                            <td class="px-4">
                                <strong><?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($emp['employee_code']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($emp['department_name'] ?? 'N/A') ?></td>
                            <td><?= $timeIn ? date('H:i', strtotime($timeIn)) : '—' ?></td>
                            <td><?= $timeOut ? date('H:i', strtotime($timeOut)) : '—' ?></td>
                            <td>
                                <?php 
                                $statusClass = match($status) {
                                    'present' => 'bg-success',
                                    'late' => 'bg-warning',
                                    'absent' => 'bg-danger',
                                    'leave' => 'bg-info',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge <?= $statusClass ?>"><?= ucfirst($status) ?: 'Not Logged' ?></span>
                            </td>
                            <td><small><?= htmlspecialchars(substr($attendance['remarks'] ?? '', 0, 30)) ?></small></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" 
                                        data-bs-target="#attendanceModal" onclick="loadEmployee(<?= $emp['id'] ?>, '<?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?>', '<?= $timeIn ?>', '<?= $timeOut ?>', '<?= $status ?>')">
                                    <i class="bi bi-pencil me-1"></i>Log
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- Attendance Modal -->
    <div class="modal fade" id="attendanceModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content rounded-4">
                <div class="modal-header bg-primary text-white rounded-top-4 border-0">
                    <h6 class="modal-title fw-bold" id="employeeName"></h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="<?= BASE_URL ?>/employee-attendance/save">
                    <div class="modal-body p-4">
                        <input type="hidden" name="employee_id" id="employeeId">
                        <input type="hidden" name="date" value="<?= $date ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Time In</label>
                            <input type="time" name="time_in" id="timeIn" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Time Out</label>
                            <input type="time" name="time_out" id="timeOut" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="present">Present</option>
                                <option value="late">Late</option>
                                <option value="absent">Absent</option>
                                <option value="half-day">Half Day</option>
                                <option value="leave">Leave</option>
                            </select>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Remarks</label>
                            <textarea name="remarks" class="form-control" rows="2" placeholder="Any notes..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Attendance</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
// Store shift settings from PHP
const shiftSettings = <?= $shiftSettings ? json_encode($shiftSettings) : 'null' ?>;
const currentDate = '<?= $date ?>';
let selectedDatesForCalendar = [];

// Initialize Flatpickr calendar for multi-date selection
flatpickr('#recurringDates', {
    mode: 'multiple',
    dateFormat: 'Y-m-d',
    minDate: 'today',
    maxDate: new Date().fp_incr(90), // Allow selection up to 90 days in future
    onChange: function(selectedDates) {
        selectedDatesForCalendar = selectedDates.map(d => d.toISOString().split('T')[0]);
    }
});

// Toggle visibility of recurring panel based on recurring selection
function toggleRecurringPanel() {
    const recurring = document.querySelector('select[name="recurring"]').value;
    document.getElementById('recurringPanel').style.display = recurring === 'calendar' ? 'block' : 'none';
}
// Set current time to a time input field
function setCurrentTime(fieldId) {
    // Fetch real server time instead of browser time
    fetch('<?= BASE_URL ?>/employee-attendance/server-time')
        .then(response => response.json())
        .then(data => {
            // Set the time input field with server time (HH:MM format)
            document.getElementById(fieldId).value = data.time.substring(0, 5); // HH:MM
        })
        .catch(error => {
            console.error('Error fetching server time:', error);
            // Fallback to browser time if fetch fails
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            document.getElementById(fieldId).value = `${hours}:${minutes}`;
        });
}
// Clear form fields for setting new shift times
function clearFormForSet() {
    document.getElementById('shiftModalTitle').textContent = 'Set Shift Times';
    
    document.getElementById('timeInStart').value = '';
    document.getElementById('timeInDeadline').value = '';
    document.getElementById('timeOutStart').value = '';
    document.querySelector('select[name="recurring"]').value = 'none';
    
    // Clear calendar dates
    document.getElementById('recurringDates').value = '';
    selectedDatesForCalendar = [];
    
    toggleRecurringPanel();
}
// Populate form fields with existing shift settings for update
function populateFormForUpdate() {
    // If no shift settings, do nothing
    if (!shiftSettings) return;
    
    document.getElementById('shiftModalTitle').textContent = 'Update Shift Times';
    document.getElementById('timeInStart').value = shiftSettings.time_in_start;
    document.getElementById('timeInDeadline').value = shiftSettings.time_in_deadline;
    document.getElementById('timeOutStart').value = shiftSettings.time_out_start;
    document.querySelector('select[name="recurring"]').value = shiftSettings.recurring || 'none';
    
    // Clear calendar dates (for now, will be repopulated if needed)
    document.getElementById('recurringDates').value = '';
    selectedDatesForCalendar = [];
    
    toggleRecurringPanel();
}
// Add hidden field for calendar dates before form submission
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action*="set-shift-times"]');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (document.querySelector('select[name="recurring"]').value === 'calendar' && selectedDatesForCalendar.length > 0) {
                selectedDatesForCalendar.forEach(date => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'calendar_dates[]';
                    input.value = date;
                    this.appendChild(input);
                });
            }
        });
    }
});

// Load employee attendance data into the modal form for logging
function loadEmployee(empId, empName, timeIn, timeOut, status) {
    document.getElementById('employeeId').value = empId;
    document.getElementById('employeeName').textContent = empName;
    document.getElementById('timeIn').value = timeIn;
    document.getElementById('timeOut').value = timeOut;
    document.getElementById('status').value = status || 'present';
}
// Handle date and department filter changes
function changeDate(newDate) {
    const deptId = document.getElementById('deptFilter').value;
    window.location.href = '<?= BASE_URL ?>/employee-attendance?date=' + newDate + (deptId ? '&dept_id=' + deptId : '');
}
// Handle department filter change while keeping the selected date
function changeDept(deptId) {
    const date = document.getElementById('dateFilter').value;
    window.location.href = '<?= BASE_URL ?>/employee-attendance?date=' + date + (deptId ? '&dept_id=' + deptId : '');
}
</script>

<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
