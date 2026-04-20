// AttendTrack - App JS

// Auto-hide alerts after 4 seconds
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 4000);
    });

    // Status select color highlight on Log Attendance page
    document.querySelectorAll('.status-select').forEach(function (sel) {
        applyStatusColor(sel);
        sel.addEventListener('change', function () { applyStatusColor(this); });
    });
});

function applyStatusColor(select) {
    const colors = {
        present:  'text-success',
        absent:   'text-danger',
        late:     'text-warning',
        'half-day': 'text-info',
        leave:    'text-secondary'
    };
    select.className = 'form-select form-select-sm status-select fw-semibold ' + (colors[select.value] || '');
}
