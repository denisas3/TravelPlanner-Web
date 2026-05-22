<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_role('admin');

$pdo = db_pdo();
$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['review_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id <= 0) {
        $error = 'Review invalid.';
    } elseif ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?");
        $stmt->execute([$id]);
        $msg = 'Review-ul a fost aprobat.';
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE reviews SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$id]);
        $msg = 'Review-ul a fost respins.';
    } elseif ($action === 'remove') {
        $stmt = $pdo->prepare('DELETE FROM reviews WHERE id = ?');
        $stmt->execute([$id]);
        $msg = 'Review-ul nepotrivit a fost sters.';
    } else {
        $error = 'Actiune necunoscuta.';
    }
}

$stmt = $pdo->query("SELECT r.*, u.username, p.property_name
                     FROM reviews r
                     JOIN users u ON r.user_id = u.id
                     JOIN properties p ON r.property_id = p.id
                     ORDER BY FIELD(r.status, 'pending', 'approved', 'rejected'), r.created_at DESC");
$reviews = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Moderare review-uri</title>
    <link rel="stylesheet" href="css/style-responsive.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main class="content">
    <h2>Moderare review-uri</h2>
    <p>Aici adminul poate aproba, respinge sau sterge review-urile nepotrivite.</p>

    <?php if ($msg): ?><p style="color:green"><?= e($msg) ?></p><?php endif; ?>
    <?php if ($error): ?><p style="color:red"><?= e($error) ?></p><?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Proprietate</th>
            <th>Utilizator</th>
            <th>Rating</th>
            <th>Comentariu</th>
            <th>Status</th>
            <th>Actiuni admin</th>
        </tr>
        <?php foreach ($reviews as $r): ?>
            <tr>
                <td><?= e((string)$r['id']) ?></td>
                <td><?= e($r['property_name']) ?></td>
                <td><?= e($r['username']) ?></td>
                <td><?= e((string)$r['rating']) ?>/5</td>
                <td><?= e($r['comment']) ?></td>
                <td><b><?= e($r['status']) ?></b></td>
                <td>
                    <form method="post" style="display:inline">
                        <input type="hidden" name="review_id" value="<?= e((string)$r['id']) ?>">
                        <button type="submit" name="action" value="approve">Approve</button>
                    </form>
                    <form method="post" style="display:inline">
                        <input type="hidden" name="review_id" value="<?= e((string)$r['id']) ?>">
                        <button type="submit" name="action" value="reject">Reject</button>
                    </form>
                    <form method="post" style="display:inline" onsubmit="return confirm('Stergi definitiv acest review?')">
                        <input type="hidden" name="review_id" value="<?= e((string)$r['id']) ?>">
                        <button type="submit" name="action" value="remove">Remove</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php if (!$reviews): ?><p>Nu exista review-uri de moderat.</p><?php endif; ?>
</main>
</body>
</html>
