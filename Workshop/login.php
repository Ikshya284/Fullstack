
<?php
require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // find the user
    $stmt = $pdo->prepare('SELECT * FROM wp_users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Lumen Learn</title>
    <link rel="stylesheet" href="add.css">
</head>

<body>

    <h1>Login</h1>

    <form method="post">

        <input type="text" name="username" placeholder="Username" autocomplete="off">

        <input type="password" name="password" placeholder="Password" autocomplete="off">

        <button type="submit">Login</button>

        <?php if ($error): ?>
            <p class="form-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <p class="back-link">
            New here? <a href="register.php">Create an account</a>
        </p>

        <p class="back-link">
            <a href="index.php">← Back to Home</a>
        </p>

    </form>

    <p class="page-footer">
        &copy; 2026 Lumen Learn. All right reserved.
    </p>

</body>
</html>
