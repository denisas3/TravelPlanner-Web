<?php

require_once __DIR__ . '/includes/auth.php';

require_login();

$u = current_user();
$pdo = db_pdo();

$id = (int)($_GET['id'] ?? 0);

if ($u['role'] === 'admin') {

    $stmt = $pdo->prepare(
        'DELETE FROM properties WHERE id = ?'
    );

    $stmt->execute([$id]);

} else {

    $stmt = $pdo->prepare(
        'DELETE FROM properties
         WHERE id = ?
         AND user_id = ?'
    );

    $stmt->execute([
        $id,
        $u['id']
    ]);
}

header('Location: manage_property.php');
exit;
?>