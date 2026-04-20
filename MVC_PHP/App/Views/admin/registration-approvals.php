<?php require_once APP_PATH . '/Views/shared/header.php'; ?>

<div class="container-fluid px-4 py-4">
    <!-- Breadcrumb navigation -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-check-circle me-2"></i>Pending Registration Approvals
            </h4>
            <p class="text-muted small mb-0">Review and approve new employee registrations</p>
        </div>
    </div>
    <!-- Display success or error messages if any -->
    <?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    <!-- Display error message if any -->
    <?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <!-- If there are no pending registrations, show a friendly message -->
    <?php endif; ?>
    <!-- Card container for pending registrations list -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <!-- If there are no pending registrations, show a friendly message -->
            <?php if (empty($pending)): ?>
            <div class="text-center text-muted py-5">
                <div class="fs-1 mb-3">✓</div>
                <p class="mb-0">No pending registrations</p>
            </div>
            <?php else: ?>
            <!-- Table of pending registrations with approve/reject actions -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Registered</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Loop through pending registrations and display them in the table -->
                        <?php foreach ($pending as $reg): ?>
                        <tr>
                            <td class="px-4">
                                <strong><?= htmlspecialchars($reg['first_name'] . ' ' . $reg['last_name']) ?></strong>
                            </td>
                            <td>
                                <code><?= htmlspecialchars($reg['email']) ?></code>
                            </td>
                            <td>
                                <span class="badge bg-info"><?= htmlspecialchars($reg['department_name'] ?? 'Not Set') ?></span>
                            </td>
                            <td>
                                <?= htmlspecialchars($reg['position'] ?? '—') ?>
                            </td>
                            <td class="small text-muted">
                                <?= htmlspecialchars(date('M d, Y H:i', strtotime($reg['created_at']))) ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-success me-2" data-bs-toggle="modal" 
                                        data-bs-target="#approveModal<?= $reg['id'] ?>">
                                    <i class="bi bi-check-circle me-1"></i>Approve
                                </button>
                                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" 
                                        data-bs-target="#rejectModal<?= $reg['id'] ?>">
                                    <i class="bi bi-x-circle me-1"></i>Reject
                                </button>
                            </td>
                        </tr>

                        <!-- Approve Modal -->
                        <div class="modal fade" id="approveModal<?= $reg['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-success bg-opacity-10 border-success">
                                        <h6 class="modal-title fw-bold text-success">
                                            <i class="bi bi-check-circle me-2"></i>Approve Registration
                                        </h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Approve registration for <strong><?= htmlspecialchars($reg['first_name'] . ' ' . $reg['last_name']) ?></strong>?</p>
                                        <p class="text-muted small mb-0">
                                            <i class="bi bi-info-circle me-1"></i>
                                            This will create an employee record and activate the user account.
                                        </p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <form method="GET" action="<?= BASE_URL ?>/registration-approvals/approve/<?= $reg['id'] ?>" style="display: inline;">
                                            <button type="submit" class="btn btn-success">
                                                <i class="bi bi-check-circle me-1"></i>Approve
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Reject Modal -->
                        <div class="modal fade" id="rejectModal<?= $reg['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger bg-opacity-10 border-danger">
                                        <h6 class="modal-title fw-bold text-danger">
                                            <i class="bi bi-x-circle me-2"></i>Reject Registration
                                        </h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="GET" action="<?= BASE_URL ?>/registration-approvals/reject/<?= $reg['id'] ?>">
                                        <div class="modal-body">
                                            <p>Reject registration for <strong><?= htmlspecialchars($reg['first_name'] . ' ' . $reg['last_name']) ?></strong>?</p>
                                            <p class="text-muted small mb-0">
                                                <i class="bi bi-info-circle me-1"></i>
                                                The user will see a rejection message when they try to log in and can submit a new application.
                                            </p>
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
<!-- Include footer -->
<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
