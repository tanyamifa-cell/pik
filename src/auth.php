<?php
declare(strict_types=1);

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([(int) $_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        unset($_SESSION['user_id']);
        return null;
    }

    return $user;
}

function attempt_login(string $email, string $password): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ? COLLATE NOCASE LIMIT 1');
    $stmt->execute([trim($email)]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return null;
    }

    // Если алгоритм хеширования в PHP обновился — тихо перехешируем пароль.
    if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
        $rehash = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $rehash->execute([password_hash($password, PASSWORD_DEFAULT), (int) $user['id']]);
    }

    return $user;
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    // Новая CSRF-метка после смены идентификатора сессии.
    $_SESSION['_csrf'] = bin2hex(random_bytes(24));
}

function logout_user(): void
{
    // Очищаем данные пользователя, но оставляем сессию активной,
    // чтобы сохранить flash-сообщение для страницы входа.
    $_SESSION = [];
    session_regenerate_id(true);
    $_SESSION['_csrf'] = bin2hex(random_bytes(24));
}

function require_login(): array
{
    $user = current_user();

    if (!$user) {
        flash_set('error', 'Сначала войдите в личный кабинет.');
        redirect('/login');
    }

    return $user;
}

/**
 * @param string|string[] $roles
 */
function require_role(string|array $roles): array
{
    $user = require_login();
    $allowed = is_array($roles) ? $roles : [$roles];

    if (!in_array($user['role'], $allowed, true)) {
        flash_set('error', 'У вас нет доступа к этому разделу.');
        redirect(role_home($user['role']));
    }

    return $user;
}

function update_user_password(int $userId, string $newPassword): void
{
    $stmt = db()->prepare('UPDATE users SET password_hash = ?, must_change_password = 0 WHERE id = ?');
    $stmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $userId]);
}
