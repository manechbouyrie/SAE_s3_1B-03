<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * La classe Produit est définie dans Items.php.
 */
final class ProduitTest extends TestCase
{
    public function testLeConstructeurInitialiseTousLesChamps(): void
    {
        $produit = new Produit(
            42,
            'Sac à main',
            89.90,
            'Sacs',
            'Noir',
            'Très beau sac',
            '2026-01-15',
            'Cuir',
            120,
            4.5,
            8
        );

        $this->assertSame(42, $produit->getId());
        $this->assertSame('Sac à main', $produit->getNom());
        $this->assertSame(89.90, $produit->getPrix());
        $this->assertSame('Sacs', $produit->getNomCategorie());
        $this->assertSame('Noir', $produit->getColoris());
        $this->assertSame('Très beau sac', $produit->getCommentaire());
        $this->assertSame('2026-01-15', $produit->getDteAjout());
        $this->assertSame('Cuir', $produit->getMatiere());
        $this->assertSame(120, $produit->getNbrAchat());
        $this->assertSame(4.5, $produit->getNote());
        $this->assertSame(8, $produit->getStock());
    }

    public function testUnProduitEnRuptureDeStockAUnStockNul(): void
    {
        $produit = $this->creerProduit(['stock' => 0]);

        $this->assertSame(0, $produit->getStock());
    }

    public function testLePrixDecimalNEstPasArrondi(): void
    {
        $produit = $this->creerProduit(['prix' => 19.99]);

        $this->assertSame(19.99, $produit->getPrix());
    }

    public function testUnProduitSansAchatNiNotePeutEtreCree(): void
    {
        $produit = $this->creerProduit(['nbrAchat' => 0, 'note' => 0.0]);

        $this->assertSame(0, $produit->getNbrAchat());
        $this->assertSame(0.0, $produit->getNote());
    }

    public function testDeuxProduitsSontIndependants(): void
    {
        $a = $this->creerProduit(['id' => 1, 'nom' => 'A']);
        $b = $this->creerProduit(['id' => 2, 'nom' => 'B']);

        $this->assertSame(1, $a->getId());
        $this->assertSame(2, $b->getId());
        $this->assertSame('A', $a->getNom());
        $this->assertSame('B', $b->getNom());
    }

    /**
     * @param array<string, mixed> $surcharges
     */
    private function creerProduit(array $surcharges = []): Produit
    {
        $d = array_merge([
            'id'        => 1,
            'nom'       => 'Produit test',
            'prix'      => 10.0,
            'categorie' => 'Divers',
            'coloris'   => 'Bleu',
            'commentaire' => '',
            'dteAjout'  => '2026-01-01',
            'matiere'   => 'Coton',
            'nbrAchat'  => 0,
            'note'      => 0.0,
            'stock'     => 5,
        ], $surcharges);

        return new Produit(
            $d['id'], $d['nom'], $d['prix'], $d['categorie'], $d['coloris'],
            $d['commentaire'], $d['dteAjout'], $d['matiere'], $d['nbrAchat'], $d['note'], $d['stock']
        );
    }
}
