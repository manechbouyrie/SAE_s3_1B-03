<link rel="stylesheet" href="/CSS/catalogue.css">
<link rel="stylesheet" href="/CSS/produit.css">
<script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>
<main id="fiche-produit">
  <a class="retour-catalogue" href="index.php?route=catalogue">← Retour au catalogue</a>

  <?php if ($produit === null) : ?>
    <p class="empty-catalogue">Produit introuvable.</p>
  <?php else : ?>
    <?php
      $nom = htmlspecialchars((string) $produit->getNom(), ENT_QUOTES, 'UTF-8');
      $prix = number_format((float) $produit->getPrix(), 2, ',', ' ');
      $categorie = htmlspecialchars((string) $produit->getNomCategorie(), ENT_QUOTES, 'UTF-8');
      $coloris = htmlspecialchars((string) $produit->getColoris(), ENT_QUOTES, 'UTF-8');
      $matiere = htmlspecialchars((string) $produit->getMatiere(), ENT_QUOTES, 'UTF-8');
      $description = htmlspecialchars((string) $produit->getCommentaire(), ENT_QUOTES, 'UTF-8');
      $note = htmlspecialchars((string) $produit->getNote(), ENT_QUOTES, 'UTF-8');
      $stock = (int) $produit->getStock();
      $enRupture = ($stock <= 0);
    ?>
    <article class="fiche">
      <div class="fiche-image">
        <figure class="figure-image" aria-label="Modèle 3D de <?= $nom ?>">
          <model-viewer
            src="modeles3d/<?= (int) $produit->getId() ?>.glb"
            poster="images/produits/<?= (int) $produit->getId() ?>.png"
            alt="Modèle 3D de <?= $nom ?>"
            camera-controls
            auto-rotate
            rotation-per-second="20deg"
            shadow-intensity="1"
          ></model-viewer>
          <figcaption>Faites glisser le modèle pour l'observer sous tous les angles.</figcaption>
        </figure>
      </div>

      <div class="fiche-infos">
        <p class="product-meta"><?= $categorie ?></p>
        <h1 class="product-title"><?= $nom ?></h1>
        <p class="product-price"><?= $prix ?> €</p>
        <?php if ($note !== '') : ?>
          <p class="product-rating">★ <?= $note ?></p>
        <?php endif; ?>
        <?php if ($description !== '') : ?>
          <p class="fiche-description"><?= $description ?></p>
        <?php endif; ?>
        <ul class="fiche-details">
          <?php if ($coloris !== '') : ?><li>Coloris : <?= $coloris ?></li><?php endif; ?>
          <?php if ($matiere !== '') : ?><li>Matière : <?= $matiere ?></li><?php endif; ?>
          <li><?= $enRupture ? 'Rupture de stock' : 'En stock : ' . $stock ?></li>
        </ul>

        <?php if ($enRupture) : ?>
          <button type="button" class="btn-add-cart disabled" disabled>Rupture de stock</button>
        <?php else : ?>
          <form action="index.php?route=do-ajouter-panier" method="POST">
            <input type="hidden" name="id_produit" value="<?= (int) $produit->getId() ?>">
            <button type="submit" class="btn-add-cart">Ajouter au panier</button>
          </form>
        <?php endif; ?>
      </div>
    </article>
  <?php endif; ?>
</main>