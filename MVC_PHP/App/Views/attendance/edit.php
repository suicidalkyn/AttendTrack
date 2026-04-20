<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="d-flex align-items-center mb-4">
                <a href="<?= BASE_URL ?>/attendance" class="btn btn-outline-secondary btn-sm me-3">&larr; Back</a>
                <h4 class="fw-bold mb-0">Edit Attendance Record</h4>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="mb-3 p-3 bg-light rounded-3">
                        <div class="fw-bold"><?= htmlspecialchars($record['employee_name']) ?></div>
                        <div class="text-muted small">
                            <?= htmlspecialchars($record['employee_code']) ?> &mdash;
                            <?= date('F j, Y', strtotime($record['date'])) ?>
                        </div>
                    </div>

                    <form action="<?= BASE_URL ?>/attendance/update/<?= $record['id'] ?>" method="POST">
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Time In</label>
                                <input type="time" name="time_in" class="form-control"
                                       value="<?= htmlspecialchars($record['time_in'] ?? '') ?>">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Time Out</label>
                                <input type="time" name="time_out" class="form-control"
                                       value="<?= htmlspecialchars($record['time_out'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <?php foreach (['present','absent','late','half-day','leave'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $record['status'] === $s ? 'selected' : '' ?>>
                                        <?= ucfirst($s) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Remarks</label>
                            <textarea name="remarks" class="form-control" rows="2"><?= htmlspecialchars($record['remarks'] ?? '') ?></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Update Record</button>
                            <a href="<?= BASE_URL ?>/attendance" class="btn btn-light px-4">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
