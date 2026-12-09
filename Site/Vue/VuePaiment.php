<main id="paiement">
            <h1>Paiement de la commande</h1>

            <?php if (!empty($_SESSION['changes_ok'])): ?>
                <p class="changes-ok" role="alert"><?= htmlspecialchars($_SESSION['changes_ok'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php $_SESSION['changes_ok'] = null; ?>
            <?php endif; ?>

            <?php if (!empty($_SESSION['changes_error'])): ?>
                <p class="changes-error" role="alert"><?= htmlspecialchars($_SESSION['changes_error'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php $_SESSION['changes_error'] = null; ?>
            <?php endif; ?>

            <?php
            $adresseLivraison = $adresseLivraison ?? [];
            $facturationDifferente = !empty($facturationDifferente);
            $adresseFacturation = $facturationDifferente ? ($adresseFacturation ?? []) : $adresseLivraison;
            $modePaiementSelectionne = (string) ($_POST['mode_paiement'] ?? '');
            ?>

            <?php if (empty($articles)): ?>
                <p>Votre panier est vide, aucun paiement ne peut être effectué.</p>
                <a href="index.php?route=catalogue">Continuer mes achats</a>
            <?php else: ?>
                <section aria-labelledby="titre-articles">
                    <h2 id="titre-articles">Récapitulatif des articles</h2>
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
                    <p><strong>Total à payer :</strong> <?= number_format($totalGeneral, 2, ',', ' ') ?> €</p>
                </section>

                <section aria-labelledby="titre-adresses">
                    <h2 id="titre-adresses">Adresses</h2>

                    <div>
                        <h3>Adresse de livraison</h3>
                        <p>
                            <?= htmlspecialchars((string) ($adresseLivraisonNom ?? ''), ENT_QUOTES, 'UTF-8') ?><br>
                            <?= htmlspecialchars((string) ($adresseLivraison->getAdresse() ?? ''), ENT_QUOTES, 'UTF-8') ?>
                            <?= htmlspecialchars((string) ($adresseLivraison->getCodePostal() ?? ''), ENT_QUOTES, 'UTF-8') ?>
                            <?= htmlspecialchars((string) ($adresseLivraison->getVille() ?? ''), ENT_QUOTES, 'UTF-8') ?><br>
                            <?= htmlspecialchars((string) ($adresseLivraison->getPays() ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>

                    <div>
                        <h3>Adresse de facturation</h3>
                        <?php if (!$facturationDifferente): ?>
                            <p>Identique à l'adresse de livraison :</p>
                        <?php endif; ?>
                        <p>
                            <?= htmlspecialchars((string) ($adresseFacturationNom ?? ''), ENT_QUOTES, 'UTF-8') ?><br>
                            <?= htmlspecialchars((string) ($adresseFacturation->getAdresse() ?? ''), ENT_QUOTES, 'UTF-8') ?>
                            <?= htmlspecialchars((string) ($adresseFacturation->getCodePostal() ?? ''), ENT_QUOTES, 'UTF-8') ?>
                            <?= htmlspecialchars((string) ($adresseFacturation->getVille() ?? ''), ENT_QUOTES, 'UTF-8') ?><br>
                            <?= htmlspecialchars((string) ($adresseFacturation->getPays() ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                </section>

                <section aria-labelledby="titre-mode-paiement">
                    <h2 id="titre-mode-paiement">Choix du mode de paiement</h2>

                    <form action="index.php?route=do-paiement" method="POST">
                        <fieldset>
                            <legend>Sélectionnez un mode de paiement</legend>

                            <div>
                                <input
                                    type="radio"
                                    id="paiement_carte"
                                    name="mode_paiement"
                                    value="carte_bancaire"
                                    <?= $modePaiementSelectionne === 'carte_bancaire' ? 'checked' : '' ?>
                                    required
                                >
                                <label for="paiement_carte">Carte bancaire</label>
                            </div>

                            <div>
                                <input
                                    type="radio"
                                    id="paiement_paypal"
                                    name="mode_paiement"
                                    value="paypal"
                                    <?= $modePaiementSelectionne === 'paypal' ? 'checked' : '' ?>
                                >
                                <label for="paiement_paypal">PayPal</label>
                            </div>

                            <div>
                                <input
                                    type="radio"
                                    id="paiement_virement"
                                    name="mode_paiement"
                                    value="virement"
                                    <?= $modePaiementSelectionne === 'virement' ? 'checked' : '' ?>
                                >
                                <label for="paiement_virement">Virement</label>
                            </div>
                        </fieldset>

                        <div>
                            <a href="index.php?route=confirmation-commande">Retour aux adresses</a>
                            <button type="submit">Valider le mode de paiement</button>
                        </div>
                    </form>
                </section>
            <?php endif; ?>
        </main>