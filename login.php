<?php
require_once __DIR__ . '/includes/auth.php';

if (empty($_SESSION['captcha_answer'])) {
    $a = random_int(1, 9);
    $b = random_int(1, 9);
    $_SESSION['captcha_question'] = "$a + $b";
    $_SESSION['captcha_answer'] = $a + $b;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $captcha = (int)($_POST['captcha'] ?? 0);

    $sqlite = db_sqlite();

    if ($captcha !== (int)$_SESSION['captcha_answer']) {
        $error = 'Captcha gresit.';

        $sqlite->prepare('INSERT INTO login_logs(username, success, created_at) VALUES (?, 0, ?)')
               ->execute([$username, date('Y-m-d H:i:s')]);

    } else {
        $conn = db_mysqli();

        $stmt = $conn->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if (!empty($_POST['remember'])) {
                create_remember_cookie((int)$user['id']);
            }

            $sqlite->prepare('INSERT INTO login_logs(username, success, created_at) VALUES (?, 1, ?)')
                   ->execute([$username, date('Y-m-d H:i:s')]);

            unset($_SESSION['captcha_answer'], $_SESSION['captcha_question']);

            header('Location: index.php');
            exit;

        } else {
            $error = 'Utilizator sau parola gresita.';

            $sqlite->prepare('INSERT INTO login_logs(username, success, created_at) VALUES (?, 0, ?)')
                   ->execute([$username, date('Y-m-d H:i:s')]);
        }
    }

    $a = random_int(1, 9);
    $b = random_int(1, 9);
    $_SESSION['captcha_question'] = "$a + $b";
    $_SESSION['captcha_answer'] = $a + $b;
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/style-responsive.css">
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="content">
    <h2>Autentificare</h2>

    <?php if ($error): ?>
        <p style="color:red"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post" class="styled-form">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Parola:</label>
        <input type="password" name="password" required>

        <label>Captcha: cat face <?= e($_SESSION['captcha_question']) ?>?</label>
        <input type="number" name="captcha" required>

        <label>
            <input type="checkbox" name="remember" value="1"> Remember me
        </label>

        <input type="submit" value="Login">
    </form>

    <p>Cont demo: <b>andra</b> / <b>parola123</b></p>
</main>

</body>
</html>