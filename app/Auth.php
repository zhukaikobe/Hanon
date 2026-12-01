<?php
declare(strict_types=1);

final class Auth
{
    public static function attempt(string $username, string $password): bool
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM hn_admin_user WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $user['id'];
        $_SESSION['admin_name'] = $user['real_name'] ?: $user['username'];
        $update = Database::pdo()->prepare('UPDATE hn_admin_user SET last_login_at = NOW(3) WHERE id = ?');
        $update->execute([(int) $user['id']]);
        return true;
    }

    public static function check(): bool
    {
        return isset($_SESSION['admin_id']) && $_SESSION['admin_id'] > 0;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect(url('admin/login.php'));
        }
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function changePassword(string $old, string $new): array
    {
        $stmt = Database::pdo()->prepare('SELECT password_hash FROM hn_admin_user WHERE id = ?');
        $stmt->execute([(int) ($_SESSION['admin_id'] ?? 0)]);
        $hash = $stmt->fetchColumn();
        if (!$hash || !password_verify($old, (string) $hash)) {
            return [false, '原密码不正确'];
        }
        if (mb_strlen($new) < 8) {
            return [false, '新密码至少 8 位'];
        }
        $update = Database::pdo()->prepare('UPDATE hn_admin_user SET password_hash = ? WHERE id = ?');
        $update->execute([password_hash($new, PASSWORD_DEFAULT), (int) $_SESSION['admin_id']]);
        return [true, '密码已更新'];
    }
}
