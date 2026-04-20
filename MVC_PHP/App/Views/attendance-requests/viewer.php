<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">✓ Mark as Present</h4>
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

    <div class="row g-4">
        <!-- Mark Present Button -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-success text-white rounded-top-4 px-4 py-3">
                    <h6 class="mb-0 fw-bold">📍 Click to Mark Present</h6>
                </div>
                <div class="card-body p-4 text-center">
                    <p class="text-muted mb-4">Click the button below to submit your attendance for today. Your request will be sent for approval.</p>
                    
                    <div class="mb-3">
                        <p class="small text-secondary mb-2">Current Time:</p>
                        <h3 class="fw-bold text-primary" id="currentTime"></h3>
                    </div>

                    <a href="<?= BASE_URL ?>/attendance-requests/mark-present" class="btn btn-success btn-lg w-100 rounded-3">
                        <i class="bi bi-check-circle me-2"></i>Mark Present Now
                    </a>
                    
                    <small class="text-muted d-block mt-3">
                        <i class="bi bi-info-circle me-1"></i>Your attendance will be recorded at the time shown above
                    </small>
                </div>
            </div>
        </div>

        <!-- Request History -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-secondary text-white rounded-top-4 px-4 py-3">
                    <h6 class="mb-0 fw-bold">📚 Your Requests</h6>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($requests)): ?>
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                        <p class="mt-2">No attendance requests yet</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Loop through attendance requests and display them in the table -->
                                <?php foreach ($requests as $req): ?>
                                <tr>
                                    <td class="px-4">
                                        <strong><?= date('M d, Y', strtotime($req['request_date'])) ?></strong>
                                    </td>
                                    <td>
                                        <code><?= htmlspecialchars($req['request_time']) ?></code>
                                    </td>
                                    <td>
                                        <?php 
                                        $badgeClass = match($req['status']) {
                                            'pending' => 'bg-warning text-dark',
                                            'approved' => 'bg-success',
                                            'rejected' => 'bg-danger',
                                            default => 'bg-secondary'
                                        };
                                        $statusIcon = match($req['status']) {
                                            'pending' => '⏳',
                                            'approved' => '✓',
                                            'rejected' => '✕',
                                            default => '?'
                                        };
                                        ?>
                                        <span class="badge <?= $badgeClass ?>">
                                            <?= htmlspecialchars($statusIcon . ' ' . ucfirst($req['status'])) ?>
                                        </span>
                                        <?php if ($req['status'] === 'rejected' && !empty($req['rejection_reason'])): ?>
                                        <br>
                                        <small class="text-danger mt-1" title="<?= htmlspecialchars($req['rejection_reason']) ?>">
                                            Reason: <?= htmlspecialchars(substr($req['rejection_reason'], 0, 25)) . '...' ?>
                                        </small>
                                        <?php endif; ?>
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
    </div>

</div>

<script>
// Update current time display
function updateTime() {
    const now = new Date();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    document.getElementById('currentTime').textContent = `${hours}:${minutes}:${seconds}`;
}
updateTime();
setInterval(updateTime, 1000);
</script>

<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
