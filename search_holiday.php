<?php
require_once __DIR__ . '/includes/auth.php';

$pdo = db_pdo();

$where = ["status='approved'"];
$params = [];

// Search dupa nume / descriere / localitate
if (!empty($_GET['q'])) {
    $where[] = '(property_name LIKE ? OR description LIKE ? OR localitate LIKE ?)';

    $like = '%' . $_GET['q'] . '%';

    $params = array_merge(
        $params,
        [$like, $like, $like]
    );
}

// Filtru judet
if (!empty($_GET['judet'])) {
    $where[] = 'judet=?';
    $params[] = $_GET['judet'];
}

// Filtru tip
if (!empty($_GET['type'])) {
    $where[] = 'type=?';
    $params[] = $_GET['type'];
}

// Filtru pret
if (!empty($_GET['max_price'])) {
    $where[] = 'price_per_night<=?';
    $params[] = (float) $_GET['max_price'];
}

$sql =
    'SELECT * FROM properties
     WHERE ' . implode(' AND ', $where) . '
     ORDER BY created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$properties = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <title>Search holiday</title>

    <link rel="stylesheet" href="css/style-responsive.css">
</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="content">

    <h2>Search holiday / Filter holiday</h2>

    <form method="get" class="styled-form filter-form">

        <label>Cauta dupa nume/localitate:</label>

        <input
            name="q"
            value="<?= e($_GET['q'] ?? '') ?>"
        >

        <label>Judet:</label>

        <select name="judet">

            <option value="">Toate</option>

            <?php foreach (['Bucuresti', 'Cluj', 'Constanta', 'Brasov'] as $j): ?>

                <option
                    value="<?= e($j) ?>"
                    <?= ($_GET['judet'] ?? '') === $j ? 'selected' : '' ?>
                >
                    <?= e($j) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label>Tip:</label>

        <select name="type">

            <option value="">Toate</option>

            <?php foreach (
                [
                    'hotel' => 'Hotel',
                    'apartment' => 'Apartament',
                    'villa' => 'Vila',
                    'guesthouse' => 'Pensiune'
                ]
                as $v => $l
            ): ?>

                <option
                    value="<?= e($v) ?>"
                    <?= ($_GET['type'] ?? '') === $v ? 'selected' : '' ?>
                >
                    <?= e($l) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label>Pret maxim/noapte:</label>

        <input
            type="number"
            name="max_price"
            value="<?= e($_GET['max_price'] ?? '') ?>"
        >

        <input
            type="submit"
            value="Filtreaza"
        >

    </form>

    <section class="cards-container">

        <?php foreach ($properties as $p): ?>

            <article class="card">

                <img
                    src="<?= e($p['image'] ?: 'images/apartament.jpg') ?>"
                    alt=""
                    style="
                        width:100%;
                        height:150px;
                        object-fit:cover;
                        border-radius:10px
                    "
                >

                <h3>
                    <?= e($p['property_name']) ?>
                </h3>

                <p>
                    <?= e($p['localitate']) ?>,
                    <?= e($p['judet']) ?>
                </p>

                <p>
                    <?= e($p['price_per_night']) ?>
                    lei/noapte
                </p>

                <a
                    class="btn"
                    href="holiday_details.php?id=<?= e($p['id']) ?>"
                >
                    View holiday details
                </a>

            </article>

        <?php endforeach; ?>

    </section>

    <?php if (!$properties): ?>

        <p>
            Nu exista rezultate pentru filtrul ales.
        </p>

    <?php endif; ?>

</main>

</body>

</html>