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

            <form action="index.php?route=do-livraison" method="POST">
                <fieldset>
                    <legend>Adresse de livraison</legend>

                    <div>
                        <label for="livraison_nom">Nom complet *</label>
                        <input
                            type="text"
                            id="livraison_nom"
                            name="livraison_nom"
                            value="<?= htmlspecialchars((string) ($nomComplet ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                    </div>

                    <div>
                        <label for="livraison_adresse">Adresse *</label>
                        <input
                            type="text"
                            id="livraison_adresse"
                            name="livraison_adresse"
                            value="<?= htmlspecialchars((string) ($adresse ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                    </div>

                    <div>
                        <label for="livraison_code_postal">Code postal *</label>
                        <input
                            type="text"
                            id="livraison_code_postal"
                            name="livraison_code_postal"
                            value="<?= htmlspecialchars((string) ($codePostal ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                    </div>

                    <div>
                        <label for="livraison_ville">Ville *</label>
                        <input
                            type="text"
                            id="livraison_ville"
                            name="livraison_ville"
                            value="<?= htmlspecialchars((string) ($ville ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                    </div>

                    <div>
                        <label for="livraison_pays">Pays *</label>
                        <input
                            type="text"
                            id="livraison_pays"
                            name="livraison_pays"
                            value="<?= htmlspecialchars((string) ($pays ?? 'France'), ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                    </div>
                </fieldset>

                <div>
                    <button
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

                <fieldset id="bloc-facturation" <?= $facturationDifferente ? '' : 'hidden' ?>>
                    <legend>Adresse de facturation</legend>

                    <div>
                        <label for="facturation_nom">Nom complet *</label>
                        <input
                            type="text"
                            id="facturation_nom"
                            name="facturation_nom"
                            <?= $facturationDifferente ? 'required' : '' ?>
                        >
                    </div>

                    <div>
                        <label for="facturation_adresse">Adresse *</label>
                        <input
                            type="text"
                            id="facturation_adresse"
                            name="facturation_adresse"
                            <?= $facturationDifferente ? 'required' : '' ?>
                        >
                    </div>

                    <div>
                        <label for="facturation_code_postal">Code postal *</label>
                        <input
                            type="text"
                            id="facturation_code_postal"
                            name="facturation_code_postal"
                            <?= $facturationDifferente ? 'required' : '' ?>
                        >
                    </div>

                    <div>
                        <label for="facturation_ville">Ville *</label>
                        <input
                            type="text"
                            id="facturation_ville"
                            name="facturation_ville"
                            <?= $facturationDifferente ? 'required' : '' ?>
                        >
                    </div>

                    <div>
                        <label for="facturation_pays">Pays *</label>
                        <input
                            type="text"
                            id="facturation_pays"
                            name="facturation_pays"
                            <?= $facturationDifferente ? 'required' : '' ?>
                        >
                    </div>
                </fieldset>

                <div>
                    <a href="index.php?route=commander">Retour au récapitulatif</a>
                    <button type="submit">Valider les adresses</button>
                </div>
            </form>
        </main>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toggleBtn = document.getElementById('toggle-facturation');
                const billingBlock = document.getElementById('bloc-facturation');
                const billingFlag = document.getElementById('facturation_differente');
                const requiredInputs = billingBlock.querySelectorAll('[data-required-billing="true"]');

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