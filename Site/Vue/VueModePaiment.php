<link rel="stylesheet" href="/CSS/paiement.css">
<main id="paiement" aria-labelledby="paiement-title">
    <h1 id="paiement-title">Paiement de la commande</h1>

    <?php
    $adresseLivraison = $adresseLivraison ?? [];
    $facturationDifferente = !empty($facturationDifferente);
    $adresseFacturation = $facturationDifferente ? ($adresseFacturation ?? []) : $adresseLivraison;
    $modePaiementSelectionne = (string) ($_POST['mode_paiement'] ?? '');
    ?>

    <?php if (empty($articles)): ?>
        <div class="paiement-vide">
            <p>Votre panier est vide, aucun paiement ne peut être effectué.</p>
            <a class="paiement-btn paiement-btn--primary" href="index.php?route=catalogue">Continuer mes achats</a>
        </div>
    <?php else: ?>
        <section class="paiement-section" aria-labelledby="titre-articles">
            <h2 id="titre-articles" class="paiement-section-titre">Récapitulatif des articles</h2>
            <?php $totalGeneral = 0; ?>
            <div class="paiement-table-wrap">
                <table class="paiement-table">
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
            <p class="paiement-total">
                <strong class="paiement-total-label">Total à payer :</strong>
                <span class="paiement-total-montant"><?= number_format($totalGeneral, 2, ',', ' ') ?> €</span>
            </p>
        </section>

        <section class="paiement-section" aria-labelledby="titre-adresses">
            <h2 id="titre-adresses" class="paiement-section-titre">Adresses</h2>

            <div class="paiement-adresses">
                <div class="paiement-adresse">
                    <h3 class="paiement-adresse-titre">Adresse de livraison</h3>
                    <p class="paiement-adresse-texte">
                        <?= htmlspecialchars((string) ($adresseLivraisonNom ?? ''), ENT_QUOTES, 'UTF-8') ?><br>
                        <?= htmlspecialchars((string) ($adresseLivraison->getAdresse() ?? ''), ENT_QUOTES, 'UTF-8') ?><br>
                        <?= htmlspecialchars((string) ($adresseLivraison->getCodePostal() ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        <?= htmlspecialchars((string) ($adresseLivraison->getVille() ?? ''), ENT_QUOTES, 'UTF-8') ?><br>
                        <?= htmlspecialchars((string) ($adresseLivraison->getPays() ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>

                <div class="paiement-adresse">
                    <h3 class="paiement-adresse-titre">Adresse de facturation</h3>
                    <?php if (!$facturationDifferente): ?>
                        <p class="paiement-adresse-note">Identique à l'adresse de livraison :</p>
                    <?php endif; ?>
                    <p class="paiement-adresse-texte">
                        <?= htmlspecialchars((string) ($adresseFacturationNom ?? ''), ENT_QUOTES, 'UTF-8') ?><br>
                        <?= htmlspecialchars((string) ($adresseFacturation->getAdresse() ?? ''), ENT_QUOTES, 'UTF-8') ?><br>
                        <?= htmlspecialchars((string) ($adresseFacturation->getCodePostal() ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        <?= htmlspecialchars((string) ($adresseFacturation->getVille() ?? ''), ENT_QUOTES, 'UTF-8') ?><br>
                        <?= htmlspecialchars((string) ($adresseFacturation->getPays() ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>
            </div>
        </section>

        <section class="paiement-section" aria-labelledby="titre-mode-paiement">
            <h2 id="titre-mode-paiement" class="paiement-section-titre">Choix du mode de paiement</h2>

            <form class="paiement-form" action="index.php?route=do-paiement" method="POST">
                <fieldset class="paiement-fieldset">
                    <legend>Sélectionnez un mode de paiement</legend>

                    <div class="paiement-options">
                        <div class="paiement-option">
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

                        <div class="paiement-option">
                            <input
                                type="radio"
                                id="paiement_paypal"
                                name="mode_paiement"
                                value="paypal"
                                <?= $modePaiementSelectionne === 'paypal' ? 'checked' : '' ?>
                            >
                            <label for="paiement_paypal">PayPal</label>
                        </div>

                        <div class="paiement-option">
                            <input
                                type="radio"
                                id="paiement_virement"
                                name="mode_paiement"
                                value="virement"
                                <?= $modePaiementSelectionne === 'virement' ? 'checked' : '' ?>
                            >
                            <label for="paiement_virement">Virement</label>
                        </div>
                    </div>
                </fieldset>

                <div class="paiement-actions">
                    <a class="paiement-btn paiement-btn--secondary" href="index.php?route=confirmation-commande">Retour aux adresses</a>
                    <button type="submit" class="paiement-btn paiement-btn--primary">Valider le mode de paiement</button>
                </div>
            </form>
        </section>
    <?php endif; ?>
</main>