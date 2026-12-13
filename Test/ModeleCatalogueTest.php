<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

final class ModeleCatalogueTest extends BaseModeleTestCase
{
    private function peuplerCatalogue(): void
    {
        $this->insererProduit(101, ['nom' => 'Ballon rose', 'prix' => 20.0, 'NomCategorie' => 'Initiation',
            'Coloris' => 'Rose', 'Matiere' => 'PVC', 'Commentaire' => 'Souple', 'DteAjout' => '2026-01-10']);
        $this->insererProduit(102, ['nom' => 'Ruban satin', 'prix' => 15.0, 'NomCategorie' => 'Competition',
            'Coloris' => 'Bleu', 'Matiere' => 'Satin', 'Commentaire' => 'Leger', 'DteAjout' => '2026-03-05']);
        $this->insererProduit(103, ['nom' => 'Corde jaune', 'prix' => 10.0, 'NomCategorie' => 'Initiation',
            'Coloris' => 'Jaune', 'Matiere' => 'Nylon', 'Commentaire' => 'Ajustable', 'DteAjout' => '2026-02-01']);
        $this->insererProduit(104, ['nom' => 'Massues', 'prix' => 30.0, 'NomCategorie' => 'Collection',
            'Coloris' => 'Violet', 'Matiere' => 'Plastique', 'Commentaire' => 'Tres robustes', 'DteAjout' => '2026-02-20']);
        $this->insererSolde(102);
        $this->insererSolde(104);
    }

    // ================================================================ getListItems()

    public function testGetListItemsRetourneTousLesProduitsDeLaBase(): void
    {
        $this->peuplerCatalogue();

        $produits = (new modeleCatalogue())->getListItems();

        $this->assertCount(4, $produits);
        $this->assertContainsOnlyInstancesOf(Produit::class, $produits);
        $this->assertSame([101, 102, 103, 104], $this->ids($produits));
    }

    public function testGetListItemsConstruitChaqueProduitAvecSesColonnes(): void
    {
        $this->insererProduit(101, [
            'nom' => 'Ballon rose', 'prix' => 20.5, 'NomCategorie' => 'Initiation', 'Coloris' => 'Rose',
            'Commentaire' => 'Souple', 'DteAjout' => '2026-01-10', 'Matiere' => 'PVC',
            'NbrAchat' => 12, 'Note' => 4.5, 'Stock' => 8,
        ]);

        $produit = (new modeleCatalogue())->getListItems()[0];

        $this->assertSame(101, $produit->getId());
        $this->assertSame('Ballon rose', $produit->getNom());
        $this->assertSame(20.5, $produit->getPrix());
        $this->assertSame('Initiation', $produit->getNomCategorie());
        $this->assertSame('Rose', $produit->getColoris());
        $this->assertSame('Souple', $produit->getCommentaire());
        $this->assertSame('2026-01-10', $produit->getDteAjout());
        $this->assertSame('PVC', $produit->getMatiere());
        $this->assertSame(12, $produit->getNbrAchat());
        $this->assertSame(4.5, $produit->getNote());
        $this->assertSame(8, $produit->getStock());
    }

    /** Comportement actuel : catalogue vide → 5 produits d'exemple. */
    public function testGetListItemsAvecUnCatalogueVideRetourneLesProduitsDExemple(): void
    {
        $this->assertSame([1, 2, 3, 4, 5], $this->ids((new modeleCatalogue())->getListItems()));
    }

    public function testGetListItemsSansBaseRetourneLesProduitsDExemple(): void
    {
        $this->simulerAbsenceDeBase();

        $this->assertSame([1, 2, 3, 4, 5], $this->ids((new modeleCatalogue())->getListItems()));
    }

    public function testGetListItemsEnCasDErreurSqlRetourneLesProduitsDExemple(): void
    {
        $this->simulerPanneDeBase();

        $this->assertSame([1, 2, 3, 4, 5], $this->ids((new modeleCatalogue())->getListItems()));
    }

    // ================================================================ getListItemsTrier()
    // Les filtres sont lus dans $_GET : recherche, prix_min + prix_max, categorie,
    // nouveaute, soldes, orderby.

    public function testTrierSansBaseRetourneLesProduitsDExempleTries(): void
    {
        $this->simulerAbsenceDeBase();

        $this->assertSame([2, 3, 4, 5], $this->ids((new modeleCatalogue())->getListItemsTrier()));
    }

