<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">📋 Manage Attendance Requests</h4>
    </div>
    <!-- Display success or error messages if any -->
    <?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show">
        ✓ <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
     <!-- Display error message if any -->
    <?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        ✕ <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    <!-- Card container for attendance requests -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <?php if (empty($requests)): ?>
            <div class="p-5 text-center text-muted">
                <i class="bi bi-check-circle" style="font-size: 3rem; opacity: 0.5;"></i>
                <p class="mt-3 fs-5">All caught up! No pending attendance requests.</p>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Employee</th>
                            <th>Department</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Reason</th>
                            <th>Submitted</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Loop through attendance requests and display them in the table -->
                        <?php foreach ($requests as $req): ?>
                        <tr>
                            <td class="px-4">
                                <div>
                                    <strong><?= htmlspecialchars($req['employee_name']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($req['employee_code']) ?></small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info"><?= htmlspecialchars($req['department_name'] ?? 'N/A') ?></span>
                            </td>
                            <td>
                                <strong><?= date('M d, Y', strtotime($req['request_date'])) ?></strong>
                            </td>
                            <td>
                                <span class="badge bg-secondary"><?= htmlspecialchars($req['request_time']) ?></span>
                            </td>
                            <td>
                                <?php if (!empty($req['reason'])): ?>
                                <small class="text-muted" data-toggle="tooltip" title="<?= htmlspecialchars($req['reason']) ?>">
                                    <?= htmlspecialchars(substr($req['reason'], 0, 30)) ?>
                                    <?php if (strlen($req['reason']) > 30): ?>...<?php endif; ?>
                                </small>
                                <?php else: ?>
                                <small class="text-muted">-</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small class="text-muted"><?= date('M d, H:i', strtotime($req['created_at'])) ?></small>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#approveModal" onclick="prepareApprove(<?= $req['id'] ?>)">
                                    ✓ Approve
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal" onclick="prepareReject(<?= $req['id'] ?>)">
                                    ✕ Reject
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-success text-white rounded-top-4 border-0">
                <h6 class="modal-title fw-bold">Approve Attendance Request</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p>Are you sure you want to approve this attendance request?</p>
                <p class="text-muted small mb-0">The attendance will be recorded with the requested time.</p>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="approveBtn" class="btn btn-success">Yes, Approve</a>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-danger text-white rounded-top-4 border-0">
                <h6 class="modal-title fw-bold">Reject Attendance Request</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= BASE_URL ?>/attendance-requests/reject">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="rejectId" value="">
                    
                    <div class="mb-3">
                        <label class="form-label fw-500">Reason for Rejection (Optional)</label>
                        <textarea name="rejection_reason" class="form-control rounded-3" rows="3" placeholder="Explain why you're rejecting this request..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function prepareApprove(requestId) {
    document.getElementById('approveBtn').href = '<?= BASE_URL ?>/attendance-requests/approve/' + requestId;
}

function prepareReject(requestId) {
    document.getElementById('rejectId').value = requestId;
}
</script>

<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
