<?php
require_once 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email	= trim($_POST['email']);
    $mdp	= $_POST['mot_de_passe'];

    if ($email == '' || $mdp == '') {
        $message = 'Veuillez remplir tous les champs.';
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
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
    <button type="submit">S'inscrire</button>
</form>
<p><a href="connection.php">Déjà un compte ? Se connecter</a></p>
