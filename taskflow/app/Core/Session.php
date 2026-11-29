<?php
namespace App\Core;

class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
    }
    public static function login(int $userId, string $name): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $name;
    }
    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }
    public static function userId(): ?int   { return $_SESSION['user_id'] ?? null; }
    public static function userName(): ?string { return $_SESSION['user_name'] ?? null; }

    public static function flash(string $key, ?string $message = null): ?string
    {
        if ($message !== null) { $_SESSION['flash'][$key] = $message; return null; }
        $value = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $value;
    }
    public static function csrfToken(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }
}
