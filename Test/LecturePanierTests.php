<?php

declare(strict_types=1);

/**
 * Tests communs à modelePanier::getArticles() et modeleCommande::getArticles(),
 * deux méthodes identiques dans le code actuel.
 *
 * À utiliser dans une classe qui étend BaseModeleTestCase et implémente modele().
 */
trait LecturePanierTests
{
    abstract protected function modele(): object;

    public function testLePanierContientLesProduitsEtLesQuantitesDeLUtilisateur(): void
    {
        $this->insererProduit(1, ['nom' => 'Ballon', 'prix' => 24.9]);
        $this->insererProduit(2);
        $this->insererProduit(3);
        $this->insererPanier(10, 5);
        $this->insererLignePanier(10, 1, 2);
        $this->insererLignePanier(10, 3, 4);
        $this->insererPanier(11, 6);          // panier d'un autre utilisateur
        $this->insererLignePanier(11, 2, 1);

        $panier = $this->modele()->getArticles(5);

        $this->assertInstanceOf(Panier::class, $panier);

        $ids = array_keys($panier->getArticles());
        sort($ids);
        $this->assertSame([1, 3], $ids);

        $quantites = $panier->getQuantites();
        ksort($quantites);
        $this->assertSame([1 => 2, 3 => 4], $quantites);

        $this->assertInstanceOf(Produit::class, $panier->getArticles()[1]);
        $this->assertSame('Ballon', $panier->getArticles()[1]->getNom());
        $this->assertSame(24.9, $panier->getArticles()[1]->getPrix());
    }

    public function testUnUtilisateurSansLigneADesPanierVide(): void
    {
        $this->insererProduit(1);
        $this->insererPanier(10, 5);

        $this->assertTrue($this->modele()->getArticles(5)->isEmpty());
        $this->assertTrue($this->modele()->getArticles(999)->isEmpty());
    }

    /** Comportement actuel : sans base, le modèle renvoie 5 produits d'exemple (quantité 1). */
    public function testSansBaseLePanierContientLesProduitsDExemple(): void
    {
        $this->simulerAbsenceDeBase();

        $this->assertPanierDExemple($this->modele()->getArticles(5));
    }

    /** Comportement actuel : en cas d'erreur SQL, le modèle renvoie les produits d'exemple. */
    public function testEnCasDErreurSqlLePanierContientLesProduitsDExemple(): void
    {
        $this->simulerPanneDeBase();

        $this->assertPanierDExemple($this->modele()->getArticles(5));
    }

    private function assertPanierDExemple(mixed $panier): void
    {
        $this->assertInstanceOf(Panier::class, $panier);
        $this->assertSame([1, 2, 3, 4, 5], array_keys($panier->getArticles()));
        $this->assertSame([1 => 1, 2 => 1, 3 => 1, 4 => 1, 5 => 1], $panier->getQuantites());
    }
}
