<?php

require_once __DIR__ . '/includes/auth.php';

require_login();

$u = current_user();
$pdo = db_pdo();

$stmt = $pdo->prepare(
    'SELECT r.*, p.property_name, p.localitate, p.judet
     FROM reservations r
     JOIN properties p ON r.property_id = p.id
     WHERE r.user_id = ?
     ORDER BY r.created_at DESC'
);

$stmt->execute([$u['id']]);

?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <title>Rezervari</title>

    <link rel="stylesheet" href="css/style-responsive.css">
</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="content">

    <h2>Reserved holiday</h2>

    <table>

        <tr>
            <th>Proprietate</th>
            <th>Perioada</th>
            <th>Persoane</th>
            <th>Status</th>
        </tr>

        <?php foreach ($stmt as $r): ?>

            <tr>
                <td>
                    <?= e($r['property_name']) ?>
                    -
                    <?= e($r['localitate']) ?>
                </td>

                <td>
                    <?= e($r['start_date']) ?>
                    -
                    <?= e($r['end_date']) ?>
                </td>

                <td><?= e($r['persons']) ?></td>

                <td><?= e($r['status']) ?></td>
            </tr>

        <?php endforeach; ?>

    </table>

</main>

</body>

</html>