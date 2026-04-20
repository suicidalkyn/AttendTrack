<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-inbox me-2"></i>Leave Requests
            </h4>
            <p class="text-muted small mb-0">Review and manage employee leave requests</p>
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

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <?php if (empty($requests)): ?>
                <div class="text-center text-muted py-5">
                    <div class="fs-1 mb-2">✓</div>
                    <p>No pending leave requests.</p>
                </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Employee</th>
                            <th>Department</th>
                            <th class="text-center">Leave Date</th>
                            <th>Reason</th>
                            <th>Submitted</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $req): ?>
                        <tr>
                            <td class="px-4">
                                <div class="fw-semibold"><?= htmlspecialchars($req['employee_name']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($req['employee_code']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($req['department_name'] ?? '—') ?></td>
                            <td class="text-center">
                                <span class="badge bg-info text-dark">
                                    <?= htmlspecialchars(date('M d, Y', strtotime($req['leave_date']))) ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!empty($req['reason'])): ?>
                                    <small><?= htmlspecialchars(substr($req['reason'], 0, 50)) ?><?= strlen($req['reason']) > 50 ? '...' : '' ?></small>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-muted">
                                <?= htmlspecialchars(date('M d, Y H:i', strtotime($req['created_at']))) ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-success me-1" data-bs-toggle="modal" 
                                        data-bs-target="#approveModal<?= $req['id'] ?>">
                                    <i class="bi bi-check-circle me-1"></i>Approve
                                </button>
                                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" 
                                        data-bs-target="#rejectModal<?= $req['id'] ?>">
                                    <i class="bi bi-x-circle me-1"></i>Reject
                                </button>
                            </td>
                        </tr>

                        <!-- Approve Modal -->
                        <div class="modal fade" id="approveModal<?= $req['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h6 class="modal-title">Approve Leave Request</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Approve leave request for <strong><?= htmlspecialchars($req['employee_name']) ?></strong> on <strong><?= htmlspecialchars(date('F d, Y', strtotime($req['leave_date']))) ?></strong>?</p>
                                        <p class="text-muted small">An attendance record with "Leave" status will be created automatically.</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <form method="POST" action="<?= BASE_URL ?>/requests/approve/<?= $req['id'] ?>" style="display: inline;">
                                            <button type="submit" class="btn btn-success">
                                                <i class="bi bi-check-circle me-1"></i>Approve
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Reject Modal -->
                        <div class="modal fade" id="rejectModal<?= $req['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h6 class="modal-title">Reject Leave Request</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="<?= BASE_URL ?>/requests/reject">
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?= $req['id'] ?>">
                                            <p>Reject leave request for <strong><?= htmlspecialchars($req['employee_name']) ?></strong> on <strong><?= htmlspecialchars(date('F d, Y', strtotime($req['leave_date']))) ?></strong>?</p>
                                            <div class="mb-3">
                                                <label for="rejectionReason<?= $req['id'] ?>" class="form-label">Rejection Reason (Optional)</label>
                                                <textarea class="form-control" id="rejectionReason<?= $req['id'] ?>" 
                                                          name="rejection_reason" rows="3" placeholder="Explain why this request is rejected..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger">
                                                <i class="bi bi-x-circle me-1"></i>Reject
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
