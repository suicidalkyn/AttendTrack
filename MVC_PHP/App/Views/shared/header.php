<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Attendance System') ?> | AttendTrack</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/lib/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/lib/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>

<?php
$currentUri = $_SERVER['REQUEST_URI'];
$baseUrl = BASE_URL;
if (strpos($currentUri, $baseUrl) === 0) {
    $currentPath = substr($currentUri, strlen($baseUrl));
} else {
    $currentPath = $currentUri;
}
$currentPath = rtrim($currentPath, '/') ?: '/';
?>

<?php if (isset($_SESSION['user_id'])): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/dashboard">
            <i class="bi bi-calendar-check me-2"></i>AttendTrack
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($currentPath, '/dashboard') ? 'active' : '' ?>" 
                       href="<?= BASE_URL ?>/dashboard">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($currentPath, '/attendance') ? 'active' : '' ?>" 
                       href="<?= BASE_URL ?>/attendance">
                        <i class="bi bi-list-check me-1"></i>Attendance
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($currentPath, '/employees') ? 'active' : '' ?>" 
                       href="<?= BASE_URL ?>/employees">
                        <i class="bi bi-people me-1"></i>Employees
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($currentPath, '/reports') ? 'active' : '' ?>" 
                       href="<?= BASE_URL ?>/reports/monthly">
                        <i class="bi bi-bar-chart me-1"></i>Reports
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($currentPath, '/requests') ? 'active' : '' ?>" 
                       href="<?= BASE_URL ?>/requests">
                        <i class="bi bi-inbox me-1"></i>Requests
                    </a>
                </li>
                <?php if ($_SESSION['role_id'] <= 2): ?>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($currentPath, '/registration-approvals') ? 'active' : '' ?>" 
                       href="<?= BASE_URL ?>/registration-approvals">
                        <i class="bi bi-person-check me-1"></i>Registration Approvals
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($_SESSION['role_id'] == 1): ?>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($currentPath, '/users') || str_contains($currentPath, '/departments') ? 'active' : '' ?>" 
                       href="<?= BASE_URL ?>/users">
                        <i class="bi bi-shield-lock me-1"></i>Admin
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-2">
                    <span class="badge bg-light text-dark">
                        <?= htmlspecialchars($_SESSION['role_name']) ?> &mdash; <?= htmlspecialchars($_SESSION['user_name']) ?>
                    </span>
                </li>
                <li class="nav-item me-2">
                    <a class="nav-link btn btn-sm btn-outline-light px-3" href="<?= BASE_URL ?>/profile">
                        <i class="bi bi-person-circle me-1"></i>Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-sm btn-outline-light px-3" href="<?= BASE_URL ?>/logout">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>

<div class="main-content">
