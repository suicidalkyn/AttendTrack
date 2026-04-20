<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-pencil-square me-2"></i>Edit Profile
            </h4>
            <p class="text-muted small mb-0">Update your account information</p>
        </div>
        <a href="<?= BASE_URL ?>/profile" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <!-- Edit Form -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Errors:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>/profile/update">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Full Name</label>
                            <input type="text" class="form-control form-control-lg" id="name" name="name" 
                                   value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                            <small class="text-muted">Your display name in the system</small>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <input type="email" class="form-control form-control-lg" id="email" name="email" 
                                   value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                            <small class="text-muted">Used for login and notifications</small>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">Phone Number</label>
                            <input type="tel" class="form-control form-control-lg" id="phone" name="phone" 
                                   value="<?= htmlspecialchars($employee['phone'] ?? '') ?>" placeholder="09XX-XXXX-XXXX">
                            <small class="text-muted">Your contact number</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="department_id" class="form-label fw-semibold">Department</label>
                                    <select class="form-select form-select-lg" id="department_id" name="department_id">
                                        <option value="">-- Select Department --</option>
                                        <?php foreach ($departments as $dept): ?>
                                        <option value="<?= $dept['id'] ?>" 
                                                <?= isset($employee['department_id']) && $employee['department_id'] == $dept['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($dept['department_name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="position" class="form-label fw-semibold">Position</label>
                                    <input type="text" class="form-control form-control-lg" id="position" name="position" 
                                           value="<?= htmlspecialchars($employee['position'] ?? '') ?>" placeholder="Job title">
                                    <small class="text-muted">Your job position</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <p class="text-muted small mb-1">Role</p>
                                <p class="fw-semibold">
                                    <span class="badge <?= $user['role_id'] == 1 ? 'bg-danger' : ($user['role_id'] == 2 ? 'bg-warning text-dark' : 'bg-secondary') ?>">
                                        <?= htmlspecialchars($user['role_name']) ?>
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="text-muted small mb-1">Account Created</p>
                                <p class="fw-semibold"><?= date('M d, Y', strtotime($user['created_at'])) ?></p>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Save Changes
                            </button>
                            <a href="<?= BASE_URL ?>/profile" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Password Card -->
            <div class="card border-0 shadow-sm rounded-4 mt-4">
                <div class="card-header bg-light rounded-4 border-0 p-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-shield-lock me-2"></i>Change Password
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form id="changePasswordForm">
                        <div class="mb-3">
                            <label for="oldPassword" class="form-label fw-semibold">Current Password</label>
                            <input type="password" class="form-control form-control-lg" id="oldPassword" 
                                   name="old_password" required>
                        </div>

                        <div class="mb-3">
                            <label for="newPassword" class="form-label fw-semibold">New Password</label>
                            <input type="password" class="form-control form-control-lg" id="newPassword" 
                                   name="new_password" required>
                            <small class="text-muted">At least 6 characters</small>
                        </div>

                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label fw-semibold">Confirm New Password</label>
                            <input type="password" class="form-control form-control-lg" id="confirmPassword" 
                                   name="confirm_password" required>
                        </div>

                        <div id="passwordMessage"></div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-key me-1"></i>Change Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-info-circle me-2"></i>Security Tips
                    </h6>
                    <ul class="list-unstyled small text-muted">
                        <li class="mb-2">
                            <i class="bi bi-check2-circle text-success me-2"></i>
                            Use a strong, unique password
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check2-circle text-success me-2"></i>
                            Don't share your password with anyone
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check2-circle text-success me-2"></i>
                            Update your email if it changes
                        </li>
                        <li>
                            <i class="bi bi-check2-circle text-success me-2"></i>
                            Log out from other sessions after changing password
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const messageDiv = document.getElementById('passwordMessage');
    
    fetch('<?= BASE_URL ?>/profile/change-password', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            messageDiv.innerHTML = '<div class="alert alert-success alert-dismissible fade show">' + data.success + 
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            document.getElementById('changePasswordForm').reset();
            setTimeout(() => location.reload(), 2000);
        } else {
            messageDiv.innerHTML = '<div class="alert alert-danger alert-dismissible fade show">' + data.error + 
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
    })
    .catch(error => {
        messageDiv.innerHTML = '<div class="alert alert-danger">An error occurred. Please try again.</div>';
    });
});
</script>

<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
