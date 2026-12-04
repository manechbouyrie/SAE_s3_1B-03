<h1>Mon compte</h1>

  <div class="infos-compte" id="infos-compte">
    <p><strong>Prénom :</strong> <span id="prenom"><?= htmlspecialchars($prenom) ?></span></p>
    <p><strong>Nom :</strong> <span id="nom"><?= htmlspecialchars($nom) ?></span></p>
    <p><strong>E-mail :</strong> <span id="email"><?= htmlspecialchars($email) ?></span></p>
    <p><strong>Téléphone :</strong> <span id="telephone"><?= htmlspecialchars($telephone) ?></span></p>
    <p><strong>Point de fidélité : </strong> <span id="adresse"><?= htmlspecialchars($ptsFidelite) ?></span></p>
    <p><strong>Adresse :</strong> <span id="adresse"><?= htmlspecialchars($ptsFidelite) ?></span></p>
  </div>

  <div class="actions">
    <button type="button" onclick="window.location.href='panier.html'">Aller au panier</button>
    <button type="button" onclick="window.location.href='historique.html'">Historique des commandes</button>
    <button type="button" id="btn-modifier">Modifier le profil</button>
  </div>

  <form id="formulaire-modif">
    <label>Prénom <input type="text" id="input-prenom" required /></label>
    <label>Nom <input type="text" id="input-nom" required /></label>
    <label>E-mail <input type="email" id="input-email" required /></label>
    <label>Téléphone <input type="tel" id="input-telephone" required /></label>
    <label>Adresse <input type="text" id="input-adresse" required /></label>
    <br />
    <button type="submit">Enregistrer</button>
    <button type="button" id="btn-annuler">Annuler</button>
  </form>