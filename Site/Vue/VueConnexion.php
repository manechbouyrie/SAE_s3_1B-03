<link rel="stylesheet" href="/CSS/connexion.css">
<main id="connexion" aria-labelledby="connexion-title">
    <?php if (!empty($_SESSION['changes_ok'])): ?>
        <p class="changes-ok" role="alert"><?= htmlspecialchars($_SESSION['changes_ok'], ENT_QUOTES, 'UTF-8') ?></p>
        $_SESSION['changes_ok'] = null;
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <p class="login-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php $_SESSION['error'] = null; ?>
    <?php endif; ?>

    <form action="index.php?route=do-login" method="post">
        <fieldset class="login-card">
            <legend class="login-title" id="connexion-title">Connexion</legend>
            <p class="login-intro">Connectez-vous pour accéder à votre compte.</p>

            <p class="login-field">
                <label for="identifiant">Adresse e-mail</label>
                <input
                    type="email"
                    class="login-input"
                    id="identifiant"
                    name="identifiant"
                    autocomplete="username"
                    value="<?= htmlspecialchars((string) $rememberedUser, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </p>

            <p class="login-field">
                <label for="mot_de_passe">Mot de passe</label>
                <input
                    type="password"
                    class="login-input"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    autocomplete="current-password"
                    required
                >
            </p>

            <p class="login-remember">
                <input
                    type="checkbox"
                    id="souvenir"
                    name="souvenir"
                    value="1"
                    <?= $rememberedUser !== '' ? 'checked' : '' ?>
                >
                <label for="souvenir">Se souvenir de moi</label>
            </p>

            <button type="submit" class="login-submit">Se connecter</button>
        </fieldset>
    </form>

    <p class="login-footer">Pas encore de compte ? <a href="index.php?route=inscription">Créer un compte</a></p>
</main>