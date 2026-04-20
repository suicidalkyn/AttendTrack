<?php
class BaseController {

    protected function view(string $view, array $data = []): void {
        extract($data);
        $viewPath = APP_PATH . '/Views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewPath)) {
            die("View not found: {$viewPath}");
        }
        require_once $viewPath;
    }

    protected function isLoggedIn(): bool {
        return isset($_SESSION['user_id']);
    }

    protected function requireLogin(): void {
        if (!$this->isLoggedIn()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    protected function requireRole(array $roles): void {
        $this->requireLogin();
        if (!in_array($_SESSION['role_id'], $roles)) {
            header('Location: ' . BASE_URL . '/dashboard?error=unauthorized');
            exit;
        }
    }

    protected function json(array $data): void {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function isAdmin(): bool {
        return isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1;
    }

    protected function isStaff(): bool {
        return isset($_SESSION['role_id']) && in_array($_SESSION['role_id'], [1, 2]);
    }

    protected function redirect(string $url): void {
        header('Location: ' . BASE_URL . $url);
        exit;
    }
}
