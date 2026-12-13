<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class PanierTest extends TestCase
{
    public function testUnNouveauPanierEstVide(): void
    {
        $panier = new Panier();

        $this->assertTrue($panier->isEmpty());
        $this->assertSame([], $panier->getArticles());
        $this->assertSame([], $panier->getQuantites());
    }

    public function testAjouterUnArticleRendLePanierNonVide(): void
    {
        $panier = new Panier();

        $panier->ajouterArticle($this->produit(1));

        $this->assertFalse($panier->isEmpty());
    }

    public function testAjouterUnArticleSansQuantiteAjouteUneUnite(): void
    {
        $panier = new Panier();
        $produit = $this->produit(1);

        $panier->ajouterArticle($produit);

        $this->assertCount(1, $panier->getArticles());
        $this->assertSame($produit, $panier->getArticles()[1]);
        $this->assertSame([1 => 1], $panier->getQuantites());
    }

    public function testAjouterUnArticleAvecUneQuantiteExplicite(): void
    {
        $panier = new Panier();

        $panier->ajouterArticle($this->produit(1), 3);

        $this->assertSame([1 => 3], $panier->getQuantites());
    }

    public function testAjouterLeMemeArticleCumuleLesQuantitesSansDoublon(): void
    {
        $panier = new Panier();
        $produit = $this->produit(1);

        $panier->ajouterArticle($produit, 2);
        $panier->ajouterArticle($produit, 3);
        $panier->ajouterArticle($produit);

        $this->assertCount(1, $panier->getArticles());
        $this->assertSame([1 => 6], $panier->getQuantites());
    }

    public function testDeuxProduitsDifferentsONtChacunLeurQuantite(): void
    {
        $panier = new Panier();
        $a = $this->produit(10);
        $b = $this->produit(20);

        $panier->ajouterArticle($a, 2);
        $panier->ajouterArticle($b, 5);

        $this->assertCount(2, $panier->getArticles());
        $this->assertSame($a, $panier->getArticles()[10]);
        $this->assertSame($b, $panier->getArticles()[20]);
        $this->assertSame([10 => 2, 20 => 5], $panier->getQuantites());
    }

    public function testAjouterUnProduitDejaPresentConserveLaPremiereInstance(): void
    {
        $panier = new Panier();
        $premier = $this->produit(1, 'Premier');
        $doublon = $this->produit(1, 'Doublon');

        $panier->ajouterArticle($premier);
        $panier->ajouterArticle($doublon);

        $this->assertSame($premier, $panier->getArticles()[1]);
        $this->assertSame([1 => 2], $panier->getQuantites());
    }

    public function testLeConstructeurAccepteUnContenuInitial(): void
    {
        $produit = $this->produit(5);
        $panier = new Panier([5 => $produit], [5 => 4]);

        $this->assertFalse($panier->isEmpty());
        $this->assertSame([5 => $produit], $panier->getArticles());
        $this->assertSame([5 => 4], $panier->getQuantites());
    }

    public function testAjouterSurUnPanierPrerempliIncrementeLaQuantiteExistante(): void
    {
        $produit = $this->produit(5);
        $panier = new Panier([5 => $produit], [5 => 4]);

        $panier->ajouterArticle($produit, 2);

        $this->assertSame([5 => 6], $panier->getQuantites());
        $this->assertCount(1, $panier->getArticles());
    }

    public function testSetArticlesRemplaceLesArticles(): void
    {
        $panier = new Panier();
        $produit = $this->produit(3);

        $panier->setArticles([3 => $produit]);

        $this->assertSame([3 => $produit], $panier->getArticles());
        $this->assertFalse($panier->isEmpty());
    }

    public function testSetQuantitesRemplaceLesQuantites(): void
    {
        $panier = new Panier();

        $panier->setQuantites([3 => 7]);

        $this->assertSame([3 => 7], $panier->getQuantites());
    }

    public function testRemplacerLesArticlesParUnTableauVideRendLePanierVide(): void
    {
        $panier = new Panier();
        $panier->ajouterArticle($this->produit(1));

        $panier->setArticles([]);

        $this->assertTrue($panier->isEmpty());
    }

    public function testAjouterAvecUnObjetQuiNEstPasUnProduitLeveUneTypeError(): void
    {
        $panier = new Panier();

        $this->expectException(TypeError::class);

        $panier->ajouterArticle('pas un produit');
    }

    public function testAjouterAvecUneQuantiteNonEntiereLeveUneTypeError(): void
    {
        $panier = new Panier();

        $this->expectException(TypeError::class);

        $panier->ajouterArticle($this->produit(1), 'beaucoup');
    }

    private function produit(int $id, string $nom = 'Produit test'): Produit
    {
        return new Produit($id, $nom, 10.0, 'Divers', 'Bleu', '', '2026-01-01', 'Coton', 0, 0.0, 5);
    }
}
