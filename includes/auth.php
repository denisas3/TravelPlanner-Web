<?php
require_once __DIR__ . '/config.php';

function current_user(): ?array {
    if (!empty($_SESSION['user_id'])) {
        $pdo = db_pdo();
        $stmt = $pdo->prepare('SELECT id, username, email, role, profile_file FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        return $user ?: null;
    }
    return login_from_remember_cookie();
}

function require_login(): void {
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

function require_role(string $role): void {
    $user = current_user();
    if (!$user || $user['role'] !== $role) {
        http_response_code(403);
        die('Acces interzis. Nu ai rolul necesar.');
    }
}

function create_remember_cookie(int $user_id): void {
    $selector = bin2hex(random_bytes(8));
    $token = bin2hex(random_bytes(32));
    $token_hash = hash('sha256', $token);
    $expires = date('Y-m-d H:i:s', time() + 60 * 60 * 24 * 30);

    $pdo = db_pdo();
    $stmt = $pdo->prepare('INSERT INTO remember_tokens(user_id, selector, token_hash, expires_at) VALUES (?, ?, ?, ?)');
    $stmt->execute([$user_id, $selector, $token_hash, $expires]);

    setcookie('remember_me', $selector . ':' . $token, time() + 60 * 60 * 24 * 30, '/', '', false, true);
}

function login_from_remember_cookie(): ?array {
    if (empty($_COOKIE['remember_me'])) return null;

    [$selector, $token] = array_pad(explode(':', $_COOKIE['remember_me'], 2), 2, null);
    if (!$selector || !$token) return null;

    $pdo = db_pdo();
    $stmt = $pdo->prepare('SELECT * FROM remember_tokens WHERE selector = ? AND expires_at > NOW()');
    $stmt->execute([$selector]);
    $row = $stmt->fetch();

    if ($row && hash_equals($row['token_hash'], hash('sha256', $token))) {
        $_SESSION['user_id'] = $row['user_id'];
        $stmt = $pdo->prepare('SELECT id, username, email, role, profile_file FROM users WHERE id = ?');
        $stmt->execute([$row['user_id']]);
        return $stmt->fetch() ?: null;
    }
    return null;
}

function clear_remember_cookie(): void {
    if (!empty($_COOKIE['remember_me'])) {
        $selector = explode(':', $_COOKIE['remember_me'])[0];
        $pdo = db_pdo();
        $stmt = $pdo->prepare('DELETE FROM remember_tokens WHERE selector = ?');
        $stmt->execute([$selector]);
    }
    setcookie('remember_me', '', time() - 3600, '/', '', false, true);
}
