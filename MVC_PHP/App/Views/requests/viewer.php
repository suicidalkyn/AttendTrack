<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-inbox me-2"></i>Leave Requests
            </h4>
            <p class="text-muted small mb-0">Submit and track your leave requests</p>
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

    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>Errors:</strong>
        <ul class="mb-0 mt-2">
            <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Request Submission Form -->
        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-light rounded-4 border-0 p-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-plus-circle me-2"></i>Submit Leave Request
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="<?= BASE_URL ?>/requests/submit">
                        <div class="mb-3">
                            <label for="leaveDate" class="form-label fw-semibold">Leave Date</label>
                            <input type="date" class="form-control form-control-lg" id="leaveDate" 
                                   name="leave_date" min="<?= date('Y-m-d') ?>" required>
                            <small class="text-muted">Select a date from today onwards</small>
                        </div>

                        <div class="mb-3">
                            <label for="reason" class="form-label fw-semibold">Reason (Optional)</label>
                            <textarea class="form-control" id="reason" name="reason" rows="3" 
                                      placeholder="Provide a reason for your leave request..."></textarea>
                            <small class="text-muted">Help your manager understand your request</small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-send me-1"></i>Submit Request
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Requests History -->
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-light rounded-4 border-0 p-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-clock-history me-2"></i>Request History
                    </h6>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($requests)): ?>
                    <div class="text-center text-muted py-5">
                        <p>No leave requests yet.</p>
                    </div>
                    <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($requests as $req): ?>
                        <div class="list-group-item border-bottom">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        <?= htmlspecialchars(date('F d, Y', strtotime($req['leave_date']))) ?>
                                        <span class="badge bg-<?php 
                                            echo $req['status'] === 'pending' ? 'warning text-dark' : 
                                                 ($req['status'] === 'approved' ? 'success' : 'danger'); 
                                        ?>">
                                            <?= ucfirst($req['status']) ?>
                                        </span>
                                    </h6>
                                    <?php if (!empty($req['reason'])): ?>
                                    <p class="text-muted small mb-1">
                                        <strong>Reason:</strong> <?= htmlspecialchars($req['reason']) ?>
                                    </p>
                                    <?php endif; ?>
                                    <p class="text-muted small mb-0">
                                        Submitted: <?= htmlspecialchars(date('M d, Y H:i', strtotime($req['created_at']))) ?>
                                    </p>
                                    <?php if ($req['status'] === 'rejected' && !empty($req['rejection_reason'])): ?>
                                    <p class="text-danger small mb-0 mt-1">
                                        <strong>Rejection Reason:</strong> <?= htmlspecialchars($req['rejection_reason']) ?>
                                    </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
