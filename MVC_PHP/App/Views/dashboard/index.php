<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<?php require_once dirname(ROOT_PATH) . '/realtime_helper.php'; ?>
<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <?php
                if ($_SESSION['role_id'] == 1)     echo '&#128737; Admin Dashboard';
                elseif ($_SESSION['role_id'] == 2) echo '&#128203; Staff Dashboard';
                else                               echo '&#128065; Viewer Dashboard';
                ?>
            </h4>
            <p class="text-muted small mb-0">
                <?= date('l, F j, Y', strtotime(getCurrentDate())) ?> &mdash; Welcome,
                <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>
                <span class="badge ms-2 <?= $_SESSION['role_id']==1 ? 'bg-danger' : ($_SESSION['role_id']==2 ? 'bg-warning text-dark' : 'bg-secondary') ?>">
                    <?= htmlspecialchars($_SESSION['role_name']) ?>
                </span>
            </p>
        </div>
        <?php if ($_SESSION['role_id'] <= 2): ?>
        <a href="<?= BASE_URL ?>/attendance/create" class="btn btn-primary">&#43; Log Attendance</a>
        <?php elseif ($_SESSION['role_id'] == 3): ?>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <!-- Time In Button -->
            <?php if ($canTimeIn): ?>
                <a href="<?= BASE_URL ?>/attendance/time-in" class="btn btn-success" style="flex: 0 0 auto;">
                    <i class="bi bi-arrow-right-circle me-1"></i>Time In
                </a>
            <?php else: ?>
                <button class="btn btn-success" disabled style="flex: 0 0 auto;" title="<?= htmlspecialchars($timeInReason) ?>">
                    <i class="bi bi-arrow-right-circle me-1"></i>Time In
                </button>
            <?php endif; ?>
            
            <!-- Time Out Button -->
            <?php if ($canTimeOut): ?>
                <a href="<?= BASE_URL ?>/attendance/time-out" class="btn btn-danger" style="flex: 0 0 auto;">
                    <i class="bi bi-arrow-left-circle me-1"></i>Time Out
                </a>
            <?php else: ?>
                <button class="btn btn-danger" disabled style="flex: 0 0 auto;" title="<?= htmlspecialchars($timeOutReason) ?>">
                    <i class="bi bi-arrow-left-circle me-1"></i>Time Out
                </button>
            <?php endif; ?>
            
            <!-- Status Display -->
            <?php if ($hasTimedIn || $hasTimedOut): ?>
                <span class="badge bg-secondary ms-2">
                    <?php if ($hasTimedIn && !$hasTimedOut): ?>
                        Timed In: <?= date('g:i A', strtotime($todayAttendance['time_in'])) ?>
                    <?php elseif ($hasTimedIn && $hasTimedOut): ?>
                        Timed In: <?= date('g:i A', strtotime($todayAttendance['time_in'])) ?> | Timed Out: <?= date('g:i A', strtotime($todayAttendance['time_out'])) ?>
                    <?php endif; ?>
                </span>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <a href="<?= BASE_URL ?>/employees" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 summary-card">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Total Employees</p>
                            <h2 class="fw-bold mb-0"><?= $totalEmployees ?></h2>
                            <small class="text-success"><?= $activeEmployees ?> active</small>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 fs-4">&#128101;</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="<?= BASE_URL ?>/attendance?from=<?= $today ?>&to=<?= $today ?>&status=present" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 summary-card">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Present Today</p>
                            <h2 class="fw-bold mb-0 text-success"><?= $todayPresent ?></h2>
                            <small class="text-muted">on time</small>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-3 fs-4">&#10003;</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="<?= BASE_URL ?>/attendance?from=<?= $today ?>&to=<?= $today ?>&status=absent" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 summary-card">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Absent Today</p>
                            <h2 class="fw-bold mb-0 text-danger"><?= $todayAbsent ?></h2>
                            <small class="text-muted">not in</small>
                        </div>
                        <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3 fs-4">&#10007;</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="<?= BASE_URL ?>/attendance?from=<?= $today ?>&to=<?= $today ?>&status=late" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 summary-card">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Late / On Leave</p>
                            <h2 class="fw-bold mb-0 text-warning"><?= $todayLate + $todayOnLeave ?></h2>
                            <small class="text-muted"><?= $todayLate ?> late, <?= $todayOnLeave ?> leave</small>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3 fs-4">&#9200;</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- ADMIN quick actions -->
    <?php if ($_SESSION['role_id'] == 1): ?>
    <div class="row g-3 mb-4">
        <div class="col-12"><p class="text-muted small fw-semibold text-uppercase mb-0">Quick Actions</p></div>
        <div class="col-6 col-md-2-4">
            <a href="<?= BASE_URL ?>/attendance/create" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 qcard">
                <div class="card-body text-center py-4">
                    <div class="fs-2 mb-2">&#128197;</div>
                    <div class="fw-semibold text-dark">Log Attendance</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-2-4">
            <a href="<?= BASE_URL ?>/employees/create" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 qcard">
                <div class="card-body text-center py-4">
                    <div class="fs-2 mb-2">&#128101;</div>
                    <div class="fw-semibold text-dark">Add Employee</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-2-4">
            <a href="<?= BASE_URL ?>/requests" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 qcard">
                <div class="card-body text-center py-4">
                    <div class="fs-2 mb-2">&#128244;</div>
                    <div class="fw-semibold text-dark">Requests</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-2-4">
            <a href="<?= BASE_URL ?>/registration-approvals" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 qcard">
                <div class="card-body text-center py-4">
                    <div class="fs-2 mb-2">&#10003;</div>
                    <div class="fw-semibold text-dark">Approvals</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-2-4">
            <a href="<?= BASE_URL ?>/reports/monthly" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 qcard">
                <div class="card-body text-center py-4">
                    <div class="fs-2 mb-2">&#128202;</div>
                    <div class="fw-semibold text-dark">Reports</div>
                </div>
            </a>
        </div>
    </div>

    <!-- STAFF quick actions -->
    <?php elseif ($_SESSION['role_id'] == 2): ?>
    <div class="row g-3 mb-4">
        <div class="col-12"><p class="text-muted small fw-semibold text-uppercase mb-0">Quick Actions</p></div>
        <div class="col-6 col-md-3">
            <a href="<?= BASE_URL ?>/attendance/create" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 qcard">
                <div class="card-body text-center py-4">
                    <div class="fs-2 mb-2">&#128197;</div>
                    <div class="fw-semibold text-dark">Log Attendance</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?= BASE_URL ?>/requests" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 qcard">
                <div class="card-body text-center py-4">
                    <div class="fs-2 mb-2">&#128244;</div>
                    <div class="fw-semibold text-dark">Requests</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?= BASE_URL ?>/registration-approvals" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 qcard">
                <div class="card-body text-center py-4">
                    <div class="fs-2 mb-2">&#10003;</div>
                    <div class="fw-semibold text-dark">Approvals</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?= BASE_URL ?>/reports/monthly" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 qcard">
                <div class="card-body text-center py-4">
                    <div class="fs-2 mb-2">&#128202;</div>
                    <div class="fw-semibold text-dark">Reports</div>
                </div>
            </a>
        </div>
    </div>

    <!-- VIEWER notice -->
    <?php else: ?>
    <div class="alert alert-info border-0 rounded-4 mb-4">
        &#128065; <strong>Viewer Access:</strong> You can view attendance records and reports but cannot make any changes.
    </div>
    <?php endif; ?>

    <!-- Shift Times Display for Viewer -->
    <?php if ($_SESSION['role_id'] == 3): ?>
        <?php if (isset($shiftSettings) && $shiftSettings && !empty($shiftSettings['time_in_start']) && !empty($shiftSettings['time_in_deadline']) && !empty($shiftSettings['time_out_start'])): ?>
        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-primary text-white rounded-top-4">
                        <h6 class="mb-0 fw-bold">
                            <i class="bi bi-clock me-2"></i>Today's Shift Schedule
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded">
                                    <p class="text-muted small mb-1">Time In Starts</p>
                                    <strong class="fs-5"><?= date('g:i A', strtotime($shiftSettings['time_in_start'])) ?></strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded">
                                    <p class="text-muted small mb-1">Late After</p>
                                    <strong class="fs-5"><?= date('g:i A', strtotime($shiftSettings['time_in_deadline'])) ?></strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded">
                                    <p class="text-muted small mb-1">Time Out Starts</p>
                                    <strong class="fs-5"><?= date('g:i A', strtotime($shiftSettings['time_out_start'])) ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="alert alert-warning border-0 rounded-4 mb-4">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>No shift times set yet.</strong> Staff needs to set today's shift schedule first.
        </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Today's attendance table -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">Today's Attendance &mdash; <?= date('F j, Y') ?></h6>
            <a href="<?= BASE_URL ?>/attendance?from=<?= $today ?>&to=<?= $today ?>" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card-body p-0">
            <?php if (empty($todayRecords)): ?>
            <div class="text-center text-muted py-5">
                <div class="fs-1 mb-2">&#128197;</div>
                <p>No attendance logged yet for today.</p>
                <?php if ($_SESSION['role_id'] <= 2): ?>
                <a href="<?= BASE_URL ?>/attendance/create" class="btn btn-primary btn-sm">Log Now</a>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Employee</th>
                            <th>Department</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Status</th>
                            <th>Remarks</th>
                            <?php if ($_SESSION['role_id'] <= 2): ?><th class="text-center">Actions</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $badges = ['present'=>'success','absent'=>'danger','late'=>'warning','half-day'=>'info','leave'=>'secondary'];
                    foreach ($todayRecords as $rec):
                        $badge = $badges[$rec['status']] ?? 'dark';
                    ?>
                    <tr>
                        <td class="px-4">
                            <div class="fw-semibold"><?= htmlspecialchars($rec['employee_name']) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($rec['employee_code']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($rec['department_name'] ?? '—') ?></td>
                        <td><?= $rec['time_in']  ? date('h:i A', strtotime($rec['time_in']))  : '—' ?></td>
                        <td><?= $rec['time_out'] ? date('h:i A', strtotime($rec['time_out'])) : '—' ?></td>
                        <td><span class="badge bg-<?= $badge ?> text-capitalize"><?= $rec['status'] ?></span></td>
                        <td class="text-muted small"><?= htmlspecialchars($rec['remarks'] ?? '—') ?></td>
                        <?php if ($_SESSION['role_id'] <= 2): ?>
                        <td class="text-center">
                            <a href="<?= BASE_URL ?>/attendance/edit/<?= $rec['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<style>
.qcard { transition: transform .15s, box-shadow .15s; }
.qcard:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.10) !important; }
</style>

