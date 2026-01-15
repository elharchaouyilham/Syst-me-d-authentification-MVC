<?php
class Auth {
    public static function check() {
        return isset($_SESSION['user_id']);
    }

    public static function user() {
        return $_SESSION['user'] ?? null;
    }

    public static function logout() {
        session_unset();
        session_destroy();
        header('Location: ../public/index.php?action=login');
        exit;
    }

    public static function redirectIfNotRole($role) {
        if (!self::check() || $_SESSION['user']['role'] !== $role) {
            http_response_code(403);
            echo "Accès refusé";
            exit;
        }
    }
}
