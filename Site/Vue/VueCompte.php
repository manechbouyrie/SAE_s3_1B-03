<link rel="stylesheet" href="/CSS/compte.css">
<main id="compte" aria-labelledby="compte-title">
<?php if (!empty($_SESSION['changes_error'])): ?>
        <p class="changes-error" role="alert"><?= htmlspecialchars($_SESSION['changes_error'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

<h1>Mon compte</h1>

  <div class="infos-compte" id="infos-compte">
    <p><strong>Prénom :</strong> <span id="prenom"><?= htmlspecialchars($prenom) ?></span></p>
    <p><strong>Nom :</strong> <span id="nom"><?= htmlspecialchars($nom) ?></span></p>
    <p><strong>E-mail :</strong> <span id="email"><?= htmlspecialchars($email) ?></span></p>
    <p><strong>Téléphone :</strong> <span id="telephone"><?= htmlspecialchars($telephone) ?></span></p>
    <p><strong>Point de fidélité : </strong> <span id="PtsFidelite"><?= htmlspecialchars($ptsFidelite) ?></span></p>
    <p><strong>Adresse :</strong> <span id="adresse"><?= htmlspecialchars($ptsFidelite) ?></span></p>
  </div>

  <div class="actions">
    <button type="button" onclick="window.location.href='panier.html'">Aller au panier</button>
    <button type="button" onclick="window.location.href='historique.html'">Historique des commandes</button>
    <button type="button" id="btn-modifier">Modifier le profil</button>
  </div>

  <form id="formulaire-modif" action="index.php?route=do-modif-compte" method="POST">
    <label>Prénom <input type="text" id="input-prenom" name="input-prenom" required /></label>
    <label>Nom <input type="text" id="input-nom" name="input-nom" required /></label>
    <label>E-mail <input type="email" id="input-email" name="input-email" required /></label>
    <label>Téléphone <input type="tel" id="input-telephone" name="input-telephone" required /></label>
    <br />
    <button type="submit">Enregistrer</button>
    <button type="button" id="btn-annuler">Annuler</button>
  </form>

  <form id='formulaire-modif-mdp' action="index.php?route=do-modif-mdp" method="POST">
    <label>Mot de passe <input type="password" id="input-mdp" name="input-mdp" required /></label>
    <label>Confirmer le mot de passe <input type="password" id="input-confirm-mdp" name="input-confirm-mdp" required /></label>
    <br />
    <button type="submit">Enregistrer</button>
    <button type="button" id="btn-annuler-mdp">Annuler</button>
  </form>
<main>