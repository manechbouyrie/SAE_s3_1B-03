<link rel="stylesheet" href="/CSS/paiement-details.css">
<main id="paiement" aria-labelledby="paiement-title">
    <h1 id="paiement-title">Paiement</h1>

    <form class="paiement-form" action="index.php?route=paiement" method="POST">
        <input type="hidden" name="mode_paiement" value="<?= htmlspecialchars((string) $modePaiement, ENT_QUOTES, 'UTF-8') ?>">
        <?php if ($montantTotal !== null): ?>
            <p class="paiement-montant">
                <span class="paiement-montant-label">Montant à régler :</span>
                <strong class="paiement-montant-valeur"><?= htmlspecialchars((string) $montantTotal, ENT_QUOTES, 'UTF-8') ?>€</strong>
            </p>
        <?php endif; ?>

        <!-- Bloc 1 : Carte bancaire (pré-remplissable) -->
        <?php if ($modePaiement == 'carte_bancaire'): ?>
        <fieldset
            class="paiement-fieldset"
            id="bloc-carte_bancaire"
            data-payment-panel="carte_bancaire"
            <?= $modePaiement === 'carte_bancaire' ? '' : 'hidden' ?>
        >
            <legend>Informations de carte bancaire</legend>

            <div class="paiement-grid">
                <div class="paiement-field paiement-field--wide">
                    <label for="carte_titulaire">Titulaire de la carte *</label>
                    <input
                        class="paiement-input"
                        type="text"
                        id="carte_titulaire"
                        name="carte_titulaire"
                        autocomplete="cc-name"
                        value="<?= htmlspecialchars((string) $carteTitulaire, ENT_QUOTES, 'UTF-8') ?>"
                        data-required-payment="true"
                        <?= $modePaiement === 'carte_bancaire' ? 'required' : '' ?>
                    >
                </div>

                <div class="paiement-field paiement-field--wide">
                    <label for="carte_numero">Numéro de carte *</label>
                    <input
                        class="paiement-input"
                        type="text"
                        id="carte_numero"
                        name="carte_numero"
                        inputmode="numeric"
                        autocomplete="cc-number"
                        placeholder="1234 5678 9012 3456"
                        value="<?= htmlspecialchars((string) $carteNumero, ENT_QUOTES, 'UTF-8') ?>"
                        data-required-payment="true"
                        <?= $modePaiement === 'carte_bancaire' ? 'required' : '' ?>
                    >
                </div>

                <div class="paiement-field">
                    <label for="carte_expiration">Date d’expiration *</label>
                    <input
                        class="paiement-input"
                        type="text"
                        id="carte_expiration"
                        name="carte_expiration"
                        inputmode="numeric"
                        autocomplete="cc-exp"
                        placeholder="MM/AA"
                        value="<?= htmlspecialchars((string) $carteExpiration, ENT_QUOTES, 'UTF-8') ?>"
                        data-required-payment="true"
                        <?= $modePaiement === 'carte_bancaire' ? 'required' : '' ?>
                    >
                </div>

                <div class="paiement-field">
                    <label for="carte_cvv">Cryptogramme (CVV) *</label>
                    <input
                        class="paiement-input"
                        type="password"
                        id="carte_cvv"
                        name="carte_cvv"
                        inputmode="numeric"
                        autocomplete="cc-csc"
                        placeholder="123"
                        value="<?= htmlspecialchars((string) $carteCvv, ENT_QUOTES, 'UTF-8') ?>"
                        data-required-payment="true"
                        <?= $modePaiement === 'carte_bancaire' ? 'required' : '' ?>
                    >
                </div>
            </div>
        </fieldset>
        <?php endif; ?>

        <!-- Bloc 2 : PayPal -->
        <?php if ($modePaiement == 'paypal'): ?>
        <fieldset
            class="paiement-fieldset"
            id="bloc-paypal"
            data-payment-panel="paypal"
            <?= $modePaiement === 'paypal' ? '' : 'hidden' ?>
        >
            <legend>Paiement via PayPal</legend>

            <div class="paiement-grid">
                <p class="paiement-info paiement-field--wide">
                    Vous serez redirigé vers PayPal pour finaliser votre règlement en toute sécurité.
                </p>

                <div class="paiement-field paiement-field--wide">
                    <label for="paypal_email">Adresse e-mail du compte PayPal *</label>
                    <input
                        class="paiement-input"
                        type="email"
                        id="paypal_email"
                        name="paypal_email"
                        autocomplete="email"
                        placeholder="nom@exemple.fr"
                        data-required-payment="true"
                        <?= $modePaiement === 'paypal' ? 'required' : '' ?>
                    >
                </div>
            </div>
        </fieldset>
        <?php endif; ?>

        <!-- Bloc 3 : Virement bancaire -->
        <?php if ($modePaiement == 'virement'): ?>
        <fieldset
            class="paiement-fieldset"
            id="bloc-virement"
            data-payment-panel="virement"
            <?= $modePaiement === 'virement' ? '' : 'hidden' ?>
        >
            <legend>Paiement par virement bancaire</legend>

            <div class="paiement-grid">
                <p class="paiement-info paiement-field--wide">
                    Votre commande sera préparée dès réception du virement sur les coordonnées ci-dessous :
                </p>

                <div class="paiement-field paiement-field--wide">
                    <label for="virement_beneficiaire">Bénéficiaire</label>
                    <input
                        class="paiement-input"
                        type="text"
                        id="virement_beneficiaire"
                        name="virement_beneficiaire"
                    >
                </div>

                <div class="paiement-field paiement-field--wide">
                    <label for="virement_iban">IBAN</label>
                    <input
                        class="paiement-input"
                        type="text"
                        id="virement_iban"
                        name="virement_iban"
                        placeholder="FR76 3000 1007 9412 3456 7890 185"
                    >
                </div>

                <div class="paiement-field">
                    <label for="virement_bic">BIC</label>
                    <input
                        class="paiement-input"
                        type="text"
                        id="virement_bic"
                        name="virement_bic"
                        placeholder="BDFEFRPPXXX"
                    >
                </div>

                <div class="paiement-field">
                    <label for="virement_reference">Référence à indiquer</label>
                    <input
                        class="paiement-input"
                        type="text"
                        id="virement_reference"
                        name="virement_reference"
                    >
                </div>
            </div>
        </fieldset>
        <?php endif; ?>

        <div class="paiement-actions">
            <a class="paiement-btn paiement-btn--secondary" href="index.php?route=modePaiment">Retour au choix du paiement</a>
            <button class="paiement-btn paiement-btn--primary" type="submit">Confirmer le paiement</button>
        </div>
    </form>
</main>