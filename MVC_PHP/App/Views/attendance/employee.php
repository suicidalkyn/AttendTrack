<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">

    <div class="d-flex align-items-center mb-4">
        <a href="<?= BASE_URL ?>/employees" class="btn btn-outline-secondary btn-sm me-3">&larr; Back</a>
        <div>
            <h4 class="fw-bold mb-0"><?= htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']) ?></h4>
            <p class="text-muted small mb-0"><?= htmlspecialchars($employee['employee_code']) ?> &mdash; <?= htmlspecialchars($employee['department_name'] ?? 'No Department') ?></p>
        </div>
    </div>

    <!-- Date Filter -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">From</label>
                    <input type="date" name="from" class="form-control" value="<?= htmlspecialchars($from) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">To</label>
                    <input type="date" name="to" class="form-control" value="<?= htmlspecialchars($to) ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary badges -->
    <?php
    $counts = ['present'=>0,'absent'=>0,'late'=>0,'half-day'=>0,'leave'=>0];
    foreach ($records as $r) { if (isset($counts[$r['status']])) $counts[$r['status']]++; }
    $badgeMap = ['present'=>'success','absent'=>'danger','late'=>'warning','half-day'=>'info','leave'=>'secondary'];
    ?>
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <?php foreach ($counts as $s => $c): ?>
        <span class="badge bg-<?= $badgeMap[$s] ?> fs-6 px-3 py-2"><?= ucfirst($s) ?>: <?= $c ?></span>
        <?php endforeach; ?>
        <span class="badge bg-dark fs-6 px-3 py-2">Total: <?= count($records) ?></span>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <?php if (empty($records)): ?>
            <div class="text-center text-muted py-5">No records in selected date range.</div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Date</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $rec): ?>
                        <tr>
                            <td class="px-4 fw-semibold"><?= date('D, M j, Y', strtotime($rec['date'])) ?></td>
                            <td><?= $rec['time_in'] ? date('h:i A', strtotime($rec['time_in'])) : '—' ?></td>
                            <td><?= $rec['time_out'] ? date('h:i A', strtotime($rec['time_out'])) : '—' ?></td>
                            <td>
                                <span class="badge bg-<?= $badgeMap[$rec['status']] ?? 'dark' ?> text-capitalize">
                                    <?= htmlspecialchars($rec['status']) ?>
                                </span>
                            </td>
                            <td class="text-muted small"><?= htmlspecialchars($rec['remarks'] ?? '—') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
