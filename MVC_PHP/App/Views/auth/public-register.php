<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | AttendTrack</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/lib/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <style>
        .card-body {
            padding: 2rem;
        }
        .form-control-lg {
            padding: 0.5rem 0.75rem;
            font-size: 0.95rem;
        }
        .btn-lg {
            padding: 0.5rem 1rem;
            font-size: 0.95rem;
        }
        .login-icon {
            width: 50px !important;
            height: 50px !important;
            font-size: 24px !important;
        }
        h3 {
            font-size: 1.5rem;
        }
        .text-muted.small {
            font-size: 0.8rem;
        }
        .form-label {
            margin-bottom: 0.4rem;
            font-size: 0.9rem;
        }
        .progress {
            height: 4px !important;
        }
        .mb-3 {
            margin-bottom: 0.8rem !important;
        }
        .mb-2 {
            margin-bottom: 0.5rem !important;
        }
        .alert {
            margin-bottom: 0.8rem !important;
        }
        @media (max-width: 576px) {
            .card-body {
                padding: 1.5rem;
            }
            .form-control-lg {
                padding: 0.4rem 0.6rem;
                font-size: 0.9rem;
            }
            h5 {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body class="login-page bg-light d-flex align-items-center min-vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="login-icon bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2">
                        &#128197;
                    </div>
                    <h3 class="fw-bold mb-1">Create Account</h3>
                    <p class="text-muted small mb-0">Join AttendTrack</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (($_GET['status'] ?? '') === 'submitted'): ?>
                    <div class="alert alert-success mb-3">
                        <div class="mb-2">
                            <strong>✓ Registration Submitted!</strong>
                        </div>
                        <p class="mb-1 small"><strong>🕐 Wait for Approval</strong></p>
                        <p class="mb-2 small">Your registration has been submitted for administrator approval. This typically takes <strong>1-3 business days</strong>.</p>
                        <hr class="my-2">
                        <p class="mb-2 small"><strong>What's next?</strong></p>
                        <ul class="mb-2 ps-3 small">
                            <li>We'll review your information</li>
                            <li>Your account will be activated once approved</li>
                            <li>You'll receive confirmation once approved</li>
                        </ul>
                        <p class="mb-0 small"><a href="<?= BASE_URL ?>/login" class="fw-semibold">Click here to check your status</a> or try signing in if approved.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-lg flex-grow-1">
                            <i class="bi bi-box-arrow-in-left me-1"></i>Back to Login
                        </a>
                        <a href="<?= BASE_URL ?>" class="btn btn-outline-secondary btn-lg flex-grow-1">
                            <i class="bi bi-house me-1"></i>Go Home
                        </a>
                    </div>
                <?php else: ?>
                
                <!-- Progress Indicator -->
                <div class="progress mb-2" style="height: 4px;">
                    <div id="progressBar" class="progress-bar bg-primary" style="width: 50%;"></div>
                </div>
                <p class="text-center text-muted small mb-3"><span id="stepIndicator">Step 1 of 2</span></p>

                <form id="registrationForm" action="<?= BASE_URL ?>/register" method="POST">
                    <!-- STEP 1: User Account Information -->
                    <div id="step1" class="form-step">
                        <h5 class="fw-bold mb-3">Account Information</h5>
                        
                        <div id="step1Error" class="alert alert-danger alert-dismissible fade show d-none mb-3" role="alert">
                            <span id="step1ErrorMessage"></span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control form-control-lg" 
                                   placeholder="you@email.com"
                                   value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control form-control-lg" 
                                   placeholder="Minimum 6 characters" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                            <input type="password" name="confirm_password" id="confirmPassword1" class="form-control form-control-lg" 
                                   placeholder="Re-enter your password" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="button" id="backBtn1" class="btn btn-secondary btn-lg flex-grow-1">
                                Go to Login
                            </button>
                            <button type="button" id="nextBtn" class="btn btn-primary btn-lg flex-grow-1">
                                Next
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2: Employee Information -->
                    <div id="step2" class="form-step d-none">
                        <h5 class="fw-bold mb-3">Employee Information</h5>

                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" class="form-control form-control-lg"
                                       placeholder="John"
                                       value="<?= htmlspecialchars($old['first_name'] ?? '') ?>" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" class="form-control form-control-lg"
                                       placeholder="Doe"
                                       value="<?= htmlspecialchars($old['last_name'] ?? '') ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                            <select name="department_id" class="form-control form-control-lg" required>
                                <option value="">-- Select Department --</option>
                                <?php foreach ($departments ?? [] as $dept): ?>
                                <option value="<?= $dept['id'] ?>" <?= ($old['department_id'] ?? '') == $dept['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($dept['department_name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Position <span class="text-danger">*</span></label>
                            <input type="text" name="position" class="form-control form-control-lg"
                                   placeholder="e.g., Manager, Developer"
                                   value="<?= htmlspecialchars($old['position'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="tel" name="phone" class="form-control form-control-lg"
                                   placeholder="e.g., +1 (555) 123-4567"
                                   value="<?= htmlspecialchars($old['phone'] ?? '') ?>">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="button" id="backBtn" class="btn btn-secondary btn-lg flex-grow-1">
                                Back
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                                Submit
                            </button>
                        </div>
                    </div>
                </form>

                <hr class="my-2">
                <p class="text-center text-muted small mb-0">
                    Already have an account? <a href="<?= BASE_URL ?>/login" class="text-primary fw-semibold text-decoration-none">Sign in here</a>
                </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>/lib/bootstrap/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registrationForm');
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const nextBtn = document.getElementById('nextBtn');
    const backBtn = document.getElementById('backBtn');
    const backBtn1 = document.getElementById('backBtn1');
    const progressBar = document.getElementById('progressBar');
    const stepIndicator = document.getElementById('stepIndicator');
    const step1Error = document.getElementById('step1Error');
    const step1ErrorMessage = document.getElementById('step1ErrorMessage');

    // Helper function to show error message
    function showError(message) {
        step1ErrorMessage.textContent = message;
        step1Error.classList.remove('d-none');
    }

    // Helper function to hide error message
    function hideError() {
        step1Error.classList.add('d-none');
        step1ErrorMessage.textContent = '';
    }

    // Next button - validate step 1 and move to step 2
    nextBtn.addEventListener('click', function(e) {
        e.preventDefault();
        hideError();
        
        const email = document.querySelector('input[name="email"]');
        const password = document.querySelector('input[name="password"]');
        const confirmPassword = document.querySelector('input[name="confirm_password"]');

        if (!email.value.trim()) {
            showError('Please enter your email address');
            email.focus();
            return;
        }
        
        if (!email.value.includes('@')) {
            showError('Please enter a valid email address');
            email.focus();
            return;
        }

        if (!password.value) {
            showError('Please enter a password');
            password.focus();
            return;
        }

        if (password.value.length < 6) {
            showError('Password must be at least 6 characters');
            password.focus();
            return;
        }

        if (confirmPassword.value === '') {
            showError('Please confirm your password');
            confirmPassword.focus();
            return;
        }

        if (password.value !== confirmPassword.value) {
            showError('Passwords do not match');
            confirmPassword.focus();
            return;
        }

        step1.classList.add('d-none');
        step2.classList.remove('d-none');
        progressBar.style.width = '100%';
        stepIndicator.textContent = 'Step 2 of 2';
        window.scrollTo(0, 0);
    });

    // Back button in Step 1 - go to login
    backBtn1.addEventListener('click', function(e) {
        e.preventDefault();
        window.location.href = '<?= BASE_URL ?>/login';
    });

    // Back button in Step 2 - move back to step 1
    backBtn.addEventListener('click', function(e) {
        e.preventDefault();
        hideError();
        step2.classList.add('d-none');
        step1.classList.remove('d-none');
        progressBar.style.width = '50%';
        stepIndicator.textContent = 'Step 1 of 2';
        window.scrollTo(0, 0);
    });
});
</script>
</body>
</html>
