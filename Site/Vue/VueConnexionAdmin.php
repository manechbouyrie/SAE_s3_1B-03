<link rel="stylesheet" href="/CSS/connexion.css">
<main id="connexion" aria-labelledby="connexion-title">

    <form action="index.php?route=do-login-admin" method="post">
        <fieldset class="login-card">
            <legend class="login-title" id="connexion-title">Connexion</legend>
            <p class="login-intro">Connectez-vous pour accéder à votre compte admin.</p>

            <p class="login-field">
                <label for="identifiant">Id admin</label>
                <input
                    type="input"
                    class="login-input"
                    id="identifiant"
                    name="identifiant"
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
                    required
                >
            </p>

            <button type="submit" class="login-submit">Se connecter</button>
        </fieldset>
    </form>
</main>