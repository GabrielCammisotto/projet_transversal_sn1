<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$stmt = $dbh->prepare('SELECT * FROM users WHERE email = ?');
	$stmt->execute([$_POST['email']]);
	$user = $stmt->fetch(PDO::FETCH_ASSOC);

	if ($user && password_verify($_POST["password"], $user["password_hash"])) {
		$stmt = $dbh->prepare('SELECT g.id, g.victory, g.round_state, w.word
			FROM games AS g LEFT JOIN words AS w ON w.id = g.word_id
			WHERE g.user_id = ? AND g.is_real = TRUE
			ORDER BY g.id DESC LIMIT 1');
		$stmt->execute([$user['id']]);
		$last = $stmt->fetch(PDO::FETCH_ASSOC);
		$sameGame = $last && ($_SESSION['game_id'] ?? null) == $last['id']
			&& ($_SESSION['user_id'] ?? null) == $user['id'];
		if (!$sameGame) {
			$_SESSION = [];
		}
		session_regenerate_id(true);
		$_SESSION["user_id"] = htmlspecialchars($user["id"]);
		$_SESSION['email'] = htmlspecialchars($user["email"]);
		if ($last && $last['victory'] === null &&
			($last['round_state'] !== null || $last['word'] !== null || ($sameGame && isset($_SESSION['word'])))) {
			$_SESSION['game_id'] = $last['id'];
			header('Location: play.php');
			exit;
		}
		header('Location: index.php');
		exit;
	}
	$erreur = 'email ou mot de passe incorrect.';
}

$isRegistration = false;
$message = $erreur ?? '';
require __DIR__ . '/partials/auth-form.php';
