<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Attendance Records</h4>
        <?php if ($_SESSION['role_id'] <= 2): ?>
        <a href="<?= BASE_URL ?>/attendance/create" class="btn btn-primary">
            &#43; Log Attendance
        </a>
        <?php endif; ?>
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

    <!-- Filters -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form method="GET" action="<?= BASE_URL ?>/attendance" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">From Date</label>
                    <input type="date" name="from" class="form-control" value="<?= htmlspecialchars($from) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">To Date</label>
                    <input type="date" name="to" class="form-control" value="<?= htmlspecialchars($to) ?>">
                </div>
                <div class="col-md-2">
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
                <div class="col-md-2">
                    <label class="form-label fw-semibold small">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <?php foreach (['present','absent','late','half-day','leave'] as $s): ?>
                            <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>>
                                <?= ucfirst($s) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                    <a href="<?= BASE_URL ?>/attendance" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 py-3 px-4">
            <span class="fw-semibold"><?= count($records) ?> record(s) found</span>
        </div>
        <div class="card-body p-0">
            <?php if (empty($records)): ?>
                <div class="text-center text-muted py-5">
                    <div class="fs-1 mb-2">&#128202;</div>
                    <p>No records found for the selected filters.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4">Employee</th>
                                <th>Department</th>
                                <th>Date</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Status</th>
                                <th>Remarks</th>
                                <?php if ($_SESSION['role_id'] <= 2): ?><th class="text-center">Actions</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($records as $rec): ?>
                            <tr>
                                <td class="px-4">
                                    <div class="fw-semibold"><?= htmlspecialchars($rec['employee_name']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($rec['employee_code']) ?></small>
                                </td>
                                <td><?= htmlspecialchars($rec['department_name'] ?? '—') ?></td>
                                <td><?= date('M j, Y', strtotime($rec['date'])) ?></td>
                                <td><?= $rec['time_in'] ? date('h:i A', strtotime($rec['time_in'])) : '—' ?></td>
                                <td><?= $rec['time_out'] ? date('h:i A', strtotime($rec['time_out'])) : '—' ?></td>
                                <td>
                                    <?php
                                    $badges = ['present'=>'success','absent'=>'danger','late'=>'warning','half-day'=>'info','leave'=>'secondary'];
                                    $badge = $badges[$rec['status']] ?? 'dark';
                                    ?>
                                    <span class="badge bg-<?= $badge ?> text-capitalize"><?= htmlspecialchars($rec['status']) ?></span>
                                </td>
                                <td class="text-muted small"><?= htmlspecialchars($rec['remarks'] ?? '—') ?></td>
                                <?php if ($_SESSION['role_id'] <= 2): ?>
                                <td class="text-center">
                                    <a href="<?= BASE_URL ?>/attendance/edit/<?= $rec['id'] ?>"
                                       class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                    <?php if ($_SESSION['role_id'] == 1): ?>
                                    <a href="<?= BASE_URL ?>/attendance/delete/<?= $rec['id'] ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Delete this record?')">Delete</a>
                                    <?php endif; ?>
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
<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
