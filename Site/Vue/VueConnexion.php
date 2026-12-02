<form action="index.php?route=do-login" method="post">
        <fieldset>
            <legend>Connexion</legend>

            <p>
                <label for="identifiant">E-mail :</label><br>
                <input type="text" id="identifiant" name="identifiant" required>
            </p>

            <p>
                <label for="mot_de_passe">Mot de passe :</label><br>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            </p>

            <p>
                <input type="checkbox" id="souvenir" name="souvenir">
                <label for="souvenir">Se souvenir de moi</label>
            </p>

            <p>
                <button type="submit">Se connecter</button>
            </p>
        </fieldset>
    </form>