<?php
// Header account area: Login/Signup when logged out, profile icon + name when logged in.
// The page that includes this file must load session_config.php first.
?>
<span class="register">
	<?php if (isset($_SESSION['user_id'])): ?>
		<details class="profile">
			<summary class="profile-toggle" aria-label="Account menu">
				<i class="fa-solid fa-circle-user profile-icon"></i>
				<b class="profile-name"><?= htmlspecialchars($_SESSION['username']) ?></b>
				<i class="fa-solid fa-chevron-down profile-caret"></i>
			</summary>
			<div class="profile-menu">
				<p class="profile-hello">Signed in as<br><b><?= htmlspecialchars($_SESSION['username']) ?></b></p>
				<a href="add.php"><i class="fa-solid fa-plus"></i> Add resource</a>
				<a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
			</div>
		</details>
	<?php else: ?>
		<a href="login.php" class="login"><b>Login</b></a>
		<a href="register.php" class="signup-btn"><b>Signup</b></a>
	<?php endif; ?>
</span>
