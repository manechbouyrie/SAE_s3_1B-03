<link rel="stylesheet" href="/CSS/commande.css">
<main id="commande" aria-labelledby="commande-title">
    <h1 id="commande-title">Récapitulatif de ma commande</h1>
    <?php if (!empty($_SESSION['changes_ok'])): ?>
        <p class="changes-ok" role="alert"><?= htmlspecialchars($_SESSION['changes_ok'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php $_SESSION['changes_ok'] = null; ?>
    <?php endif; ?>
    <?php if (!empty($_SESSION['changes_error'])): ?>
        <p class="changes-error" role="alert"><?= htmlspecialchars($_SESSION['changes_error'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php $_SESSION['changes_error'] = null; ?>
    <?php endif; ?>

    <?php if (empty($articles)): ?>
        <div class="commande-vide">
            <p>Votre panier est vide, aucune commande à valider.</p>
            <a class="commande-btn commande-btn--primary" href="index.php?route=catalogue">Continuer mes achats</a>
        </div>
    <?php else: ?>
        <?php $totalGeneral = 0; ?>
        <div class="commande-table-wrap">
            <table class="commande-table">
                <thead>
                    <tr>
                        <th scope="col">Produit</th>
                        <th scope="col">Catégorie</th>
                        <th scope="col">Coloris</th>
                        <th scope="col">Matière</th>
                        <th scope="col" class="cell-montant">Prix unitaire</th>
                        <th scope="col" class="cell-montant">Quantité</th>
                        <th scope="col" class="cell-montant">Sous-total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $produit): ?>
                        <?php
                        /** @var Produit $produit */
                        $quantite = (int) ($panier->getQuantites()[$produit->getId()] ?? 1);
                        $prixUnitaire = (float) $produit->getPrix();
                        $sousTotal = $prixUnitaire * $quantite;
                        $totalGeneral += $sousTotal;
                        ?>
                        <tr>
                            <td class="cell-produit" data-label="Produit"><?= htmlspecialchars((string) $produit->getNom(), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="cell-meta" data-label="Catégorie"><?= htmlspecialchars((string) $produit->getNomCategorie(), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="cell-meta" data-label="Coloris"><?= htmlspecialchars((string) $produit->getColoris(), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="cell-meta" data-label="Matière"><?= htmlspecialchars((string) $produit->getMatiere(), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="cell-montant" data-label="Prix unitaire"><?= number_format($prixUnitaire, 2, ',', ' ') ?> €</td>
                            <td class="cell-montant" data-label="Quantité"><?= $quantite ?></td>
                            <td class="cell-montant cell-total" data-label="Sous-total"><?= number_format($sousTotal, 2, ',', ' ') ?> €</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="commande-recap">
            <p class="commande-total">
                <strong class="commande-total-label">Total :</strong>
                <span class="commande-total-montant"><?= number_format($totalGeneral, 2, ',', ' ') ?> €</span>
            </p>

            <div class="commande-actions">
                <a class="commande-btn commande-btn--secondary" href="index.php?route=panier">Retourner au panier</a>
                <a class="commande-btn commande-btn--secondary" href="index.php?route=livraison">Choisir la livraison</a>

                <form class="commande-form-abandon" action="index.php?route=do-vider-panier" method="POST">
                    <button type="submit" class="commande-btn commande-btn--danger">Abandonner la commande</button>
                </form>

                <form action="index.php?route=do-valider-commande" method="POST">
                    <input type="hidden" name="commande-valide" value="yes">
                    <button type="submit" class="commande-btn commande-btn--primary">Valider la commande</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</main>