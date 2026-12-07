<main id="commande">
            <h1>Récapitulatif de ma commande</h1>
            <?php if (!empty($_SESSION['changes_ok'])): ?>
                <p class="changes-ok" role="alert"><?= htmlspecialchars($_SESSION['changes_ok'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php $_SESSION['changes_ok'] = null; ?>
            <?php endif; ?>
            <?php if (!empty($_SESSION['changes_error'])): ?>
                <p class="changes-error" role="alert"><?= htmlspecialchars($_SESSION['changes_error'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php $_SESSION['changes_error'] = null; ?>
            <?php endif; ?>

            <?php if (empty($articles)): ?>
                <p>Votre panier est vide, aucune commande à valider.</p>
                <a href="index.php?route=catalogue">Continuer mes achats</a>
            <?php else: ?>
                <?php $totalGeneral = 0; ?>
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Catégorie</th>
                            <th>Coloris</th>
                            <th>Matière</th>
                            <th>Prix unitaire</th>
                            <th>Quantité</th>
                            <th>Sous-total</th>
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
                                <td><?= htmlspecialchars((string) $produit->getNom(), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $produit->getNomCategorie(), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $produit->getColoris(), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $produit->getMatiere(), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= number_format($prixUnitaire, 2, ',', ' ') ?> €</td>
                                <td><?= $quantite ?></td>
                                <td><?= number_format($sousTotal, 2, ',', ' ') ?> €</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div>
                    <p><strong>Total :</strong> <?= number_format($totalGeneral, 2, ',', ' ') ?> €</p>
                    
                    <a href="index.php?route=panier">Retourner au panier</a>
                    <a href="index.php?route=livraison">Choisir la livraison</a>
                    <form action="index.php?route=do-valider-commande" method="POST">
                        <input type="hidden" name="commande-valide" value="yes">
                        <button type="submit">Valider la commande</button>
                    </form>
                    
                    <form action="index.php?route=do-vider-panier" method="POST">
                        <button type="submit">Abandonner la commande</button>
                    </form>
                </div>
            <?php endif; ?>
        </main>