<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-person-circle me-2"></i>My Profile
            </h4>
            <p class="text-muted small mb-0">
                <?php if ($employee): ?>
                    View your personal information and attendance summary
                <?php else: ?>
                    Manage your account information
                <?php endif; ?>
            </p>
        </div>
        <a href="<?= BASE_URL ?>/profile/edit" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i>Edit Profile
        </a>
    </div>

    <!-- Profile Header Card -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-8">
            <!-- Employee Details & Account Security Stack -->
            <div class="d-flex flex-column gap-3 h-100">
                <!-- Employee Records Card (Show only if employee exists) -->
                <?php if ($employee): ?>
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center mb-3 mb-md-0">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                    <i class="bi bi-person-fill fs-2"></i>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <h5 class="fw-bold mb-1">
                                    <?= htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']) ?>
                                </h5>
                                <p class="text-muted small mb-2">
                                    <strong>Employee ID:</strong> <?= htmlspecialchars($employee['employee_code']) ?>
                                </p>
                                <p class="text-muted small mb-2">
                                    <strong>Email:</strong> <?= htmlspecialchars($employee['email']) ?>
                                </p>
                                <p class="text-muted small mb-2">
                                    <strong>Phone:</strong> <?= htmlspecialchars($employee['phone'] ?? 'N/A') ?>
                                </p>
                                <p class="text-muted small mb-2">
                                    <strong>Position:</strong> <?= htmlspecialchars($employee['position'] ?? 'N/A') ?>
                                </p>
                                <p class="text-muted small mb-0">
                                    <strong>Department:</strong> 
                                    <span class="badge bg-info text-dark">
                                        <?= htmlspecialchars($employee['department_name'] ?? 'No Department') ?>
                                    </span>
                                    &nbsp;
                                    <strong>Status:</strong> 
                                    <span class="badge <?= $employee['status'] === 'active' ? 'bg-success' : 'bg-danger' ?>">
                                        <?= ucfirst(htmlspecialchars($employee['status'])) ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Account Security Card -->
                <?php if ($user): ?>
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-light rounded-4 border-0 p-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-shield-lock me-2"></i>User Account
                        </h6>
                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                            <i class="bi bi-key me-1"></i>Change Password
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="text-muted small mb-1">Email</p>
                                <p class="fw-semibold"><?= htmlspecialchars($user['email']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="text-muted small mb-1">Role</p>
                                <p class="fw-semibold">
                                    <span class="badge <?= $user['role_id'] == 1 ? 'bg-danger' : ($user['role_id'] == 2 ? 'bg-warning text-dark' : 'bg-secondary') ?>">
                                        <?= htmlspecialchars($user['role_name']) ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="text-muted small mb-1">Account Created</p>
                                <p class="fw-semibold"><?= date('M d, Y', strtotime($user['created_at'])) ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="text-muted small mb-1">Status</p>
                                <span class="badge bg-success text-white">Active</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3 text-muted text-uppercase small">This Month</h6>
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">Total Days Recorded</span>
                            <span class="badge bg-primary"><?= $stats['total'] ?></span>
                        </div>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">Present</span>
                            <span class="badge bg-success"><?= $stats['present'] ?></span>
                        </div>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">Absent</span>
                            <span class="badge bg-danger"><?= $stats['absent'] ?></span>
                        </div>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">Late</span>
                            <span class="badge bg-warning text-dark"><?= $stats['late'] ?></span>
                        </div>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">Half-day</span>
                            <span class="badge bg-info text-dark"><?= $stats['half_day'] ?></span>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small text-muted">On Leave</span>
                            <span class="badge bg-secondary"><?= $stats['leave'] ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Attendance -->
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-light rounded-4 border-0 p-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Recent Attendance (<?= date('M', strtotime($from)) ?> <?= date('Y') ?>)</h6>
                    <a href="<?= BASE_URL ?>/profile/attendance" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Status</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($attendanceRecords)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox"></i> No attendance records found for this month
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach (array_slice($attendanceRecords, 0, 10) as $record): ?>
                                <tr>
                                    <td class="fw-semibold"><?= date('M d, Y', strtotime($record['date'])) ?></td>
                                    <td>
                                        <?php if ($record['time_in']): ?>
                                            <span class="badge bg-success"><?= substr($record['time_in'], 0, 5) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($record['time_out']): ?>
                                            <span class="badge bg-info"><?= substr($record['time_out'], 0, 5) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $statusClass = match($record['status']) {
                                            'present' => 'success',
                                            'absent' => 'danger',
                                            'late' => 'warning',
                                            'half-day' => 'info',
                                            'leave' => 'secondary',
                                            default => 'light'
                                        };
                                        $statusText = match($record['status']) {
                                            'half-day' => 'Half-day',
                                            default => ucfirst($record['status'])
                                        };
                                        ?>
                                        <span class="badge bg-<?= $statusClass ?>">
                                            <?= htmlspecialchars($statusText) ?>
                                        </span>
                                    </td>
                                    <td class="text-muted small">
                                        <?= htmlspecialchars($record['remarks'] ?? '-') ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Change Password Modal -->
<?php if ($user): ?>
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header border-0 bg-light rounded-top">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-key me-2"></i>Change Password
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="passwordForm">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Current Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="oldPassword" placeholder="Enter your current password" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">New Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="newPassword" placeholder="Enter new password" required>
                        <small class="text-muted d-block mt-1">Minimum 6 characters</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm new password" required>
                    </div>

                    <div id="passwordMessage" class="alert d-none" role="alert"></div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2 me-1"></i>Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('passwordForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const oldPassword = document.getElementById('oldPassword').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const messageDiv = document.getElementById('passwordMessage');
    
    if (oldPassword === newPassword) {
        messageDiv.className = 'alert alert-danger d-block';
        messageDiv.textContent = 'New password must be different from current password';
        return;
    }
    
    if (newPassword !== confirmPassword) {
        messageDiv.className = 'alert alert-danger d-block';
        messageDiv.textContent = 'Passwords do not match';
        return;
    }
    
    if (newPassword.length < 6) {
        messageDiv.className = 'alert alert-danger d-block';
        messageDiv.textContent = 'Password must be at least 6 characters';
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('old_password', oldPassword);
        formData.append('new_password', newPassword);
        formData.append('confirm_password', confirmPassword);
        
        const response = await fetch('<?= BASE_URL ?>/profile/change-password', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            messageDiv.className = 'alert alert-success d-block';
            messageDiv.textContent = result.success;
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('changePasswordModal')).hide();
                document.getElementById('passwordForm').reset();
            }, 1500);
        } else {
            messageDiv.className = 'alert alert-danger d-block';
            messageDiv.textContent = result.error;
        }
    } catch (error) {
        messageDiv.className = 'alert alert-danger d-block';
        messageDiv.textContent = 'An error occurred. Please try again.';
    }
});
</script>
<?php endif; ?>

<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
