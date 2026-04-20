<?php require_once APP_PATH . '/Views/shared/header.php'; ?>
<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 gap-3">
        <h4 class="fw-bold mb-0" style="min-width: auto;">Employees</h4>
        <input type="text" id="employeeSearch" class="form-control" 
               placeholder="🔍 Search by name, department, position, contact, or status..." 
               style="flex: 1;">
        <div class="d-flex gap-2" style="flex-shrink: 0;">
            <a href="<?= BASE_URL ?>/departments" class="btn btn-outline-secondary btn-sm">Departments</a>
            <?php if ($_SESSION['role_id'] <= 2): ?>
            <a href="<?= BASE_URL ?>/employees/create" class="btn btn-primary">&#43; Add Employee</a>
            <?php endif; ?>
        </div>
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

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <?php if (empty($employees)): ?>
                <div class="text-center text-muted py-5">
                    <div class="fs-1 mb-2">&#128101;</div>
                    <p>No employees yet.</p>
                    <?php if ($_SESSION['role_id'] <= 2): ?>
                    <a href="<?= BASE_URL ?>/employees/create" class="btn btn-primary btn-sm">Add First Employee</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Code</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <?php if ($_SESSION['role_id'] <= 2): ?>
                            <th class="text-center">Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $emp): ?>
                        <tr>
                            <td class="px-4">
                                <span class="badge bg-light text-dark border fw-normal">
                                    <?= htmlspecialchars($emp['employee_code']) ?>
                                </span>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?></td>
                            <td><?= htmlspecialchars($emp['department_name'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($emp['position'] ?? '—') ?></td>
                            <td class="small text-muted">
                                <?= htmlspecialchars($emp['email'] ?? '—') ?><br>
                                <?= htmlspecialchars($emp['phone'] ?? '') ?>
                            </td>
                            <td>
                                <span class="badge <?= $emp['status'] === 'active' ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= ucfirst($emp['status']) ?>
                                </span>
                            </td>
                            <?php if ($_SESSION['role_id'] <= 2): ?>
                            <td class="text-center">
                                <a href="<?= BASE_URL ?>/attendance/employee/<?= $emp['id'] ?>"
                                   class="btn btn-sm btn-outline-secondary me-1">View</a>
                                <a href="<?= BASE_URL ?>/employees/edit/<?= $emp['id'] ?>"
                                   class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                <?php if ($_SESSION['role_id'] == 1): ?>
                                <a href="<?= BASE_URL ?>/employees/delete/<?= $emp['id'] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Delete this employee and ALL their attendance records?')">Delete</a>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('employeeSearch');
    const tableRows = document.querySelectorAll('table tbody tr');

    if (searchInput && tableRows.length > 0) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase().trim();
            let visibleCount = 0;

            tableRows.forEach(row => {
                // Get all text content from the row
                const rowText = row.textContent.toLowerCase();
                
                // Search in: Code, Name, Department, Position, Email, Phone, Status
                const code = row.cells[0]?.textContent.toLowerCase() || '';
                const name = row.cells[1]?.textContent.toLowerCase() || '';
                const department = row.cells[2]?.textContent.toLowerCase() || '';
                const position = row.cells[3]?.textContent.toLowerCase() || '';
                const contact = row.cells[4]?.textContent.toLowerCase() || '';
                const status = row.cells[5]?.textContent.toLowerCase() || '';

                // Check if search term matches any field
                const matches = searchTerm === '' || 
                               code.includes(searchTerm) ||
                               name.includes(searchTerm) ||
                               department.includes(searchTerm) ||
                               position.includes(searchTerm) ||
                               contact.includes(searchTerm) ||
                               status.includes(searchTerm);

                if (matches) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Show "no results" message if needed
            const tbody = document.querySelector('table tbody');
            let noResults = document.getElementById('noSearchResults');
            const colSpan = document.querySelectorAll('table thead th').length;
            
            if (visibleCount === 0 && searchTerm !== '') {
                if (!noResults) {
                    noResults = document.createElement('tr');
                    noResults.id = 'noSearchResults';
                    noResults.innerHTML = '<td colspan="' + colSpan + '" class="text-center text-muted py-4">No employees found matching your search.</td>';
                    tbody.appendChild(noResults);
                }
                noResults.style.display = '';
            } else if (noResults) {
                noResults.style.display = 'none';
            }
        });
    }
});
</script>

<?php require_once APP_PATH . '/Views/shared/footer.php'; ?>
