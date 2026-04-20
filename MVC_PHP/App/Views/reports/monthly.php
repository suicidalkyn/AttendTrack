<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Monthly Report</h4>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Year</label>
                    <select name="year" class="form-select">
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                            <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Month</label>
                    <select name="month" class="form-select">
                        <?php
                        $months = ['January','February','March','April','May','June',
                                   'July','August','September','October','November','December'];
                        foreach ($months as $i => $mName):
                            $mNum = $i + 1;
                        ?>
                            <option value="<?= $mNum ?>" <?= $month == $mNum ? 'selected' : '' ?>><?= $mName ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if (!($isViewerReport ?? false)): ?>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Department</label>
                    <select name="dept_id" class="form-select">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= $dept['id'] ?>" <?= $deptId == $dept['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dept['department_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="col-md-<?= ($isViewerReport ?? false) ? '6' : '3' ?>">
                    <button type="submit" class="btn btn-primary w-100">Generate Report</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Report Table -->
    <?php $monthLabel = $months[$month - 1] . ' ' . $year; ?>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">Attendance Summary &mdash; <?= $monthLabel ?></h6>
            <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">&#128438; Print</button>
        </div>
        <div class="card-body p-0">
            <?php if (empty($summary)): ?>
                <div class="text-center text-muted py-5">No data found for selected period.</div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Employee</th>
                            <th>Department</th>
                            <th class="text-center text-success">Present</th>
                            <th class="text-center text-danger">Absent</th>
                            <th class="text-center text-warning">Late</th>
                            <th class="text-center text-info">Half Day</th>
                            <th class="text-center text-secondary">Leave</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $grandPresent = $grandAbsent = $grandLate = $grandHalf = $grandLeave = 0;
                        foreach ($summary as $row):
                            $grandPresent += $row['present'];
                            $grandAbsent  += $row['absent'];
                            $grandLate    += $row['late'];
                            $grandHalf    += $row['half_day'];
                            $grandLeave   += $row['on_leave'];
                            $daysWorked = $row['present'] + $row['late'] + ($row['half_day'] * 0.5);
                            $total      = $row['total_recorded'];
                            $rate       = $total > 0 ? round(($daysWorked / $total) * 100, 1) : 0;
                        ?>
                        <tr>
                            <td class="px-4">
                                <div class="fw-semibold"><?= htmlspecialchars($row['employee_name']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($row['employee_code']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['department_name'] ?? '—') ?></td>
                            <td class="text-center">
                                <span class="badge bg-success"><?= $row['present'] ?></span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-danger"><?= $row['absent'] ?></span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning text-dark"><?= $row['late'] ?></span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info text-dark"><?= $row['half_day'] ?></span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary"><?= $row['on_leave'] ?></span>
                            </td>
                            <td class="text-center fw-semibold"><?= $total ?></td>
                            <td class="text-center">
                                <span class="badge <?= $rate >= 90 ? 'bg-success' : ($rate >= 75 ? 'bg-warning text-dark' : 'bg-danger') ?>">
                                    <?= $rate ?>%
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td class="px-4" colspan="2">Totals</td>
                            <td class="text-center"><?= $grandPresent ?></td>
                            <td class="text-center"><?= $grandAbsent ?></td>
                            <td class="text-center"><?= $grandLate ?></td>
                            <td class="text-center"><?= $grandHalf ?></td>
                            <td class="text-center"><?= $grandLeave ?></td>
                            <td class="text-center" colspan="2"><?= $grandPresent + $grandAbsent + $grandLate + $grandHalf + $grandLeave ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
