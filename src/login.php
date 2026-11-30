<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$stmt = $dbh->prepare('SELECT * FROM users WHERE email = ?');
	$stmt->execute([$_POST['email']]);
	$user = $stmt->fetch(PDO::FETCH_ASSOC);

	if ($user && password_verify($_POST["password"], $user["password_hash"])) {
		$_SESSION["user_id"] = $user["id"];
		$_SESSION['pseudo'] = $user["email"];
		header('Location: index.php');
		exit;
	}
	$erreur = 'email ou mot de passe incorrect.';
}
?>
<?php include("header.php") ?>
<main class="container auth-wrap">
	<section class="auth-card">
		<h1 class="auth-title">Se connecter</h1>
		<form class="auth-form" method="post">
			<?php if (isset($erreur)) echo "<p class='form-error'>" . htmlspecialchars($erreur) . "</p>"; ?>
			<div class="form-field">
				<label class="form-label" for="email">email</label>
				<input class="form-input" id="email" type="email" name="email" placeholder="email@example.com" required>
			</div>
			<div class="form-field">
				<label class="form-label" for="password">Password</label>
				<input class="form-input" id="password" type="password" name="password" placeholder="password" required>
			</div>
			<button class="btn btn-primary btn-block" type="submit">Se connecter</button>
		</form>
	</section>
</main>
</body>
</html>
