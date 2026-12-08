<link rel="stylesheet" href="/CSS/livraison.css">
<main id="livraison">
    <h1>Adresse de livraison</h1>

    <?php if (!empty($_SESSION['changes_ok'])): ?>
        <p class="changes-ok" role="alert"><?= htmlspecialchars($_SESSION['changes_ok'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php $_SESSION['changes_ok'] = null; ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['changes_error'])): ?>
        <p class="changes-error" role="alert"><?= htmlspecialchars($_SESSION['changes_error'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php $_SESSION['changes_error'] = null; ?>
    <?php endif; ?>

    <?php
    $facturationDifferente = !empty($_POST['facturation_differente']);
    ?>

    <form class="livraison-form" action="index.php?route=do-livraison" method="POST">
        <p class="livraison-note">* Champs obligatoires</p>

        <fieldset class="livraison-fieldset">
            <legend>Adresse de livraison</legend>

            <div class="livraison-grid">
                <div class="livraison-field livraison-field--wide">
                    <label for="livraison_nom">Nom complet *</label>
                    <input
                        class="livraison-input"
                        type="text"
                        id="livraison_nom"
                        name="livraison_nom"
                        value="<?= htmlspecialchars((string) ($nomComplet ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="livraison-field livraison-field--wide">
                    <label for="livraison_adresse">Adresse *</label>
                    <input
                        class="livraison-input"
                        type="text"
                        id="livraison_adresse"
                        name="livraison_adresse"
                        value="<?= htmlspecialchars((string) ($adresse ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="livraison-field">
                    <label for="livraison_code_postal">Code postal *</label>
                    <input
                        class="livraison-input"
                        type="text"
                        id="livraison_code_postal"
                        name="livraison_code_postal"
                        value="<?= htmlspecialchars((string) ($codePostal ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="livraison-field">
                    <label for="livraison_ville">Ville *</label>
                    <input
                        class="livraison-input"
                        type="text"
                        id="livraison_ville"
                        name="livraison_ville"
                        value="<?= htmlspecialchars((string) ($ville ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="livraison-field livraison-field--wide">
                    <label for="livraison_pays">Pays *</label>
                    <input
                        class="livraison-input"
                        type="text"
                        id="livraison_pays"
                        name="livraison_pays"
                        value="<?= htmlspecialchars((string) ($pays ?? 'France'), ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>
            </div>
        </fieldset>

        <div class="livraison-toggle">
            <button
                class="livraison-btn livraison-btn--secondary"
                type="button"
                id="toggle-facturation"
                aria-expanded="<?= $facturationDifferente ? 'true' : 'false' ?>"
                aria-controls="bloc-facturation"
            >
                <?= $facturationDifferente ? 'Masquer l’adresse de facturation' : 'Ajouter une adresse de facturation différente' ?>
            </button>

            <input
                type="hidden"
                id="facturation_differente"
                name="facturation_differente"
                value="<?= $facturationDifferente ? '1' : '0' ?>"
            >
        </div>

        <fieldset class="livraison-fieldset" id="bloc-facturation" <?= $facturationDifferente ? '' : 'hidden' ?>>
            <legend>Adresse de facturation</legend>

            <div class="livraison-grid">
                <div class="livraison-field livraison-field--wide">
                    <label for="facturation_nom">Nom complet *</label>
                    <input
                        class="livraison-input"
                        type="text"
                        id="facturation_nom"
                        name="facturation_nom"
                        value="<?= htmlspecialchars((string) ($facturationNom ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        <?= $facturationDifferente ? 'required' : '' ?>
                    >
                </div>

                <div class="livraison-field livraison-field--wide">
                    <label for="facturation_adresse">Adresse *</label>
                    <input
                        class="livraison-input"
                        type="text"
                        id="facturation_adresse"
                        name="facturation_adresse"
                        value="<?= htmlspecialchars((string) ($facturationAdresse ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        <?= $facturationDifferente ? 'required' : '' ?>
                    >
                </div>

                <div class="livraison-field">
                    <label for="facturation_code_postal">Code postal *</label>
                    <input
                        class="livraison-input"
                        type="text"
                        id="facturation_code_postal"
                        name="facturation_code_postal"
                        value="<?= htmlspecialchars((string) ($facturationCodePostal ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        <?= $facturationDifferente ? 'required' : '' ?>
                    >
                </div>

                <div class="livraison-field">
                    <label for="facturation_ville">Ville *</label>
                    <input
                        class="livraison-input"
                        type="text"
                        id="facturation_ville"
                        name="facturation_ville"
                        value="<?= htmlspecialchars((string) ($facturationVille ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        <?= $facturationDifferente ? 'required' : '' ?>
                    >
                </div>

                <div class="livraison-field livraison-field--wide">
                    <label for="facturation_pays">Pays *</label>
                    <input
                        class="livraison-input"
                        type="text"
                        id="facturation_pays"
                        name="facturation_pays"
                        value="<?= htmlspecialchars((string) ($facturationPays ?? 'France'), ENT_QUOTES, 'UTF-8') ?>"
                        <?= $facturationDifferente ? 'required' : '' ?>
                    >
                </div>
            </div>
        </fieldset>

        <div class="livraison-actions">
            <a class="livraison-btn livraison-btn--secondary" href="index.php?route=commander">Retour au récapitulatif</a>
            <button class="livraison-btn livraison-btn--primary" type="submit">Valider les adresses</button>
        </div>
    </form>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('toggle-facturation');
        const billingBlock = document.getElementById('bloc-facturation');
        const billingFlag = document.getElementById('facturation_differente');

        billingBlock.querySelectorAll('input[required]').forEach(function (input) {
            input.setAttribute('data-required-billing', 'true');
        });

        function syncRequiredState(isOpen) {
            billingBlock.querySelectorAll('[data-required-billing="true"]').forEach(function (input) {
                input.required = isOpen;
            });
        }

        syncRequiredState(!billingBlock.hidden);

        toggleBtn.addEventListener('click', function () {
            const isCurrentlyHidden = billingBlock.hidden;
            billingBlock.hidden = !isCurrentlyHidden;
            toggleBtn.setAttribute('aria-expanded', String(isCurrentlyHidden));
            billingFlag.value = isCurrentlyHidden ? '1' : '0';
            toggleBtn.textContent = isCurrentlyHidden
                ? 'Masquer l’adresse de facturation'
                : 'Ajouter une adresse de facturation différente';

            syncRequiredState(isCurrentlyHidden);
        });
    });
</script>