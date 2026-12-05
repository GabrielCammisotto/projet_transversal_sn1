<?php
require_once 'config.php';

const PASSWORD_NO_UPPER = 1 << 0;
const PASSWORD_NO_NUM = 1 << 1;
const PASSWORD_NO_SPECIAL = 1 << 2;
const PASSWORD_TOO_SHORT = 1 << 3;

function validateEmail($email) {
	$i = 0;
	$foundAt = false;
	$foundDot = false;
	while ($i < strlen($email)) {
		if ($email[$i] == '@') {
			$foundAt = true;
		}
		if ($email[$i] == '.' && $foundAt == true) {
			$foundDot = true;
		}
		$i++;
	}
	return $foundDot && $foundAt;
}

function validatePassword($password) {
	$i = 0;
	$upper = false;
	$num = false;
	$special = false;
	$longEnough = strlen($password) >= 8;


	while ($i < strlen($password)) {
		if (ctype_upper($password[$i])) {
			$upper = true;
		} else if (is_numeric($password[$i])) {
			$num = true;
		} else if (preg_match('/[^a-zA-Z0-9]/', $password)) {
			$special = true;
		}
		$i++;
	}

	return (
		($upper ? 0 : PASSWORD_NO_UPPER) |
		($num ? 0 : PASSWORD_NO_NUM) |
		($special ? 0 : PASSWORD_NO_SPECIAL) |
		($longEnough? 0 : PASSWORD_TOO_SHORT)
	);
}

function passwordError($errors) {
		if ($errors & PASSWORD_NO_UPPER) {
			return "Majuscule requis";
		} else if ($errors & PASSWORD_NO_NUM) {
			return "Numero requis";
		} else if ($errors & PASSWORD_NO_SPECIAL) {
			return "Caractère special requis";
		} else if ($errors & PASSWORD_TOO_SHORT) {
			return "Mot de passe doit faire 8 char minimum";
		} else {
			return "Erreur inconnu";
		}
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$errors = 0;
    $email	= trim(htmlspecialchars($_POST["email"]));
    $mdp	= htmlspecialchars($_POST["password"]);

    if ($email == '' || $mdp == '') {
        $message = 'Veuillez remplir tous les champs.';
	} else if (validateEmail($email) == false) {
        $message = 'Email invalide';
	} else if (($errors = validatePassword($mdp)) != 0) {
		$message = passwordError($errors);
    } else {
        $stmt = $dbh->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $message = "Cette email est deja utilisé";
        } else {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $stmt = $dbh->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)');
            $stmt->execute([$email, $hash]);
            header('Location: connection.php');
            exit;
        }
    }
}
?>
<?php require("header.php"); ?>
<h1>Inscription</h1>
<?php if ($message) echo "<p>" . htmlspecialchars($message) . "</p>"; ?>
<form method="post">
    <input type="email" name="email" placeholder="e-mail" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <button type="submit">S'inscrire</button>
</form>
<p><a href="connection.php">Déjà un compte ? Se connecter</a></p>
