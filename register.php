<?php

require_once __DIR__ . '/includes/config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $role = 'user';

    if (
        $username === '' ||
        $email === '' ||
        strlen($password) < 6
    ) {

        $error =
            'Completeaza toate campurile. Parola trebuie sa aiba minim 6 caractere.';

    } else {

        try {

            $pdo = db_pdo();

            $stmt = $pdo->prepare(
                '
                INSERT INTO users
                (
                    username,
                    email,
                    password_hash,
                    role
                )
                VALUES (?, ?, ?, ?)
                '
            );

            $stmt->execute([
                $username,
                $email,
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                ),
                $role
            ]);

            $success =
                'Cont creat cu succes. Te poti autentifica.';

        } catch (PDOException $e) {

            $error =
                'Username sau email deja folosit.';
        }
    }
}

?>

<!DOCTYPE html>

<html lang="ro">

<head>

    <meta charset="UTF-8">

    <title>
        Cont nou
    </title>

    <link
        rel="stylesheet"
        href="css/style-responsive.css"
    >

</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="content">

    <h2>
        Register account
    </h2>

    <?php if ($error): ?>

        <p style="color:red">

            <?= e($error) ?>

        </p>

    <?php endif; ?>

    <?php if ($success): ?>

        <p style="color:green">

            <?= e($success) ?>

        </p>

    <?php endif; ?>

    <form
        method="post"
        class="styled-form"
    >

        <label>
            Username:
        </label>

        <input
            type="text"
            name="username"
            required
        >

        <label>
            Email:
        </label>

        <input
            type="email"
            name="email"
            required
        >

        <label>
            Parola:
        </label>

        <input
            type="password"
            name="password"
            required
        >

        <input
            type="submit"
            value="Creeaza cont"
        >

    </form>

</main>

</body>

</html>