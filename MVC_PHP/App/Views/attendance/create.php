<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">
    <div class="d-flex align-items-center mb-4">
        <a href="<?= BASE_URL ?>/attendance" class="btn btn-outline-secondary btn-sm me-3">&larr; Back</a>
        <h4 class="fw-bold mb-0">Log Attendance</h4>
    </div>

    <!-- Date Picker -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form method="GET" action="<?= BASE_URL ?>/attendance/create" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Select Date</label>
                    <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($date) ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Load</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Attendance Form -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 py-3 px-4">
            <h6 class="fw-bold mb-0">
                Employees &mdash; <?= date('F j, Y', strtotime($date)) ?>
                <span class="badge bg-primary ms-2"><?= count($employees) ?> active</span>
            </h6>
        </div>
        <div class="card-body p-0">
            <?php if (empty($employees)): ?>
                <div class="text-center text-muted py-5">No active employees found.</div>
            <?php else: ?>
            <form action="<?= BASE_URL ?>/attendance/store" method="POST">
                <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4">Employee</th>
                                <th>Department</th>
                                <th style="min-width:130px">Time In</th>
                                <th style="min-width:130px">Time Out</th>
                                <th style="min-width:140px">Status</th>
                                <th style="min-width:180px">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loop through employees and show attendance input fields -->
                            <?php foreach ($employees as $emp): ?>
                            <?php $existing = $logged[$emp['id']] ?? null; ?>
                            <tr>
                                <td class="px-4">
                                    <div class="fw-semibold"><?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($emp['employee_code']) ?></small>
                                    <?php if ($existing): ?>
                                        <span class="badge bg-info ms-1 small">Logged</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($emp['department_name'] ?? '—') ?></td>
                                <td>
                                    <input type="time" name="records[<?= $emp['id'] ?>][time_in]"
                                           class="form-control form-control-sm"
                                           value="<?= htmlspecialchars($existing['time_in'] ?? '') ?>">
                                </td>
                                <td>
                                    <input type="time" name="records[<?= $emp['id'] ?>][time_out]"
                                           class="form-control form-control-sm"
                                           value="<?= htmlspecialchars($existing['time_out'] ?? '') ?>">
                                </td>
                                <td>
                                    <select name="records[<?= $emp['id'] ?>][status]" class="form-select form-select-sm status-select">
                                        <?php
                                        $statuses = ['present','absent','late','half-day','leave'];
                                        foreach ($statuses as $s):
                                            $sel = ($existing && $existing['status'] === $s) ? 'selected' : '';
                                            if (!$existing && $s === 'present') $sel = 'selected';
                                        ?>
                                        <option value="<?= $s ?>" <?= $sel ?>><?= ucfirst($s) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="records[<?= $emp['id'] ?>][remarks]"
                                           class="form-control form-control-sm"
                                           placeholder="Optional"
                                           value="<?= htmlspecialchars($existing['remarks'] ?? '') ?>">
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-top d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-5">Save Attendance</button>
                    <a href="<?= BASE_URL ?>/attendance" class="btn btn-light px-4">Cancel</a>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
