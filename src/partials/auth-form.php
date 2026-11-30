<?php require __DIR__ . '/../header.php'; ?>
<main class="auth-wrap" lang="fr">
    <section class="auth-card">
        <h1><?= $isRegistration ? 'Inscription' : 'Se connecter' ?></h1>
        <form method="post" class="auth-form">
            <?php if ($message !== ''): ?>
                <p class="form-error" role="alert"><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>
            <label for="email">Adresse e-mail</label>
            <input id="email" type="email" name="email" autocomplete="username" required>
            <label for="password">Mot de passe</label>
            <input id="password" type="password" name="password"
                   autocomplete="<?= $isRegistration ? 'new-password' : 'current-password' ?>" required>
            <button class="game-action" type="submit"><?= $isRegistration ? "S’inscrire" : 'Se connecter' ?></button>
        </form>
        <p class="auth-switch">
            <?php if ($isRegistration): ?>
                Déjà un compte ? <a href="login.php">Se connecter</a>
            <?php else: ?>
                Pas encore de compte ? <a href="register.php">S’inscrire</a>
            <?php endif; ?>
        </p>
    </section>
</main>
<?php require __DIR__ . '/../footer.php'; ?>
