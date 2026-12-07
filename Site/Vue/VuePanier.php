        <main id="panier">
            <h1>Mon panier</h1>
            <?php if (!empty($_SESSION['changes_ok'])): ?>
                <p class="changes-ok" role="alert"><?= htmlspecialchars($_SESSION['changes_ok'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php $_SESSION['changes_ok'] = null; ?>
            <?php endif; ?>
            <?php if (!empty($_SESSION['changes_error'])): ?>
                <p class="changes-error" role="alert"><?= htmlspecialchars($_SESSION['changes_error'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php $_SESSION['changes_error'] = null; ?>
            <?php endif; ?>

            <?php if (empty($articles)): ?>
                <p>Votre panier est vide.</p>
                <a href="index.php?route=catalogue">Continuer mes achats</a>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Catégorie</th>
                            <th>Coloris</th>
                            <th>Matière</th>
                            <th>Prix unitaire</th>
                            <th>Quantité</th>
                            <th>Stock</th>
                            <th>Sous-total</th>
                            <th>Actions</th>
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
    ?>
    <tr>
        <td><?= htmlspecialchars((string) $produit->getNom(), ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string) $produit->getNomCategorie(), ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string) $produit->getColoris(), ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string) $produit->getMatiere(), ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= number_format($prixUnitaire, 2, ',', ' ') ?> €</td>
        <td>
            <form action="index.php?route=do-modifier-quantite-panier" method="POST">
                <input type="hidden" name="id_produit" value="<?= htmlspecialchars((string) $produit->getId(), ENT_QUOTES, 'UTF-8') ?>">
                <input
                    type="number"
                    name="quantite"
                    value="<?= $quantite ?>"
                    min="1"
                    max="<?= $stockMax ?>"
                >
                <button type="submit">Mettre à jour</button>
            </form>
        </td>
        <td><?= htmlspecialchars((string) $produit->getStock(), ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= number_format($sousTotal, 2, ',', ' ') ?> €</td>
        <td>
            <form action="index.php?route=do-supprimer-panier" method="POST">
                <input type="hidden" name="id_produit" value="<?= htmlspecialchars((string) $produit->getId(), ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">Retirer</button>
            </form>
        </td>
    </tr>
<?php endforeach; ?>
                    </tbody>
                </table>

                <div>
                    <p><strong>Total :</strong> <?= number_format($totalGeneral, 2, ',', ' ') ?> €</p>
                    <a href="index.php?route=catalogue">Continuer mes achats</a>
                    <?php if ($articles): 
                        echo '<form action="index.php?route=do-vider-panier" method="POST">';
                        echo '<button type="submit">Vider le panier</button>';
                        echo '</form>';
                        echo '<a href="index.php?route=commander">Valider la commande</a>';
                        else:
                        echo '<p>Votre panier est vide.</p>';
                    endif; ?>
                </div>
            <?php endif; ?>
        </main>