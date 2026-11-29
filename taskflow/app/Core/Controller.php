<?php
namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);
        ob_start();
        require __DIR__ . "/../Views/{$view}.php";
        $content = ob_get_clean();
        require __DIR__ . '/../Views/layout.php';
    }

    protected function redirect(string $to): void
    {
        header("Location: {$to}");
        exit;
    }

    protected function requireAuth(): int
    {
        $id = Session::userId();
        if ($id === null) $this->redirect('/login');
        return $id;
    }

    protected function verifyCsrf(): void
    {
        if (!hash_equals(Session::csrfToken(), $_POST['_token'] ?? '')) {
            http_response_code(419);
            exit('Token CSRF invalido.');
        }
    }
}
