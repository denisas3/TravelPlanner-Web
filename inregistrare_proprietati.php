<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
$user = current_user();
$success = $error = '';
$edit = null;
$pdo = db_pdo();

if (!empty($_GET['edit'])) {
    if ($user['role'] === 'admin') {
        $stmt = $pdo->prepare('SELECT * FROM properties WHERE id = ?');
        $stmt->execute([(int)$_GET['edit']]);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM properties WHERE id = ? AND user_id = ?');
        $stmt->execute([(int)$_GET['edit'], $user['id']]);
    }
    $edit = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $property_name = trim($_POST['property_name'] ?? '');
    $judet = $_POST['judet'] ?? '';
    $localitate = trim($_POST['localitate'] ?? '');
    $type = $_POST['type'] ?? '';
    $rooms = (int)($_POST['rooms'] ?? 1);
    $price = (float)($_POST['price_per_night'] ?? 0);
    $image = trim($_POST['image'] ?? 'images/apartament.jpg');
    $description = trim($_POST['description'] ?? '');

    if ($property_name === '' || $judet === '' || $localitate === '' || $price <= 0) {
        $error = 'Completeaza campurile obligatorii.';
    } elseif (!empty($_POST['property_id'])) {
        if ($user['role'] === 'admin') {
            $stmt = $pdo->prepare('UPDATE properties SET property_name=?, judet=?, localitate=?, type=?, rooms=?, price_per_night=?, image=?, description=? WHERE id=?');
            $stmt->execute([$property_name, $judet, $localitate, $type, $rooms, $price, $image, $description, (int)$_POST['property_id']]);
        } else {
            $stmt = $pdo->prepare('UPDATE properties SET property_name=?, judet=?, localitate=?, type=?, rooms=?, price_per_night=?, image=?, description=?, status="pending" WHERE id=? AND user_id=?');
            $stmt->execute([$property_name, $judet, $localitate, $type, $rooms, $price, $image, $description, (int)$_POST['property_id'], $user['id']]);
        }
        $success = $user['role'] === 'admin' ? 'Proprietatea a fost modificata.' : 'Proprietatea a fost modificata si asteapta aprobarea adminului.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO properties(user_id, property_name, judet, localitate, type, rooms, price_per_night, image, status, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, "pending", ?)');
        $stmt->execute([$user['id'], $property_name, $judet, $localitate, $type, $rooms, $price, $image, $description]);
        $success = 'Proprietatea a fost adaugata si asteapta aprobarea adminului.';
    }
}
$stmt = $pdo->prepare('SELECT * FROM properties WHERE user_id = ? ORDER BY id DESC');
$stmt->execute([$user['id']]);
$properties = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="ro"><head><meta charset="UTF-8"><title>Add/Edit property</title><link rel="stylesheet" href="css/style-responsive.css"></head><body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main class="content">
<h2><?= $edit ? 'Edit property' : 'Add property' ?></h2>
<?php if ($error): ?><p style="color:red"><?= e($error) ?></p><?php endif; ?>
<?php if ($success): ?><p style="color:green"><?= e($success) ?></p><?php endif; ?>
<form method="post" class="styled-form">
<input type="hidden" name="property_id" value="<?= e($edit['id'] ?? '') ?>">
<label>Nume proprietate:</label><input type="text" name="property_name" value="<?= e($edit['property_name'] ?? '') ?>" required>
<label>Judet:</label><select name="judet" required>
<?php foreach(['Bucuresti','Cluj','Constanta','Brasov'] as $j): ?>
<option value="<?= e($j) ?>" <?= (($edit['judet'] ?? '') === $j) ? 'selected' : '' ?>><?= e($j) ?></option>
<?php endforeach; ?>
</select>
<label>Localitate:</label><input type="text" name="localitate" value="<?= e($edit['localitate'] ?? '') ?>" required>
<label>Tip proprietate:</label><select name="type">
<?php foreach(['hotel'=>'Hotel','apartment'=>'Apartament','villa'=>'Vila','guesthouse'=>'Pensiune'] as $val=>$label): ?>
<option value="<?= e($val) ?>" <?= (($edit['type'] ?? '') === $val) ? 'selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
</select>
<label>Numar camere:</label><input type="number" name="rooms" min="1" value="<?= e($edit['rooms'] ?? '1') ?>">
<label>Pret pe noapte:</label><input type="number" step="0.01" name="price_per_night" min="1" value="<?= e($edit['price_per_night'] ?? '150') ?>">
<label>Imagine:</label><select name="image">
<?php foreach(['images/apartament.jpg','images/apartament2.jpg','images/vila_cu_piscina.jpg','images/matrimonial.jpg','images/lux.jpg'] as $img): ?>
<option value="<?= e($img) ?>" <?= (($edit['image'] ?? '') === $img) ? 'selected' : '' ?>><?= e($img) ?></option>
<?php endforeach; ?>
</select>
<label>Descriere:</label><textarea name="description" rows="5"><?= e($edit['description'] ?? '') ?></textarea>
<input type="submit" value="Salveaza proprietatea">
</form>
<h3>Proprietatile mele</h3>
<table><tr><th>Nume</th><th>Judet</th><th>Localitate</th><th>Status</th><th>Actiune</th></tr>
<?php foreach($properties as $p): ?><tr><td><?= e($p['property_name']) ?></td><td><?= e($p['judet']) ?></td><td><?= e($p['localitate']) ?></td><td><?= e($p['status']) ?></td><td><a href="?edit=<?= e($p['id']) ?>">Edit</a> | <a onclick="return confirm('Stergi proprietatea?')" href="delete_property.php?id=<?= e($p['id']) ?>">Delete</a></td></tr><?php endforeach; ?>
</table>
</main></body></html>