<script>
function recordPresent() {
    const btn = document.getElementById('presentBtn');
    const msgDiv = document.getElementById('presentMessage');
    
    // Disable button during submission
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Recording...';
    
    fetch('<?= BASE_URL ?>/attendance/record-present', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        }
    })
    .then(response => {
        // Check if response is valid
        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            msgDiv.innerHTML = '<div class="alert alert-success shadow-sm rounded-3 py-2 px-3 mb-0"><i class="bi bi-check-circle me-1"></i>' + data.success + '</div>';
            msgDiv.style.display = 'block';
            btn.classList.remove('btn-success');
            btn.classList.add('btn-secondary');
            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Recorded';
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            msgDiv.innerHTML = '<div class="alert alert-danger shadow-sm rounded-3 py-2 px-3 mb-0"><i class="bi bi-exclamation-circle me-1"></i>' + (data.error || 'Unknown error') + '</div>';
            msgDiv.style.display = 'block';
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Mark Present';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        msgDiv.innerHTML = '<div class="alert alert-danger shadow-sm rounded-3 py-2 px-3 mb-0"><i class="bi bi-exclamation-circle me-1"></i>Error: ' + error.message + '. Check browser console for details.</div>';
        msgDiv.style.display = 'block';
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Mark Present';
    });
}

// Show status if already recorded today
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('presentBtn');
    if (btn) {
        const hasAttendance = <?php echo isset($todayAttendance) && $todayAttendance ? 'true' : 'false'; ?>;
        if (hasAttendance) {
            btn.disabled = true;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-secondary');
            btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Already Recorded';
        }
    }
});
</script>

<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
