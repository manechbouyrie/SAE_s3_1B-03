<link rel="stylesheet" href="CSS/inscription.css">
<main id="inscription" aria-labelledby="inscription-title">
    <?php if (!empty($error)): ?>
        <p class="registration-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form action="index.php?route=do-inscription" method="post">
        <fieldset class="registration-card">
            <legend class="registration-title" id="inscription-title">Inscription</legend>
            <p class="registration-intro">Créez votre compte pour profiter de Spinova.</p>

            <p class="registration-field">
                <label for="nom">Nom</label>
                <input
                    type="text"
                    class="registration-input"
                    id="nom"
                    name="nom"
                    autocomplete="family-name"
                    value="<?= htmlspecialchars($oldInput['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </p>

            <p class="registration-field">
                <label for="prenom">Prénom</label>
                <input
                    type="text"
                    class="registration-input"
                    id="prenom"
                    name="prenom"
                    autocomplete="given-name"
                    value="<?= htmlspecialchars($oldInput['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </p>
            <p class="registration-field">
                <label for="email">Adresse e-mail</label>
                <input
                    type="email"
                    class="registration-input"
                    id="email"
                    name="email"
                    autocomplete="email"
                    value="<?= htmlspecialchars($oldInput['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </p>

            <p class="registration-field">
                <label for="numTelephone">Numéro de téléphone</label>
                <input
                    type="tel"
                    class="registration-input"
                    id="numTelephone"
                    name="numTelephone"
                    autocomplete="tel"
                    value="<?= htmlspecialchars($oldInput['numTelephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </p>    

            <p class="registration-field">
                <label for="mot_de_passe">Mot de passe</label>
                <input
                    type="password"
                    class="registration-input"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >
            </p>

            <p class="registration-field">
                <label for="confirmation_mot_de_passe">Confirmer le mot de passe</label>
                <input
                    type="password"
                    class="registration-input"
                    id="confirmation_mot_de_passe"
                    name="confirmation_mot_de_passe"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >
            </p>

            <fieldset class="address-fields">
                <legend>Adresse <span>(facultatif)</span></legend>
                <p class="address-note">Ces informations vous permettront de renseigner votre adresse de livraison.</p>
                <div class="address-grid">
                    <div class="address-field address-field--wide">
                        <label for="rue">Adresse (numéro et voie)</label>
                        <input
                            type="text"
                            class="registration-input"
                            id="rue"
                            name="rue"
                            autocomplete="address-line1"
                            placeholder="Ex. 12 rue des Lilas"
                            value="<?= htmlspecialchars($oldInput['rue'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </div>
                    <div class="address-field">
                        <label for="codePostal">Code postal</label>
                        <input
                            type="text"
                            class="registration-input"
                            id="codePostal"
                            name="codePostal"
                            inputmode="numeric"
                            autocomplete="postal-code"
                            placeholder="Ex. 75001"
                            value="<?= htmlspecialchars($oldInput['codePostal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </div>
                    <div class="address-field">
                        <label for="ville">Ville</label>
                        <input
                            type="text"
                            class="registration-input"
                            id="ville"
                            name="ville"
                            autocomplete="address-level2"
                            placeholder="Ex. Paris"
                            value="<?= htmlspecialchars($oldInput['ville'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </div>
                    <div class="address-field address-field--wide">
                        <label for="pays">Pays</label>
                        <input
                            type="text"
                            class="registration-input"
                            id="pays"
                            name="pays"
                            autocomplete="country-name"
                            placeholder="Ex. France"
                            value="<?= htmlspecialchars($oldInput['pays'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </div>
                </div>
            </fieldset>

            <button type="submit" class="registration-submit" name="create-button">S'inscrire</button>
        </fieldset>
    </form>

    <p class="registration-footer">Déjà un compte ? <a href="index.php?route=connexion">Se connecter</a></p>
</main>