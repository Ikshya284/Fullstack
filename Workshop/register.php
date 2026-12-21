<?php
require 'session_config.php';
require 'connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare('SELECT id FROM wp_users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO wp_users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Register - Lumen Learn</title>
	<link rel="stylesheet" href="add.css">
</head>

<body>
	<h1>Create an Account</h1>

	<?php if ($error): ?>
		<p class="form-error"><?= htmlspecialchars($error) ?></p>
	<?php endif; ?>

	<form method="post">
		<input type="text" name="username" placeholder="Username" autocomplete="off">
		<input type="password" name="password" placeholder="Password" autocomplete="new-password">
		<button type="submit">Register</button>

		<p class="back-link">
			Already have an account? <a href="login.php">Login</a>
		</p>
		<p class="back-link">
			<a href="index.php">← Back to Home</a>
		</p>
	</form>

	<p class="page-footer">&copy; 2026 Lumen Learn. All right reserved.</p>
</body>
</html>
