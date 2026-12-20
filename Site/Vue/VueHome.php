<link rel="stylesheet" href="CSS/home.css">
<script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>
<main id="contenu-principal">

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
      <figure aria-label="Modèle 3D de la toupie Autan">
        <model-viewer
          id="modele-autan"
          src="modeles3d/1.glb"
          alt="Modèle 3D de la toupie de combat Spinova Autan"
          camera-controls
          auto-rotate
          rotation-per-second="20deg"
          shadow-intensity="1"
        ></model-viewer>
        <figcaption>Faites glisser le modèle pour l’observer sous tous les angles.</figcaption>
      </figure>
    </div>
  </section>
</main>