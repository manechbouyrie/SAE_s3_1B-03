<?php if (!empty($error)): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form action="index.php?route=do-inscription" method="post">
        <fieldset>
            <legend>Inscription</legend>

            <p>
                <label for="nom">Nom :</label><br>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    value="<?= htmlspecialchars($oldInput['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </p>

            <p>
                <label for="prenom">Prénom :</label><br>
                <input
                    type="text"
                    id="prenom"
                    name="prenom"
                    value="<?= htmlspecialchars($oldInput['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </p>
            <p>
                <label for="email">Adresse e-mail :</label><br>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($oldInput['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </p>

            <p>
                <label for="numTelephone">Numéro de téléphone :</label><br>
                <input
                    type="tel"
                    id="numTelephone"
                    name="numTelephone"
                    value="<?= htmlspecialchars($oldInput['numTelephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </p>    

            <p>
                <label for="mot_de_passe">Mot de passe :</label><br>
                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    minlength="8"
                    required
                >
            </p>

            <p>
                <label for="confirmation_mot_de_passe">Confirmer le mot de passe :</label><br>
                <input
                    type="password"
                    id="confirmation_mot_de_passe"
                    name="confirmation_mot_de_passe"
                    minlength="8"
                    required
                >
            </p>

            <p>
                <label for="adresse">Adresse :</label><br>
                <input
                    type="text"
                    id="rue"
                    name="rue"
                    value="<?= htmlspecialchars($oldInput['rue'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
                <input
                    type="text"
                    id="ville"
                    name="ville"
                    value="<?= htmlspecialchars($oldInput['ville'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
                <input
                    type="text"
                    id="codePostal"
                    name="codePostal"
                    value="<?= htmlspecialchars($oldInput['codePostal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
                <input
                    type="text"
                    id="pays"
                    name="pays"
                    value="<?= htmlspecialchars($oldInput['pays'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
                <input
                    type="libelle"
                    id="libelle"
                    name="libelle"
                    value="<?= htmlspecialchars($oldInput['libelle'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </p>

            <p>
                <button type="submit">S'inscrire</button>
            </p>
        </fieldset>
    </form>

    <p>Déjà un compte ? <a href="index.php?route=connexion">Se connecter</a></p>