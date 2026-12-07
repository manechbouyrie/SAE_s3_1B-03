<link rel="stylesheet" href="CSS/home.css">
<main id="contenu-principal">
  <?php if (!empty($_SESSION['changes_ok'])): ?>
        <p class="changes-ok" role="alert"><?= htmlspecialchars($_SESSION['changes_ok'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php $_SESSION['changes_ok'] = null; ?>
  <?php endif; ?>
  <?php if (!empty($_SESSION['changes_error'])): ?>
        <p class="changes-error" role="alert"><?= htmlspecialchars($_SESSION['changes_error'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php $_SESSION['changes_error'] = null; ?>
  <?php endif; ?>
  <div class="background-particles" aria-hidden="true">
    <span></span><span></span><span></span><span></span><span></span>
    <span></span><span></span><span></span><span></span><span></span>
  </div>
  <section class="hero">
    <div class="hero-texte">
      <h1>La toupie qui ne touche plus le sol.</h1>
      
      <p>
        Nos toupies de combat flottent au-dessus de leur socle magnétique. 
        <strong>Lance-la, elle tourne en l'air jusqu'à 3 min 40.</strong> 
        Conçues et assemblées à Toulouse.
      </p>
      
      <div class="hero-actions">
        <a id="btn-catalogue" href="index.php?route=catalogue"><span>Voir le catalogue</span></a>
        <button type="button" id="btn-autan"><span>Découvrir Autan</span></button>
      </div>
    </div>

    <div class="hero-visuel">
      <figure>
        <img 
          src="images/toupie-autan-levitation.png" 
          alt="Toupie de combat Spinova Autan en lévitation magnétique à 12 millimètres au-dessus de son socle"
        >
        <figcaption>
          <strong>12 mm</strong> de vide sous la pointe
        </figcaption>
      </figure>
    </div>
  </section>
</main>