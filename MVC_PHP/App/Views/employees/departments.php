<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="<?= BASE_URL ?>/employees" class="btn btn-outline-secondary btn-sm me-3">&larr; Back to Employees</a>
            <span class="fw-bold fs-5">Departments</span>
        </div>
    </div>

    <?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Add Dept -->
        <?php if ($_SESSION['role_id'] == 1): ?>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h6 class="fw-bold mb-0">Add Department</h6>
                </div>
                <div class="card-body p-4">
                    <form action="<?= BASE_URL ?>/departments/store" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Department Name <span class="text-danger">*</span></label>
                            <input type="text" name="department_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Add Department</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- List -->
        <div class="col-lg-<?= $_SESSION['role_id'] == 1 ? '8' : '12' ?>">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h6 class="fw-bold mb-0">All Departments (<?= count($departments) ?>)</h6>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($departments)): ?>
                    <div class="text-center text-muted py-4">No departments found.</div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">Department</th>
                                    <th>Description</th>
                                    <?php if ($_SESSION['role_id'] == 1): ?><th class="text-center">Actions</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($departments as $dept): ?>
                                <tr>
                                    <td class="px-4 fw-semibold"><?= htmlspecialchars($dept['department_name']) ?></td>
                                    <td class="text-muted"><?= htmlspecialchars($dept['description'] ?? '—') ?></td>
                                    <?php if ($_SESSION['role_id'] == 1): ?>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary me-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editDeptModal"
                                                data-id="<?= $dept['id'] ?>"
                                                data-name="<?= htmlspecialchars($dept['department_name']) ?>"
                                                data-desc="<?= htmlspecialchars($dept['description'] ?? '') ?>">
                                            Edit
                                        </button>
                                        <a href="<?= BASE_URL ?>/departments/delete/<?= $dept['id'] ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Delete this department?')">Delete</a>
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
    </div>
</div>

<!-- Edit Modal -->
<?php if ($_SESSION['role_id'] == 1): ?>
<div class="modal fade" id="editDeptModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Edit Department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editDeptForm" method="POST">
                <div class="modal-body px-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Department Name</label>
                        <input type="text" name="department_name" id="editDeptName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" id="editDeptDesc" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('editDeptModal').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    document.getElementById('editDeptForm').action = '<?= BASE_URL ?>/departments/update/' + btn.dataset.id;
    document.getElementById('editDeptName').value = btn.dataset.name;
    document.getElementById('editDeptDesc').value  = btn.dataset.desc;
});
</script>
<?php endif; ?>
<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
