<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="d-flex align-items-center mb-4">
                <a href="<?= BASE_URL ?>/employees" class="btn btn-outline-secondary btn-sm me-3">&larr; Back</a>
                <h4 class="fw-bold mb-0">Edit Employee</h4>
            </div>

            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form action="<?= BASE_URL ?>/employees/update/<?= $employee['id'] ?>" method="POST">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Employee Code <span class="text-danger">*</span></label>
                                <input type="text" name="employee_code" class="form-control"
                                       value="<?= htmlspecialchars($employee['employee_code']) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" class="form-control"
                                       value="<?= htmlspecialchars($employee['first_name']) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" class="form-control"
                                       value="<?= htmlspecialchars($employee['last_name']) ?>" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control"
                                       value="<?= htmlspecialchars($employee['email'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone</label>
                                <input type="text" name="phone" class="form-control"
                                       value="<?= htmlspecialchars($employee['phone'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Department</label>
                                <select name="department_id" class="form-select">
                                    <option value="">-- No Department --</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?= $dept['id'] ?>"
                                            <?= $employee['department_id'] == $dept['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($dept['department_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Position</label>
                                <input type="text" name="position" class="form-control"
                                       value="<?= htmlspecialchars($employee['position'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="active"   <?= $employee['status'] === 'active'   ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $employee['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Update Employee</button>
                            <a href="<?= BASE_URL ?>/employees" class="btn btn-light px-4">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- User Account Section -->
            <?php if ($user): ?>
            <div class="card border-0 shadow-sm rounded-4 mt-4">
                <div class="card-header bg-light rounded-4 border-0 p-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-shield-lock me-2"></i>User Account
                    </h6>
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
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Account Created</p>
                            <p class="fw-semibold"><?= date('M d, Y', strtotime($user['created_at'])) ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Status</p>
                            <span class="badge bg-success text-white">Active</span>
                        </div>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                        <i class="bi bi-key me-1"></i>Change Password
                    </button>
                </div>
            </div>
            <?php else: ?>
            <div class="card border-0 shadow-sm rounded-4 mt-4 border-warning">
                <div class="card-body p-4 text-center text-muted">
                    <i class="bi bi-info-circle fs-4 mb-2 d-block"></i>
                    <p class="mb-0">No user account linked to this employee. Email is required to create an account.</p>
                </div>
            </div>
            <?php endif; ?>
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
                    <input type="hidden" id="userId" value="<?= $user['id'] ?>">
                    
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
    
    const userId = document.getElementById('userId').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const messageDiv = document.getElementById('passwordMessage');
    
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
        formData.append('new_password', newPassword);
        formData.append('confirm_password', confirmPassword);
        
        const response = await fetch('<?= BASE_URL ?>/employees/update-password/' + userId, {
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