    public function testTrierEnCasDErreurSqlRetourneLesProduitsDExempleTries(): void
    {
        $this->simulerPanneDeBase();

        $this->assertSame([2, 3, 4, 5], $this->ids((new modeleCatalogue())->getListItemsTrier()));
    }

    public function testTrierSansFiltreRetourneTousLesProduits(): void
    {
        $this->peuplerCatalogue();

        $produits = (new modeleCatalogue())->getListItemsTrier();

        $this->assertSame([101, 102, 103, 104], $this->ids($produits));
    }

    public function testTrierFiltreParCategorie(): void
    {
        $this->peuplerCatalogue();
        $_GET['categorie'] = 'Initiation';

        $this->assertSame([101, 103], $this->ids((new modeleCatalogue())->getListItemsTrier()));
    }

    public function testTrierFiltreParFourchetteDePrix(): void
    {
        $this->peuplerCatalogue();
        $_GET['prix_min'] = '12';
        $_GET['prix_max'] = '25';

        $this->assertSame([101, 102], $this->ids((new modeleCatalogue())->getListItemsTrier()));
    }

    public function testTrierFiltreLesProduitsEnSoldes(): void
    {
        $this->peuplerCatalogue();
        $_GET['soldes'] = '1';

        $this->assertSame([102, 104], $this->ids((new modeleCatalogue())->getListItemsTrier()));
    }

    #[DataProvider('recherches')]
    public function testTrierRechercheDansLesChampsTexteSansTenirCompteDeLaCasse(string $recherche, array $attendus): void
    {
        $this->peuplerCatalogue();
        $_GET['recherche'] = $recherche;

        $this->assertSame($attendus, $this->ids((new modeleCatalogue())->getListItemsTrier()));
    }

    public static function recherches(): array
    {
        return [
            'nom'              => ['ballon', [101]],
            'nom en majuscules' => ['BALLON', [101]],
            'coloris'          => ['violet', [104]],
            'matière'          => ['nylon', [103]],
            'catégorie'        => ['competition', [102]],
            'commentaire'      => ['robustes', [104]],
        ];
    }

    public function testTrierLesFiltresSeCombinent(): void
    {
        $this->peuplerCatalogue();
        $_GET['categorie'] = 'Initiation';
        $_GET['prix_min'] = '11';
        $_GET['prix_max'] = '100';

        $this->assertSame([101], $this->ids((new modeleCatalogue())->getListItemsTrier()));
    }

    public function testTrierNouveauteClasseDuPlusRecentAuPlusAncien(): void
    {
        $this->peuplerCatalogue();
        $_GET['nouveaute'] = '1';

        $produits = (new modeleCatalogue())->getListItemsTrier();

        $this->assertSame([102, 104, 103, 101], array_map(static fn(Produit $p) => $p->getId(), $produits));
    }

    public function testTrierOrderbyPrixClasseParPrixCroissant(): void
    {
        $this->peuplerCatalogue();
        $_GET['orderby'] = 'prix';

        $produits = (new modeleCatalogue())->getListItemsTrier();

        $this->assertSame([103, 102, 101, 104], array_map(static fn(Produit $p) => $p->getId(), $produits));
    }

    /**
     * Une recherche réussie sans résultat doit donner une liste vide, pas des produits d'exemple.
     */
    public function testTrierUneRechercheSansResultatRetourneUneListeVide(): void
    {
        $this->peuplerCatalogue();
        $_GET['recherche'] = 'introuvable';

        $this->assertSame([], (new modeleCatalogue())->getListItemsTrier());
    }

    public function testTrierUneApostropheDansLaRechercheNeCasseRien(): void
    {
        $this->peuplerCatalogue();
        $_GET['recherche'] = "l'ballon";

        $this->assertSame([], (new modeleCatalogue())->getListItemsTrier());
    }

    public function testTrierOrderbyNEstPasVulnerableAUneInjectionSql(): void
    {
        $this->peuplerCatalogue();
        $_GET['orderby'] = 'prix; DROP TABLE Produit';

        (new modeleCatalogue())->getListItemsTrier();

        $this->assertSame(4, $this->compter('Produit'));
    }
}
