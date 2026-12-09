<link rel="stylesheet" href="/CSS/panier.css">
<main id="panier" aria-labelledby="panier-title">
    <h1 id="panier-title">Mon panier</h1>
    <?php if (!empty($_SESSION['changes_ok'])): ?>
        <p class="changes-ok" role="alert"><?= htmlspecialchars($_SESSION['changes_ok'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php $_SESSION['changes_ok'] = null; ?>
    <?php endif; ?>
    <?php if (!empty($_SESSION['changes_error'])): ?>
        <p class="changes-error" role="alert"><?= htmlspecialchars($_SESSION['changes_error'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php $_SESSION['changes_error'] = null; ?>
    <?php endif; ?>

    <?php if (empty($articles)): ?>
        <div class="panier-vide">
            <p>Votre panier est vide.</p>
            <a class="panier-btn panier-btn--primary" href="index.php?route=catalogue">Continuer mes achats</a>
        </div>
    <?php else: ?>
        <div class="panier-table-wrap">
            <table class="panier-table">
                <thead>
                    <tr>
                        <th scope="col">Produit</th>
                        <th scope="col">Catégorie</th>
                        <th scope="col">Coloris</th>
                        <th scope="col">Matière</th>
                        <th scope="col" class="cell-montant">Prix unitaire</th>
                        <th scope="col">Quantité</th>
                        <th scope="col">Stock</th>
                        <th scope="col" class="cell-montant">Sous-total</th>
                        <th scope="col">Actions</th>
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
                        $stockMax = max(1, (int) $produit->getStock());
                        $nomProduit = htmlspecialchars((string) $produit->getNom(), ENT_QUOTES, 'UTF-8');
                        $idProduit = htmlspecialchars((string) $produit->getId(), ENT_QUOTES, 'UTF-8');
                        ?>
                        <tr>
                            <td class="cell-produit" data-label="Produit"><?= $nomProduit ?></td>
                            <td class="cell-meta" data-label="Catégorie"><?= htmlspecialchars((string) $produit->getNomCategorie(), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="cell-meta" data-label="Coloris"><?= htmlspecialchars((string) $produit->getColoris(), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="cell-meta" data-label="Matière"><?= htmlspecialchars((string) $produit->getMatiere(), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="cell-montant" data-label="Prix unitaire"><?= number_format($prixUnitaire, 2, ',', ' ') ?> €</td>
                            <td data-label="Quantité">
                                <form class="panier-qte-form" action="index.php?route=do-modifier-quantite-panier" method="POST">
                                    <input type="hidden" name="id_produit" value="<?= $idProduit ?>">
                                    <input
                                        class="panier-qte-input"
                                        type="number"
                                        name="quantite"
                                        value="<?= $quantite ?>"
                                        min="1"
                                        max="<?= $stockMax ?>"
                                        aria-label="Quantité de <?= $nomProduit ?>"
                                    >
                                    <button type="submit" class="panier-btn panier-btn--secondary panier-btn--small">Mettre à jour</button>
                                </form>
                            </td>
                            <td data-label="Stock"><?= htmlspecialchars((string) $produit->getStock(), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="cell-montant" data-label="Sous-total"><?= number_format($sousTotal, 2, ',', ' ') ?> €</td>
                            <td class="cell-actions" data-label="Actions">
                                <form class="panier-retirer-form" action="index.php?route=do-supprimer-panier" method="POST">
                                    <input type="hidden" name="id_produit" value="<?= $idProduit ?>">
                                    <button type="submit" class="panier-btn panier-btn--danger panier-btn--small" aria-label="Retirer <?= $nomProduit ?> du panier">Retirer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="panier-recap">
            <p class="panier-total">
                <strong class="panier-total-label">Total :</strong>
                <span class="panier-total-montant"><?= number_format($totalGeneral, 2, ',', ' ') ?> €</span>
            </p>
            <div class="panier-actions">
                <a class="panier-btn panier-btn--secondary" href="index.php?route=catalogue">Continuer mes achats</a>
                <form action="index.php?route=do-vider-panier" method="POST">
                    <button type="submit" class="panier-btn panier-btn--danger">Vider le panier</button>
                </form>
                <a class="panier-btn panier-btn--primary" href="index.php?route=commander">Valider la commande</a>
            </div>
        </div>
    <?php endif; ?>
</main>