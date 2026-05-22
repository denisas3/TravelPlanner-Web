<?php

require_once __DIR__ . '/includes/auth.php';

require_login();

$u = current_user();
$pdo = db_pdo();

$stmt =
    $u['role'] === 'admin'
        ? $pdo->query(
            'SELECT p.*, u.username
             FROM properties p
             JOIN users u ON p.user_id = u.id
             ORDER BY p.id DESC'
        )
        : $pdo->prepare(
            'SELECT p.*, u.username
             FROM properties p
             JOIN users u ON p.user_id = u.id
             WHERE p.user_id = ?
             ORDER BY p.id DESC'
        );

if ($u['role'] !== 'admin') {
    $stmt->execute([$u['id']]);
}

$properties = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <title>Manage property</title>

    <link rel="stylesheet" href="css/style-responsive.css">
</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="content">

    <h2>Manage property</h2>

    <p>
        <a class="btn" href="inregistrare_proprietati.php">
            Add property
        </a>
    </p>

    <table>

        <tr>
            <th>Nume</th>
            <th>Locatie</th>
            <th>Pret</th>
            <th>Status</th>
            <th>Actiuni</th>
        </tr>

        <?php foreach ($properties as $p): ?>

            <tr>

                <td>
                    <?= e($p['property_name']) ?>
                </td>

                <td>
                    <?= e($p['localitate']) ?>,
                    <?= e($p['judet']) ?>
                </td>

                <td>
                    <?= e($p['price_per_night']) ?>
                </td>

                <td>
                    <?= e($p['status']) ?>
                </td>

                <td>

                    <a href="inregistrare_proprietati.php?edit=<?= e($p['id']) ?>">
                        Edit property
                    </a>

                    |

                    <a
                        onclick="return confirm('Stergi proprietatea?')"
                        href="delete_property.php?id=<?= e($p['id']) ?>"
                    >
                        Delete property
                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

</main>

</body>

</html>