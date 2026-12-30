<?php
// VueControlPannel.php
// Variables attendues optionnelles depuis le contrôleur :
// $categories : tableau de catégories (ex. ['Chaussures', 'Vêtements'] ou objets/tableaux)
// $produits : tableau d'instances de Produit (ou tableaux associatifs)
// $regroupements : tableau de regroupements existants (ex. [['IdRegroupement' => 1, 'libelle' => 'Été']])
// $utilisateurs : résultats de recherche d'utilisateurs
// $message : message de confirmation (string)
// $erreur : message d'erreur (string)

$categories = $categories ?? [];
$produits = $produits ?? [];
$regroupements = $regroupements ?? [];
$utilisateurs = $utilisateurs ?? [];
$rechercheUtilisateur = htmlspecialchars($_GET['q_utilisateur'] ?? '', ENT_QUOTES, 'UTF-8');
?>

<link rel="stylesheet" href="CSS/compte.css">
<link rel="stylesheet" href="CSS/control-panel.css">
<body>
<div class="container control-panel">
    <h1>Panneau de contrôle</h1>

    <?php if (!empty($message)): ?>
        <div class="alert alert--success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert--error"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="grid">
        <!-- 1. FORMULAIRE AJOUTER UN PRODUIT -->
        <section class="panel">
            <h2>Ajouter un produit</h2>
            <form action="index.php?route=ajouter_produit" method="post">
                <div class="form-row">
                    <div class="form-group">
                        <label for="prod-nom">Nom</label>
                        <input type="text" id="prod-nom" name="nom" maxlength="150" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="prod-prix">Prix (€)</label>
                        <input type="number" step="0.01" min="0.01" max="999999.99" id="prod-prix" name="prix" required>
                    </div>
                    <div class="form-group">
                        <label for="prod-stock">Stock</label>
                        <input type="number" min="0" id="prod-stock" name="Stock" value="0" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="prod-categorie">Catégorie</label>
                        <select id="prod-categorie" name="NomCategorie" required>
                            <option value="">-- Choisir --</option>
                            <?php foreach ($categories as $cat): ?>
                                <?php $nomCat = is_array($cat) ? ($cat['NomCategorie'] ?? $cat['nom'] ?? '') : (string)$cat; ?>
                                <option value="<?= htmlspecialchars($nomCat, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($nomCat, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="prod-coloris">Coloris</label>
                        <input type="text" id="prod-coloris" name="Coloris" maxlength="50" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="prod-matiere">Matière</label>
                        <input type="text" id="prod-matiere" name="Matiere" maxlength="60">
                    </div>
                    <div class="form-group">
                        <label for="prod-taille">Taille</label>
                        <input type="text" id="prod-taille" name="taille" maxlength="30" placeholder="Ex. 5 cm">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="prod-poids">Poids (g)</label>
                        <input type="number" step="0.1" min="0.1" max="999999.9" id="prod-poids" name="poids">
                    </div>
                    <div class="form-group">
                        <label for="prod-vitesse">Vitesse (0 à 10)</label>
                        <input type="number" min="0" max="10" id="prod-vitesse" name="vitesse">
                    </div>
                    <div class="form-group">
                        <label for="prod-degats">Dégâts (0 à 10)</label>
                        <input type="number" min="0" max="10" id="prod-degats" name="degats">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="prod-stock-min">Stock minimum (alerte)</label>
                        <input type="number" min="0" id="prod-stock-min" name="stockMin" value="0" required>
                    </div>
                    <div class="form-group">
                        <label for="prod-stock-max">Stock maximum</label>
                        <input type="number" min="0" id="prod-stock-max" name="stockMax" value="10000" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="prod-commentaire">Description</label>
                    <textarea id="prod-commentaire" name="Commentaire"></textarea>
                </div>

                <button type="submit" class="btn">Enregistrer le produit</button>
            </form>
        </section>

        <!-- COLONNE DROITE : CATÉGORIE + RECHERCHE UTILISATEUR -->
        <div>
            <!-- 2. FORMULAIRE AJOUTER UNE CATÉGORIE -->
            <section class="panel" style="margin-bottom: 1.5rem;">
                <h2>Ajouter une catégorie</h2>
                <form action="index.php?route=ajouter_categorie" method="post">
                    <div class="form-group">
                        <label for="nom-categorie">Nom de la catégorie</label>
                        <input type="text" id="nom-categorie" name="NomCategorie" maxlength="100" placeholder="Ex. Toupies junior" required>
                    </div>
                    <div class="form-group">
                        <label for="parent-categorie">Catégorie parente (facultative)</label>
                        <select id="parent-categorie" name="ParentCategorie">
                            <option value="">-- Aucune (catégorie principale) --</option>
                            <?php foreach ($categories as $cat): ?>
                                <?php $nomCat = is_array($cat) ? ($cat['NomCategorie'] ?? $cat['nom'] ?? '') : (string)$cat; ?>
                                <option value="<?= htmlspecialchars($nomCat, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($nomCat, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn">Ajouter la catégorie</button>
                </form>
            </section>

            <!-- 4. BARRE DE RECHERCHE UTILISATEUR -->
            <section class="panel">
                <h2>Rechercher un utilisateur</h2>
                <form action="index.php" method="get" class="search-bar">
                    <input type="hidden" name="route" value="control-panel">
                    <input
                        type="search"
                        name="q_utilisateur"
                        value="<?= $rechercheUtilisateur ?>"
                        placeholder="Nom, prénom, pseudo ou e-mail..."
                        aria-label="Rechercher un utilisateur"
                    >
                    <button type="submit" class="btn">Rechercher</button>
                </form>

                <?php if ($rechercheUtilisateur !== ''): ?>
                    <?php if (!empty($utilisateurs)): ?>
                        <div class="table-defilement">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Utilisateur</th>
                                    <th>E-mail</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($utilisateurs as $user): ?>
                                    <tr>
                                        <td><?= htmlspecialchars((string)($user['id'] ?? $user['Id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars((string)($user['nom'] ?? $user['pseudo'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars((string)($user['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <form class="form-suppression-utilisateur" action="index.php?route=supprimer_utilisateur" method="post">
                                                <input type="hidden" name="IdUser" value="<?= (int) ($user['id'] ?? 0) ?>">
                                                <button class="compte-btn compte-btn--danger" type="submit">Supprimer</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        </div>
                    <?php else: ?>
                        <p class="muted" style="margin-top: 0.75rem;">Aucun utilisateur trouvé pour « <?= $rechercheUtilisateur ?> ».</p>
                    <?php endif; ?>
                <?php endif; ?>
            </section>
        </div>

        <!-- 3. FORMULAIRE REGROUPEMENTS DE PRODUITS -->
        <section class="panel panel--wide">
            <h2>Regroupements de produits</h2>
            <p class="muted">Gérez les regroupements, compositions de packs, associations produit/regroupement et produits apparentés.</p>

            <div class="grid">
                <!-- Regroupement (IdRegroupement, libelle) -->
                <div class="sub-box">
                    <h3>Créer un regroupement (Regroupement)</h3>
                    <form action="index.php?route=creer_regroupement" method="post">
                        <div class="form-group">
                            <label for="libelle-regroupement">Libellé</label>
                            <input type="text" id="libelle-regroupement" name="libelle" maxlength="60" placeholder="Ex. Pack Découverte, Collection Hiver" required>
                        </div>
                        <button type="submit" class="btn">Créer le regroupement</button>
                    </form>
                </div>

                <!-- ProduitRegroupement (#IdProduit, #IdRegroupement) -->
                <div class="sub-box">
                    <h3>Associer un produit à un regroupement (ProduitRegroupement)</h3>
                    <form action="index.php?route=lier_produit_regroupement" method="post">
                        <div class="form-group">
                            <label for="pr-id-produit">Produit (#IdProduit)</label>
                            <select id="pr-id-produit" name="IdProduit" required>
                                <option value="">-- Choisir un produit --</option>
                                <?php foreach ($produits as $prod): ?>
                                    <?php
                                    $pid = is_object($prod) ? $prod->getId() : ($prod['Id'] ?? '');
                                    $pnom = is_object($prod) ? $prod->getNom() : ($prod['nom'] ?? '');
                                    ?>
                                    <option value="<?= htmlspecialchars((string)$pid, ENT_QUOTES, 'UTF-8') ?>">
                                        #<?= htmlspecialchars((string)$pid, ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars((string)$pnom, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pr-id-regroupement">Regroupement (#IdRegroupement)</label>
                            <select id="pr-id-regroupement" name="IdRegroupement" required>
                                <option value="">-- Choisir un regroupement --</option>
                                <?php foreach ($regroupements as $reg): ?>
                                    <option value="<?= htmlspecialchars((string)($reg['IdRegroupement'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                        #<?= htmlspecialchars((string)($reg['IdRegroupement'] ?? ''), ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars((string)($reg['libelle'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn">Associer au regroupement</button>
                    </form>
                </div>

                <!-- Composition (#IdPack, #IdProduit, qte) -->
                <div class="sub-box">
                    <h3>Composer un pack (Composition)</h3>
                    <form action="index.php?route=ajouter_composition" method="post">
                        <div class="form-group">
                            <label for="comp-id-pack">Pack (#IdPack)</label>
                            <select id="comp-id-pack" name="IdPack" required>
                                <option value="">-- Choisir un pack / produit --</option>
                                <?php foreach ($produits as $prod): ?>
                                    <?php
                                    $pid = is_object($prod) ? $prod->getId() : ($prod['Id'] ?? '');
                                    $pnom = is_object($prod) ? $prod->getNom() : ($prod['nom'] ?? '');
                                    ?>
                                    <option value="<?= htmlspecialchars((string)$pid, ENT_QUOTES, 'UTF-8') ?>">
                                        #<?= htmlspecialchars((string)$pid, ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars((string)$pnom, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="comp-id-produit">Produit inclus (#IdProduit)</label>
                            <select id="comp-id-produit" name="IdProduit" required>
                                <option value="">-- Choisir un produit --</option>
                                <?php foreach ($produits as $prod): ?>
                                    <?php
                                    $pid = is_object($prod) ? $prod->getId() : ($prod['Id'] ?? '');
                                    $pnom = is_object($prod) ? $prod->getNom() : ($prod['nom'] ?? '');
                                    ?>
                                    <option value="<?= htmlspecialchars((string)$pid, ENT_QUOTES, 'UTF-8') ?>">
                                        #<?= htmlspecialchars((string)$pid, ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars((string)$pnom, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="comp-qte">Quantité (qte)</label>
                            <input type="number" min="1" id="comp-qte" name="qte" value="1" required>
                        </div>
                        <button type="submit" class="btn">Ajouter à la composition</button>
                    </form>
                </div>

                <!-- ProduitApparente (#IdProduit1, #IdProduit2) -->
                <div class="sub-box">
                    <h3>Lier deux produits apparentés (ProduitApparente)</h3>
                    <form action="index.php?route=lier_produits_apparentes" method="post">
                        <div class="form-group">
                            <label for="app-id-produit1">Produit 1 (#IdProduit1)</label>
                            <select id="app-id-produit1" name="IdProduit1" required>
                                <option value="">-- Choisir le premier produit --</option>
                                <?php foreach ($produits as $prod): ?>
                                    <?php
                                    $pid = is_object($prod) ? $prod->getId() : ($prod['Id'] ?? '');
                                    $pnom = is_object($prod) ? $prod->getNom() : ($prod['nom'] ?? '');
                                    ?>
                                    <option value="<?= htmlspecialchars((string)$pid, ENT_QUOTES, 'UTF-8') ?>">
                                        #<?= htmlspecialchars((string)$pid, ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars((string)$pnom, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="app-id-produit2">Produit 2 (#IdProduit2)</label>
                            <select id="app-id-produit2" name="IdProduit2" required>
                                <option value="">-- Choisir le second produit --</option>
                                <?php foreach ($produits as $prod): ?>
                                    <?php
                                    $pid = is_object($prod) ? $prod->getId() : ($prod['Id'] ?? '');
                                    $pnom = is_object($prod) ? $prod->getNom() : ($prod['nom'] ?? '');
                                    ?>
                                    <option value="<?= htmlspecialchars((string)$pid, ENT_QUOTES, 'UTF-8') ?>">
                                        #<?= htmlspecialchars((string)$pid, ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars((string)$pnom, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn">Lier les produits</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
</div>

<div class="modale" id="modale-suppression" role="dialog" aria-modal="true" aria-labelledby="modale-titre">
    <div class="modale-contenu">
        <h3 class="modale-titre" id="modale-titre">Confirmer la suppression</h3>
        <p class="modale-texte">Cette action est irréversible. Voulez-vous vraiment supprimer cet utilisateur ?</p>
        <div class="modale-actions">
            <button class="compte-btn compte-btn--secondary" type="button" id="annuler-suppression">Annuler</button>
            <button class="compte-btn compte-btn--danger-solid" type="button" id="confirmer-suppression">Oui, supprimer</button>
        </div>
    </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const modale = document.getElementById("modale-suppression");
    // Formulaire en attente de confirmation (un par ligne du tableau)
    let formulaire = null;

    document.querySelectorAll(".form-suppression-utilisateur").forEach((form) => {
      form.addEventListener("submit", (event) => {
        event.preventDefault();
        formulaire = form;
        modale.classList.add("is-open");
      });
    });

    document.getElementById("annuler-suppression").addEventListener("click", () => {
      modale.classList.remove("is-open");
    });

    modale.addEventListener("click", (event) => {
      if (event.target === modale) {
        modale.classList.remove("is-open");
      }
    });

    document.getElementById("confirmer-suppression").addEventListener("click", () => {
      modale.classList.remove("is-open");
      if (formulaire) {
        formulaire.submit();
      }
    });
  });
</script>
</body>
