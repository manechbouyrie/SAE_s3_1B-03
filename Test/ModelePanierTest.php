<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

final class ModelePanierTest extends BaseModeleTestCase
{
    use LecturePanierTests; // getArticles()

    protected function modele(): object
    {
        return new modelePanier();
    }

    /**
     * Utilisateur 5 : panier 10 (produit 1 ×2, produit 2 ×4)
     * Utilisateur 6 : panier 11 (produit 1 ×7)
     */
    private function preparerDeuxPaniers(): void
    {
        $this->insererProduit(1);
        $this->insererProduit(2);
        $this->insererPanier(10, 5);
        $this->insererLignePanier(10, 1, 2);
        $this->insererLignePanier(10, 2, 4);
        $this->insererPanier(11, 6);
        $this->insererLignePanier(11, 1, 7);
    }

    // ---------------------------------------------------------------- updateQuantite

    public function testUpdateQuantiteModifieLaQuantiteDeLaLigne(): void
    {
        $this->preparerDeuxPaniers();

        $resultat = $this->modele()->updateQuantite(5, 1, 9);

        $this->assertTrue($resultat);
        $this->assertSame([1 => 9, 2 => 4], $this->quantitesDuPanier(10));
    }

    public function testUpdateQuantiteNeToucheNiLesAutresProduitsNiLesAutresUtilisateurs(): void
    {
        $this->preparerDeuxPaniers();

        $this->modele()->updateQuantite(5, 1, 9);

        $this->assertSame(4, $this->quantitesDuPanier(10)[2]);
        $this->assertSame([1 => 7], $this->quantitesDuPanier(11));
    }

    #[DataProvider('quantitesNullesOuNegatives')]
    public function testUpdateQuantiteAvecUneQuantiteNulleOuNegativeSupprimeLaLigne(int $quantite): void
    {
        $this->preparerDeuxPaniers();

        $this->modele()->updateQuantite(5, 1, $quantite);

        $this->assertSame([2 => 4], $this->quantitesDuPanier(10));
        $this->assertSame([1 => 7], $this->quantitesDuPanier(11));
    }

    public static function quantitesNullesOuNegatives(): array
    {
        return ['zéro' => [0], 'négative' => [-3]];
    }

    // ---------------------------------------------------------------- removeArticle

    public function testRemoveArticleSupprimeSeulementLaLigneVisee(): void
    {
        $this->preparerDeuxPaniers();

        $resultat = $this->modele()->removeArticle(5, 2);

        $this->assertTrue($resultat);
        $this->assertSame([1 => 2], $this->quantitesDuPanier(10));
        $this->assertSame([1 => 7], $this->quantitesDuPanier(11));
    }

    // ---------------------------------------------------------------- viderPanier

    public function testViderPanierSupprimeToutesLesLignesDeLUtilisateurSeulement(): void
    {
        $this->preparerDeuxPaniers();

        $resultat = $this->modele()->viderPanier(5);

        $this->assertTrue($resultat);
        $this->assertSame([], $this->quantitesDuPanier(10));
        $this->assertSame([1 => 7], $this->quantitesDuPanier(11));
    }

    // ---------------------------------------------------------------- pannes

    public static function operationsDeModification(): array
    {
        return [
            'updateQuantite' => ['updateQuantite', [5, 1, 3]],
            'removeArticle'  => ['removeArticle', [5, 1]],
            'viderPanier'    => ['viderPanier', [5]],
        ];
    }

    /**
     * Comportement actuel : l'erreur est avalée et la méthode répond true.
     * (L'appelant ne peut donc pas savoir qu'une modification a échoué.)
     */
    #[DataProvider('operationsDeModification')]
    public function testSansBaseLesModificationsNeLeventPasDException(string $methode, array $arguments): void
    {
        $this->simulerAbsenceDeBase();

        $this->assertTrue($this->modele()->$methode(...$arguments));
    }

    #[DataProvider('operationsDeModification')]
    public function testEnCasDErreurSqlLesModificationsNeLeventPasDException(string $methode, array $arguments): void
    {
        $this->simulerPanneDeBase();

        $this->assertTrue($this->modele()->$methode(...$arguments));
    }
}
