<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = db_pdo();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT p.*, u.username FROM properties p JOIN users u ON p.user_id = u.id WHERE p.id = ? AND p.status = 'approved'");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) {
    die('Proprietatea nu exista sau nu este aprobata.');
}

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }

    $u = current_user();
    $form_type = $_POST['form_type'] ?? 'reservation';

    if ($form_type === 'review') {
        $rating = (int)($_POST['rating'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');

        if ($rating < 1 || $rating > 5 || $comment === '') {
            $error = 'Completeaza ratingul si comentariul.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO reviews(user_id, property_id, rating, comment, status) VALUES (?, ?, ?, ?, "pending")');
            $stmt->execute([$u['id'], $id, $rating, $comment]);
            $msg = 'Review-ul a fost trimis si asteapta moderarea adminului.';
        }
    } else {
        $start = $_POST['start_date'] ?? '';
        $end = $_POST['end_date'] ?? '';
        $persons = max(1, (int)($_POST['persons'] ?? 1));

        if ($start === '' || $end === '' || $end <= $start) {
            $error = 'Alege o perioada valida pentru rezervare.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO reservations(user_id, property_id, start_date, end_date, persons) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$u['id'], $id, $start, $end, $persons]);
            $msg = 'Rezervarea a fost salvata.';
        }
    }
}

$stmt = $pdo->prepare("SELECT r.*, u.username
                       FROM reviews r
                       JOIN users u ON r.user_id = u.id
                       WHERE r.property_id = ? AND r.status = 'approved'
                       ORDER BY r.created_at DESC");
$stmt->execute([$id]);
$reviews = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <title>Detalii vacanta</title>
  <link rel="stylesheet" href="css/style-responsive.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main class="content">
  <h2><?= e($p['property_name']) ?></h2>

  <?php if ($msg): ?><p style="color:green"><?= e($msg) ?></p><?php endif; ?>
  <?php if ($error): ?><p style="color:red"><?= e($error) ?></p><?php endif; ?>

  <img src="<?= e($p['image'] ?: 'images/apartament.jpg') ?>" style="max-width:500px;width:100%;border-radius:12px" alt="">
  <p><b>Locatie:</b> <?= e($p['localitate']) ?>, <?= e($p['judet']) ?></p>
  <p><b>Tip:</b> <?= e($p['type']) ?> | <b>Camere:</b> <?= e((string)$p['rooms']) ?></p>
  <p><b>Pret:</b> <?= e((string)$p['price_per_night']) ?> lei/noapte</p>
  <p><?= e($p['description'] ?? '') ?></p>

  <?php if (current_user()): ?>
    <h3>Reserve holiday</h3>
    <form method="post" class="styled-form">
      <input type="hidden" name="form_type" value="reservation">
      <label>Data inceput:</label>
      <input type="date" name="start_date" required>
      <label>Data final:</label>
      <input type="date" name="end_date" required>
      <label>Persoane:</label>
      <input type="number" name="persons" min="1" value="1" required>
      <input type="submit" value="Rezerva">
    </form>
  <?php else: ?>
    <p><a href="login.php">Login</a> pentru a rezerva aceasta vacanta.</p>
  <?php endif; ?>


  <h3>Review-uri aprobate</h3>
  <?php if ($reviews): ?>
    <?php foreach ($reviews as $r): ?>
      <div style="border:1px solid #ddd; padding:10px; margin:10px 0; border-radius:8px">
        <b><?= e($r['username']) ?></b> - <?= e((string)$r['rating']) ?>/5
        <p><?= e($r['comment']) ?></p>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p>Nu exista inca review-uri aprobate.</p>
  <?php endif; ?>

  <?php if (current_user()): ?>
    <h3>Adauga review</h3>
    <form method="post" class="styled-form">
      <input type="hidden" name="form_type" value="review">
      <label>Rating:</label>
      <select name="rating" required>
        <option value="5">5 - Excelent</option>
        <option value="4">4 - Bun</option>
        <option value="3">3 - Ok</option>
        <option value="2">2 - Slab</option>
        <option value="1">1 - Foarte slab</option>
      </select>
      <label>Comentariu:</label>
      <textarea name="comment" rows="4" required></textarea>
      <input type="submit" value="Trimite review spre moderare">
    </form>
  <?php else: ?>
    <p><a href="login.php">Login</a> pentru a adauga un review.</p>
  <?php endif; ?>

</main>
</body>
</html>
