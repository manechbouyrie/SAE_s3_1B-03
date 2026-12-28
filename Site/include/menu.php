<?php
$orderby = $_GET['orderby'] ?? 'popularite';
$recherche = htmlspecialchars(is_string($_GET['recherche'] ?? null) ? $_GET['recherche'] : '', ENT_QUOTES, 'UTF-8');
$prixMin = (int) ($_GET['prix_min'] ?? 0);
$prixMax = (int) ($_GET['prix_max'] ?? 100);
$nouveauteCochee = isset($_GET['nouveaute']);
$soldesCoche = isset($_GET['soldes']);
$categorie = htmlspecialchars(is_string($_GET['categorie'] ?? null) ? $_GET['categorie'] : '', ENT_QUOTES, 'UTF-8');
?>


<link rel="stylesheet" href="CSS/menu.css">
<aside id="catalogue-sidebar" aria-label="Tri et filtres du catalogue">
  <form id="catalogue-filters-form" action="index.php" method="get">
  <input type="hidden" name="route" value="catalogue" />
  <?php if ($categorie !== '') : ?>
    <input type="hidden" name="categorie" value="<?= $categorie ?>" />
  <?php endif; ?>
    <div class="filter-group">
      <label for="sort-by">Trier par</label>
      <select id="sort-by" name="orderby">
        <option value="popularite" <?= $orderby === 'popularite' ? 'selected' : '' ?>>Popularité</option>
        <option value="prix_asc" <?= $orderby === 'prix_asc' ? 'selected' : '' ?>>Prix croissant</option>
        <option value="prix_desc" <?= $orderby === 'prix_desc' ? 'selected' : '' ?>>Prix décroissant</option>
        <option value="note_desc" <?= $orderby === 'note_desc' ? 'selected' : '' ?>>Meilleures notes</option>
        <option value="nouveaute" <?= $orderby === 'nouveaute' ? 'selected' : '' ?>>Nouveautés</option>
      </select>
    </div>

    <!-- Recherche par mot-clé -->
    <div class="filter-group">
      <label for="filter-recherche">Recherche</label>
      <input
        type="search"
        id="filter-recherche"
        name="recherche"
        placeholder="Nom, gamme, couleur.."
        value="<?= $recherche ?>"
      />
    </div>

    <fieldset class="filter-group">
  <legend>Prix</legend>
  <div class="dual-range" id="prix-dual-range" data-min="0" data-max="100" data-step="1">
    <div class="dual-range-track">
      <div class="dual-range-fill" id="prix-range-fill"></div>
    </div>
    <input
      type="range"
      id="prix-min"
      name="prix_min"
      min="0"
      max="100"
      step="1"
      value="<?= $prixMin ?>"
      aria-label="Prix minimum en euros"
    />
    <input
      type="range"
      id="prix-max"
      name="prix_max"
      min="0"
      max="100"
      step="1"
      value="<?= $prixMax ?>"
      aria-label="Prix maximum en euros"
    />
  </div>
  <div class="price-bounds">
    <span id="prix-min-valeur">0 €</span>
    <span id="prix-max-valeur">100 €</span>
  </div>
</fieldset>

    <!-- Sélections / Groupements -->
    <fieldset class="filter-group">
      <legend>Sélections</legend>
      <label>
        <input type="checkbox" name="nouveaute" value="nouveautes" <?= $nouveauteCochee ? 'checked' : '' ?> />
        Nouveautés
      </label>
      <label>
        <input type="checkbox" name="soldes" value="soldes" <?= $soldesCoche ? 'checked' : '' ?> />
        Soldes
      </label>
    </fieldset>

    <!-- Actions -->
    <div class="filter-actions">
      <button type="submit" class="filter-button" id="apply-filters-btn">Appliquer les filtres</button>
      <a href='index.php?route=catalogue' class="filter-button" id="reset-filters-btn">Réinitialiser</a>
    </div>
  </form>
</aside>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("catalogue-filters-form");
  const prixMinInput = document.getElementById("prix-min");
  const prixMaxInput = document.getElementById("prix-max");
  const prixMinLabel = document.getElementById("prix-min-valeur");
  const prixMaxLabel = document.getElementById("prix-max-valeur");
  const rangeFill = document.getElementById("prix-range-fill");
  const resetBtn = document.getElementById("reset-filters-btn");

  if (!form) return;

  function syncPriceSlider(changedSource) {
    if (!prixMinInput || !prixMaxInput) return;

    const minBound = Number(prixMinInput.min);
    const maxBound = Number(prixMinInput.max);
    let minVal = Number(prixMinInput.value);
    let maxVal = Number(prixMaxInput.value);

    // Empêche les deux curseurs de se croiser
    if (minVal > maxVal) {
      if (changedSource === "min") {
        maxVal = minVal;
        prixMaxInput.value = String(maxVal);
      } else {
        minVal = maxVal;
        prixMinInput.value = String(minVal);
      }
    }

    if (prixMinLabel) prixMinLabel.textContent = `${minVal} €`;
    if (prixMaxLabel) prixMaxLabel.textContent = `${maxVal} €`;

    // Met à jour la portion cyan active entre les deux curseurs
    if (rangeFill && maxBound > minBound) {
      const leftPercent = ((minVal - minBound) / (maxBound - minBound)) * 100;
      const rightPercent = ((maxVal - minBound) / (maxBound - minBound)) * 100;
      rangeFill.style.left = `${leftPercent}%`;
      rangeFill.style.width = `${Math.max(0, rightPercent - leftPercent)}%`;
    }
  }

  prixMinInput?.addEventListener("input", () => {
    syncPriceSlider("min");
    emitFilterChange();
  });

  prixMaxInput?.addEventListener("input", () => {
    syncPriceSlider("max");
    emitFilterChange();
  });


  function emitFilterChange() {
    window.dispatchEvent(
      new CustomEvent("spinova:filters-changed", { detail: getActiveFilters() })
    );
  }

  form.addEventListener("change", (event) => {
    if (event.target !== prixMinInput && event.target !== prixMaxInput) {
      emitFilterChange();
    }
  });

  resetBtn?.addEventListener("click", () => {
    form.reset();
    if (prixMinInput) prixMinInput.value = "0";
    if (prixMaxInput) prixMaxInput.value = "100";
    syncPriceSlider("reset");
    emitFilterChange();
  });
  syncPriceSlider("init");
});
</script>