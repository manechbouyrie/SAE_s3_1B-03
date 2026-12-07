<link rel="stylesheet" href="/CSS/compte.css">
<main id="compte" aria-labelledby="compte-title">
  <?php if (!empty($_SESSION['changes_error'])): ?>
    <p class="changes-error" role="alert"><?= htmlspecialchars($_SESSION['changes_error'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php $_SESSION['changes_error'] = null; ?>
  <?php endif; ?>

  <h1 id="compte-title">Mon compte</h1>

  <section class="infos-compte compte-card" id="infos-compte" aria-label="Informations personnelles">
    <p class="info-item">
      <span class="info-label">Prénom</span>
      <span class="info-value" id="prenom"><?= htmlspecialchars($prenom ?? '', ENT_QUOTES, 'UTF-8') ?></span>
    </p>
    <p class="info-item">
      <span class="info-label">Nom</span>
      <span class="info-value" id="nom"><?= htmlspecialchars($nom ?? '', ENT_QUOTES, 'UTF-8') ?></span>
    </p>
    <p class="info-item">
      <span class="info-label">E-mail</span>
      <span class="info-value" id="email"><?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?></span>
    </p>
    <p class="info-item">
      <span class="info-label">Téléphone</span>
      <span class="info-value" id="telephone"><?= htmlspecialchars($telephone ?? '', ENT_QUOTES, 'UTF-8') ?></span>
    </p>
    <p class="info-item info-item--highlight">
      <span class="info-label">Points de fidélité</span>
      <span class="info-value" id="PtsFidelite"><?= htmlspecialchars((string)($ptsFidelite ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
    </p>
    <p class="info-item">
      <span class="info-label">Adresse</span>
      <span class="info-value" id="adresse"><?= htmlspecialchars($adresse ?? '', ENT_QUOTES, 'UTF-8') ?></span>
    </p>
    <p class="info-item">
      <span class="info-label">Code postal</span>
      <span class="info-value" id="codePostal"><?= htmlspecialchars($codePostal ?? '', ENT_QUOTES, 'UTF-8') ?></span>
    </p>
    <p class="info-item">
      <span class="info-label">Ville</span>
      <span class="info-value" id="ville"><?= htmlspecialchars($ville ?? '', ENT_QUOTES, 'UTF-8') ?></span>
    </p>
    <p class="info-item">
      <span class="info-label">Pays</span>
      <span class="info-value" id="pays"><?= htmlspecialchars($pays ?? '', ENT_QUOTES, 'UTF-8') ?></span>
    </p>
  </section>

  <div class="actions">
    <a class="compte-btn compte-btn--primary" href="index.php?route=panier">Aller au panier</a>
    <a class="compte-btn compte-btn--secondary" href="index.php?route=historique">Historique des commandes</a>
  </div>

  <form class="compte-card compte-form" id="formulaire-modif" action="index.php?route=do-modif-compte" method="POST">
    <h2 class="compte-card-title">Modifier le profil</h2>
    <label class="compte-field">
      <span>Prénom</span>
      <input class="compte-input" type="text" id="input-prenom" name="input-prenom" value="<?= htmlspecialchars($prenom ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
    </label>
    <label class="compte-field">
      <span>Nom</span>
      <input class="compte-input" type="text" id="input-nom" name="input-nom" value="<?= htmlspecialchars($nom ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
    </label>
    <label class="compte-field">
      <span>E-mail</span>
      <input class="compte-input" type="email" id="input-email" name="input-email" value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
    </label>
    <label class="compte-field">
      <span>Téléphone</span>
      <input class="compte-input" type="tel" id="input-telephone" name="input-telephone" value="<?= htmlspecialchars($telephone ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
    </label>
    <button class="compte-btn compte-btn--primary" type="submit">Modifier</button>
  </form>

  <form class="compte-card compte-form" id="fomulaire-modif-adresse" action="index.php?route=do-modif-adresse" method="POST">
    <h2 class="compte-card-title">Modifier l'adresse</h2>
    <label class="compte-field">
      <span>Adresse</span>
      <input class="compte-input" type="text" id="input-adresse" name="input-adresse" value="<?= htmlspecialchars($adresse ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
    </label>
    <label class="compte-field">
      <span>Code postal</span>
      <input class="compte-input" type="text" id="input-codePostal" name="input-codePostal" value="<?= htmlspecialchars($codePostal ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
    </label>
    <label class="compte-field">
      <span>Ville</span>
      <input class="compte-input" type="text" id="input-ville" name="input-ville" value="<?= htmlspecialchars($ville ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
    </label>
    <label class="compte-field">
      <span>Pays</span>
      <input class="compte-input" type="text" id="input-pays" name="input-pays" value="<?= htmlspecialchars($pays ?? '', ENT_QUOTES, 'UTF-8') ?>" required />
    </label>
    <button class="compte-btn compte-btn--primary" type="submit">Modifier</button>
  </form>

  <form class="compte-card compte-form" id="formulaire-modif-mdp" action="index.php?route=do-modif-mdp" method="POST">
    <h2 class="compte-card-title">Modifier le mot de passe</h2>
    <label class="compte-field">
      <span>Nouveau mot de passe</span>
      <input class="compte-input" type="password" id="input-mdp" name="input-mdp" required />
    </label>
    <label class="compte-field">
      <span>Confirmer le mot de passe</span>
      <input class="compte-input" type="password" id="input-confirm-mdp" name="input-confirm-mdp" required />
    </label>
    <button class="compte-btn compte-btn--primary" type="submit">Modifier</button>
  </form>

  <form class="compte-card compte-card--danger" id="formulaire-suppression" action="index.php?route=do-suppression-compte" method="POST">
    <div class="compte-danger-texte">
      <h2 class="compte-card-title">Supprimer le compte</h2>
      <p>Cette action est irréversible. Êtes-vous sûr de vouloir supprimer votre compte ?</p>
    </div>
    <button class="compte-btn compte-btn--danger" type="submit">Supprimer le compte</button>
  </form>

  <div class="modale" id="modale-suppression" role="dialog" aria-modal="true" aria-labelledby="modale-titre">
    <div class="modale-contenu">
      <h3 class="modale-titre" id="modale-titre">Confirmer la suppression</h3>
      <p class="modale-texte">Cette action est irréversible. Voulez-vous vraiment supprimer votre compte ?</p>
      <div class="modale-actions">
        <button class="compte-btn compte-btn--secondary" type="button" id="annuler-suppression">Annuler</button>
        <button class="compte-btn compte-btn--danger-solid" type="button" id="confirmer-suppression">Oui, supprimer</button>
      </div>
    </div>
  </div>
</main>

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
        modale.classList.add("is-open");
      }
    });

    btnAnnuler.addEventListener("click", () => {
      modale.classList.remove("is-open");
    });

    modale.addEventListener("click", (event) => {
      if (event.target === modale) {
        modale.classList.remove("is-open");
      }
    });

    btnConfirmer.addEventListener("click", () => {
      confirme = true;
      modale.classList.remove("is-open");
      form.submit();
    });
  });
</script>