<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | AttendTrack</title>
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
        #recaptcha-container {
            transform: scale(0.9);
            transform-origin: 0 0;
            margin-bottom: -5px;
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
        .my-4 {
            margin-top: 0.8rem !important;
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
        }
    </style>
</head>
<body class="login-page bg-light d-flex align-items-center min-vh-100">
<!-- Login Form Container -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body">
                    <div class="text-center mb-2">
                        <div class="login-icon bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2">
                            &#128197;
                        </div>
                        <h3 class="fw-bold mb-1">AttendTrack</h3>
                        <p class="text-muted small mb-0">Attendance Monitoring System</p>
                    </div>
                    <!-- Display error message if any -->
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                            <?= htmlspecialchars($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    <!-- Display success message if redirected from registration -->
                    <?php if (!empty($_GET['registered'])): ?>
                        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                            <strong>Success!</strong> Your account has been created. Please log in.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    <!-- Login Form -->
                    <form action="<?= BASE_URL ?>/login" method="POST" id="loginForm">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" class="form-control form-control-lg"
                                   placeholder="you@email.com" 
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg"
                                   placeholder="&bull;&bull;&bull;&bull;&bull;&bull;" required>
                        </div>
                        <div class="mb-3">
                            <div id="recaptcha-container" style="display: flex; justify-content: center;"></div>
                            <input type="hidden" id="recaptcha-token" name="g-recaptcha-response" value="">
                        </div>
                        <script src="https://www.google.com/recaptcha/api.js?onload=onRecaptchaReady&render=explicit" async defer></script>
                        <script>
                            function onRecaptchaReady() {
                                console.log('reCAPTCHA API ready, rendering widget...');
                                grecaptcha.render('recaptcha-container', {
                                    'sitekey': '6LfuCZgsAAAAAKkEDxK-nYkaEJAyEHow1W1ehSZt',
                                    'theme': 'light',
                                    'type': 'image',
                                    'size': 'normal',
                                    'callback': onRecaptchaSuccess,
                                    'expired-callback': onRecaptchaExpired
                                });
                            }
                            // Callback function when reCAPTCHA is successfully completed
                            function onRecaptchaSuccess(token) {
                                console.log('✓ reCAPTCHA verified successfully');
                                document.getElementById('recaptcha-token').value = token;
                            }
                            // Callback function when reCAPTCHA token expires
                            function onRecaptchaExpired() {
                                console.log('⚠ reCAPTCHA token expired');
                                document.getElementById('recaptcha-token').value = '';
                            }
                        </script>
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold">
                            Sign In
                        </button>
                    </form>

                    <hr class="my-4">
                    <p class="text-center text-muted small mb-0">
                        Don't have an account? <a href="<?= BASE_URL ?>/register" class="text-primary fw-semibold text-decoration-none">Sign up here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PENDING APPROVAL MODAL -->
<?php if (($pending_status ?? null) === 'pending'): ?>
<div class="modal fade" id="pendingModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0">
            <div class="modal-header bg-info text-white border-0">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-clock-history"></i> Registration Pending
                </h5>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="bi bi-hourglass-split" style="font-size: 3rem; color: #0dcaf0;"></i>
                </div>
                <h5 class="fw-bold mb-2">Your registration is pending approval</h5>
                <p class="text-muted mb-2">
                    Your account is currently awaiting administrator approval.
                </p>
                <p class="mb-3 small">
                    <strong>Expected processing time: 1-3 business days</strong>
                </p>
                <p class="text-muted small mb-0">
                    You'll be able to log in once your account has been approved.
                </p>
            </div>
            <div class="modal-footer border-0 d-flex justify-content-center gap-2">
                <a href="<?= BASE_URL ?>/register" class="btn btn-outline-primary">
                    Back to Registration
                </a>
                <a href="<?= BASE_URL ?>" class="btn btn-secondary">
                    Go Home
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- REJECTED MODAL -->
<?php if (($pending_status ?? null) === 'rejected'): ?>
<div class="modal fade" id="rejectedModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-x-circle"></i> Registration Rejected
                </h5>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="bi bi-exclamation-circle" style="font-size: 3rem; color: #dc3545;"></i>
                </div>
                <h5 class="fw-bold mb-2">Your registration was rejected</h5>
                <p class="text-muted mb-3">
                    <?= isset($pending_message) ? htmlspecialchars($pending_message) : 'Your registration has been rejected by the administrator.' ?>
                </p>
                <p class="small text-muted mb-0">
                    You can submit a new registration if you believe this was an error.
                </p>
            </div>
            <div class="modal-footer border-0 d-flex justify-content-center gap-2">
                <a href="<?= BASE_URL ?>/register" class="btn btn-primary">
                    Submit New Application
                </a>
                <a href="<?= BASE_URL ?>" class="btn btn-secondary">
                    Go Home
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="<?= BASE_URL ?>/lib/bootstrap/bootstrap.bundle.min.js"></script>
<script>
    // Debug info
    console.log('Page loaded');
    console.log('Pending status:', '<?= $pending_status ?? "null" ?>');
    console.log('Pending message:', '<?= htmlspecialchars($pending_message ?? "null") ?>');
    
    // Auto-show pending or rejected modals on page load
    document.addEventListener('DOMContentLoaded', function() {
        <?php if (($pending_status ?? null) === 'pending'): ?>
            console.log('Showing pending modal...');
            const pendingModal = new bootstrap.Modal(document.getElementById('pendingModal'));
            pendingModal.show();
        <?php endif; ?>
        
        <?php if (($pending_status ?? null) === 'rejected'): ?>
            console.log('Showing rejected modal...');
            const rejectedModal = new bootstrap.Modal(document.getElementById('rejectedModal'));
            rejectedModal.show();
        <?php endif; ?>
    });
</script>
</body>
</html>
