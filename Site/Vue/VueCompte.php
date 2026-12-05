<link rel="stylesheet" href="/CSS/compte.css">
<main id="compte" aria-labelledby="compte-title">
<?php if (!empty($_SESSION['changes_error'])): ?>
        <p class="changes-error" role="alert"><?= htmlspecialchars($_SESSION['changes_error'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php $_SESSION['changes_error'] = null; ?>
    <?php endif; ?>

<h1>Mon compte</h1>

  <div class="infos-compte" id="infos-compte">
    <p><strong>Prénom :</strong> <span id="prenom"><?= htmlspecialchars($prenom) ?></span></p>
    <p><strong>Nom :</strong> <span id="nom"><?= htmlspecialchars($nom) ?></span></p>
    <p><strong>E-mail :</strong> <span id="email"><?= htmlspecialchars($email) ?></span></p>
    <p><strong>Téléphone :</strong> <span id="telephone"><?= htmlspecialchars($telephone) ?></span></p>
    <p><strong>Point de fidélité : </strong> <span id="PtsFidelite"><?= htmlspecialchars($ptsFidelite) ?></span></p>
    <p><strong>Adresse :</strong> <span id="adresse"><?= htmlspecialchars($adresse) ?></span></p>
    <p><strong>Code postal :</strong> <span id="codePostal"><?= htmlspecialchars($codePostal) ?></span></p>
    <p><strong>Ville :</strong> <span id="ville"><?= htmlspecialchars($ville) ?></span></p>
    <p><strong>Pays :</strong> <span id="pays"><?= htmlspecialchars($pays) ?></span></p>
  </div>

  <div class="actions">
    <button type="button" onclick="window.location.href='index.php?route=panier'">Aller au panier</button>
    <button type="button" onclick="window.location.href='index.php?route=historique'">Historique des commandes</button>
  </div>

  <form id="formulaire-modif" action="index.php?route=do-modif-compte" method="POST">
    <h2>Modifier le profil</h2>
    <label>Prénom <input type="text" id="input-prenom" name="input-prenom" required /></label>
    <label>Nom <input type="text" id="input-nom" name="input-nom" required /></label>
    <label>E-mail <input type="email" id="input-email" name="input-email" required /></label>
    <label>Téléphone <input type="tel" id="input-telephone" name="input-telephone" required /></label>
    <br />
    <button type="submit">Enregistrer</button>
    <button type="button" id="btn-annuler">Annuler</button>
  </form>

  <form id="fomulaire-modif-adresse" action="index.php?route=do-modif-adresse" method="POST">
    <h2>Modifier l'adresse</h2>
    <label>Adresse <input type="text" id="input-adresse" name="input-adresse" required /></label>
    <label>Code postal <input type="text" id="input-codePostal" name="input-codePostal" required /></label>
    <label>Ville <input type="text" id="input-ville" name="input-ville" required /></label>
    <label>Pays <input type="text" id="input-pays" name="input-pays" required /></label>
    <br />
    <button type="submit">Enregistrer</button>
    <button type="button" id="btn-annuler-adresse">Annuler</button>
  </form>

  <form id='formulaire-modif-mdp' action="index.php?route=do-modif-mdp" method="POST">
    <h3>Modifier le mot de passe</h3>
    <label>Mot de passe <input type="password" id="input-mdp" name="input-mdp" required /></label>
    <label>Confirmer le mot de passe <input type="password" id="input-confirm-mdp" name="input-confirm-mdp" required /></label>
    <br />
    <button type="submit">Enregistrer</button>
    <button type="button" id="btn-annuler-mdp">Annuler</button>
  </form>
<main>