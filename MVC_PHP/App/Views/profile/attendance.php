<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-calendar-check me-2"></i>My Attendance Records
            </h4>
            <p class="text-muted small mb-0">
                View detailed attendance history for <?= htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']) ?>
            </p>
        </div>
        <a href="<?= BASE_URL ?>/profile" class="btn btn-outline-primary">Back to Profile</a>
    </div>

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <form method="GET" action="<?= BASE_URL ?>/profile/attendance" class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">From Date</label>
                            <input type="date" class="form-control" name="from" value="<?= htmlspecialchars($from) ?>">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">To Date</label>
                            <input type="date" class="form-control" name="to" value="<?= htmlspecialchars($to) ?>">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-light rounded-4 border-0 p-3">
                    <h6 class="fw-bold mb-0">Attendance from <?= date('M d, Y', strtotime($from)) ?> to <?= date('M d, Y', strtotime($to)) ?></h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Status</th>
                                <th>Hours Worked</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($attendanceRecords)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-inbox fs-4 text-muted d-block mb-2"></i>
                                        <span class="text-muted">No attendance records found for the selected period</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($attendanceRecords as $record): ?>
                                <tr>
                                    <td class="fw-semibold"><?= date('M d, Y', strtotime($record['date'])) ?></td>
                                    <td class="text-muted small"><?= date('l', strtotime($record['date'])) ?></td>
                                    <td>
                                        <?php if ($record['time_in']): ?>
                                            <span class="badge bg-success text-white"><?= substr($record['time_in'], 0, 5) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($record['time_out']): ?>
                                            <span class="badge bg-info text-dark"><?= substr($record['time_out'], 0, 5) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $statusClass = match($record['status']) {
                                            'present' => 'success',
                                            'absent' => 'danger',
                                            'late' => 'warning',
                                            'half-day' => 'info',
                                            'leave' => 'secondary',
                                            default => 'light'
                                        };
                                        $statusText = match($record['status']) {
                                            'half-day' => 'Half-day',
                                            default => ucfirst($record['status'])
                                        };
                                        ?>
                                        <span class="badge bg-<?= $statusClass ?> text-white">
                                            <?= htmlspecialchars($statusText) ?>
                                        </span>
                                    </td>
                                    <td class="text-muted small">
                                        <?php
                                        if ($record['time_in'] && $record['time_out']) {
                                            $timeIn = new DateTime($record['time_in']);
                                            $timeOut = new DateTime($record['time_out']);
                                            $interval = $timeIn->diff($timeOut);
                                            $hours = $interval->h + ($interval->i / 60);
                                            echo number_format($hours, 2) . ' hrs';
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td class="text-muted small">
                                        <?php if (!empty($record['remarks'])): ?>
                                            <span title="<?= htmlspecialchars($record['remarks']) ?>">
                                                <?= htmlspecialchars(substr($record['remarks'], 0, 30)) ?>
                                                <?php if (strlen($record['remarks']) > 30): ?>...<?php endif; ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
