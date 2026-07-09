<?php
abstract class BaseController
{
    protected UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    protected function currentUser(): ?array
    {
        $id = $_SESSION[SESSION_USER_KEY] ?? null;
        return $id ? $this->users->findById((int)$id) : null;
    }

    protected function requireAuth(): array
    {
        $user = $this->currentUser();
        if (!$user) {
            redirect('page=auth&action=login');
        }
        return $user;
    }

    protected function requireAdmin(): array
    {
        $user = $this->requireAuth();
        if (($user['role'] ?? '') !== 'admin') {
            http_response_code(403);
            $this->render('error', ['message' => 'Admin access required.'], false);
            exit;
        }
        return $user;
    }

    protected function render(string $view, array $data = [], bool $chrome = true): void
    {
        extract($data, EXTR_SKIP);
        $currentUser = $this->currentUser();
        $score = $currentUser ? $this->users->getScore((int)$currentUser['id']) : 0;
        $rank = $currentUser && $currentUser['role'] === 'participant' ? $this->users->getRank((int)$currentUser['id']) : 0;
        $viewPath = ROOT_PATH . '/app/views/' . $view . '.php';
        if (!is_file($viewPath)) {
            throw new RuntimeException('View not found: ' . $view);
        }
        require ROOT_PATH . '/app/views/layout.php';
    }

    protected function post(string $key, mixed $default = ''): mixed
    {
        return $_POST[$key] ?? $default;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function getFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}
