<link rel="stylesheet" href="/CSS/historique.css">
<?php
$libellesEtat = ['COMMANDE' => 'Commandée', 'PREPARE' => 'En préparation', 'LIVRE' => 'Livrée', 'FINI' => 'Terminée'];
?>
<main id="historique" aria-labelledby="historique-title">
    <h1 id="historique-title">Mes commandes</h1>

    <?php if (empty($commandes)): ?>
        <div class="historique-vide">
            <p>Vous n'avez pas encore passé de commande.</p>
            <a class="historique-btn" href="index.php?route=catalogue">Découvrir le catalogue</a>
        </div>
    <?php else: ?>
        <?php foreach ($commandes as $numero => $commande): ?>
            <section class="historique-carte" aria-labelledby="commande-<?= (int) $numero ?>">
                <div class="historique-entete">
                    <h2 id="commande-<?= (int) $numero ?>">Commande n° <?= (int) $numero ?></h2>
                    <span class="historique-etat"><?= htmlspecialchars($libellesEtat[$commande['etat']] ?? $commande['etat'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <p class="historique-infos">
                    Passée le <?= date('d/m/Y', strtotime($commande['date'])) ?> —
                    livraison : <?= htmlspecialchars($commande['adresse'], ENT_QUOTES, 'UTF-8') ?>
                </p>
                <ul class="historique-lignes">
                    <?php foreach ($commande['lignes'] as $ligne): ?>
                        <li>
                            <span><?= (int) $ligne['qte'] ?> × <?= htmlspecialchars($ligne['nom'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="historique-montant"><?= number_format($ligne['qte'] * $ligne['prixUnitaire'], 2, ',', ' ') ?> €</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="historique-total">
                    <strong>Total</strong>
                    <span class="historique-montant"><?= number_format($commande['total'], 2, ',', ' ') ?> €</span>
                </p>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>
</main>
