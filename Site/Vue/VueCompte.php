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
    <h3>Modifier l'adresse</h3>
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

  <form id="formulaire-suppression" action="index.php?route=do-suppression-compte" method="POST">
    <h3>Supprimer le compte</h3>
    <p>Cette action est irréversible. Êtes-vous sûr de vouloir supprimer votre compte ?</p>
    <button type="submit">Supprimer le compte</button>
  </form>

  <div id="modale-suppression" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 9999;">
  <div style="background: #ffffff; color: #111111; padding: 24px; border-radius: 8px; max-width: 400px; width: 90%;">
    <h4 style="margin-top: 0; color: #111111;">Confirmer la suppression</h4>
    <p style="color: #111111;">Cette action est irréversible. Voulez-vous vraiment supprimer votre compte ?</p>
    <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 16px;">
      <button type="button" id="annuler-suppression">Annuler</button>
      <button type="button" id="confirmer-suppression">Oui, supprimer</button>
    </div>
  </div>
  </div>
<main>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("formulaire-suppression");
    const modale = document.getElementById("modale-suppression");
    const btnAnnuler = document.getElementById("annuler-suppression");
    const btnConfirmer = document.getElementById("confirmer-suppression");

    if (!form || !modale || !btnAnnuler || !btnConfirmer) return;

    let confirme = false;

    form.addEventListener("submit", (event) => {
      if (!confirme) {
        event.preventDefault();
        modale.style.display = "flex";
      }
    });

    btnAnnuler.addEventListener("click", () => {
      modale.style.display = "none";
    });

    btnConfirmer.addEventListener("click", () => {
      confirme = true;
      modale.style.display = "none";
      form.submit();
    });
  });
</script>