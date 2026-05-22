<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_role('admin');

$pdo = db_pdo();
$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['property_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id <= 0) {
        $error = 'Proprietate invalida.';
    } elseif ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE properties SET status = 'approved' WHERE id = ?");
        $stmt->execute([$id]);
        $msg = 'Proprietatea a fost aprobata.';
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE properties SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$id]);
        $msg = 'Proprietatea a fost respinsa.';
    } elseif ($action === 'remove') {
        $stmt = $pdo->prepare('DELETE FROM properties WHERE id = ?');
        $stmt->execute([$id]);
        $msg = 'Proprietatea nepotrivita a fost eliminata.';
    } else {
        $error = 'Actiune necunoscuta.';
    }
}

$stmt = $pdo->query("SELECT p.*, u.username, u.email
                     FROM properties p
                     JOIN users u ON p.user_id = u.id
                     ORDER BY FIELD(p.status, 'pending', 'approved', 'rejected'), p.created_at DESC");
$properties = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Administrare proprietati</title>
    <link rel="stylesheet" href="css/style-responsive.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main class="content">
    <h2>Administrare proprietati</h2>
    <p>Aici adminul poate aproba, respinge sau elimina proprietatile nepotrivite.</p>

    <?php if ($msg): ?><p style="color:green"><?= e($msg) ?></p><?php endif; ?>
    <?php if ($error): ?><p style="color:red"><?= e($error) ?></p><?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Proprietate</th>
            <th>Proprietar</th>
            <th>Locatie</th>
            <th>Pret</th>
            <th>Status</th>
            <th>Actiuni admin</th>
        </tr>
        <?php foreach ($properties as $p): ?>
            <tr>
                <td><?= e((string)$p['id']) ?></td>
                <td>
                    <b><?= e($p['property_name']) ?></b><br>
                    <small><?= e($p['description'] ?? '') ?></small>
                </td>
                <td><?= e($p['username']) ?><br><small><?= e($p['email']) ?></small></td>
                <td><?= e($p['localitate']) ?>, <?= e($p['judet']) ?></td>
                <td><?= e((string)$p['price_per_night']) ?> lei</td>
                <td><b><?= e($p['status']) ?></b></td>
                <td>
                    <form method="post" style="display:inline">
                        <input type="hidden" name="property_id" value="<?= e((string)$p['id']) ?>">
                        <button type="submit" name="action" value="approve">Approve</button>
                    </form>
                    <form method="post" style="display:inline">
                        <input type="hidden" name="property_id" value="<?= e((string)$p['id']) ?>">
                        <button type="submit" name="action" value="reject">Reject</button>
                    </form>
                    <form method="post" style="display:inline" onsubmit="return confirm('Elimini definitiv aceasta proprietate?')">
                        <input type="hidden" name="property_id" value="<?= e((string)$p['id']) ?>">
                        <button type="submit" name="action" value="remove">Remove inappropriate</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php if (!$properties): ?><p>Nu exista proprietati in sistem.</p><?php endif; ?>
</main>
</body>
</html>
