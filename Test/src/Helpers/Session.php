<?php
//src/Helpers/Session.php

declare(strict_types=1);

final class Session {
    public static function put(string $key, $value): void { $_SESSION[$key] = $value; }
    public static function get(string $key, $default=null) { return $_SESSION[$key] ?? $default; }
    public static function forget(string $key): void { unset($_SESSION[$key]); }

    public static function flash(string $key, $value): void { $_SESSION['_flash'][$key] = $value }
    public static function getFlash(string $key) {
        $val = $_SESSION['_flash'][$key] ?? null;
        if (isset($_SESSION['_flash'][$key])) unset($_SESSION['_flash'][$key]);
        return $val;
    }

    public static function destroy(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        
        session_destroy();
    }
}
?>