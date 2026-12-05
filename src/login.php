<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$stmt = $dbh->prepare('SELECT * FROM users WHERE email = ?');
	$stmt->execute([$_POST['email']]);
	$user = $stmt->fetch(PDO::FETCH_ASSOC);

	if ($user && password_verify($_POST["password"], $user["password_hash"])) {
		$_SESSION["user_id"] = htmlspecialchars($user["id"]);
		$_SESSION['email'] = htmlspecialchars($user["email"]);
		header('Location: index.php');
		exit;
	}
	$erreur = 'email ou mot de passe incorrect.';
}

$isRegistration = false;
$message = $erreur ?? '';
require __DIR__ . '/partials/auth-form.php';
