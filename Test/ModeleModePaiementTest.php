<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

final class ModeleModePaiementTest extends BaseModeleTestCase
{
    // ================================================================ getCarteById()

    /**
     * Suppose une table Carte(IdCarte, IdCompte, Numero, DateLimite) : à adapter dans
     * BaseModeleTestCase::creerSchema() si vos colonnes portent d'autres noms.
     */
    public function testGetCarteByIdRetourneLaCarteDuCompte(): void
    {
        $this->insererCarte(1, 7, '4970123456789012', '12/28');

        $carte = (new modeleModePaiement())->getCarteById(7);

        $this->assertInstanceOf(Carte::class, $carte);
        $this->assertSame('4970123456789012', $carte->getNumero());
        $this->assertSame('12/28', $carte->getDateLimite());
    }

    public function testGetCarteByIdNeRetournePasLaCarteDUnAutreCompte(): void
    {
        $this->insererCarte(1, 7, '4970123456789012', '12/28');
        $this->insererCarte(2, 8, '5555666677778888', '01/30');

        $carte = (new modeleModePaiement())->getCarteById(8);

        $this->assertSame('5555666677778888', $carte->getNumero());
    }

    public static function casSansCarte(): array
    {
        return ['compte sans carte' => ['sansCarte'], 'sans base' => ['sansBase'], 'erreur SQL' => ['panne']];
    }

    /**
     * Quel que soit le cas d'échec, une méthode getCarteById ne doit jamais renvoyer une Adresse
     * (c'est le cas dans le code actuel).
     */
    #[DataProvider('casSansCarte')]
    public function testGetCarteByIdNeRetourneJamaisUneAdresse(string $cas): void
    {
        match ($cas) {
            'sansBase' => $this->simulerAbsenceDeBase(),
            'panne'    => $this->simulerPanneDeBase(),
            default    => null,
        };

        $this->assertNotInstanceOf(Adresse::class, (new modeleModePaiement())->getCarteById(7));
    }

    // ================================================================ creerCommande()

    private function panier(array $lignes): Panier
    {
        $panier = new Panier();
        foreach ($lignes as $idProduit => [$prix, $quantite]) {
            $panier->ajouterArticle($this->produitObjet($idProduit, $prix), $quantite);
        }

        return $panier;
    }

    private function commander(Panier $panier): mixed
    {
        return (new modeleModePaiement())->creerCommande(5, '12 rue des Lilas', '3 rue Verte', 'marie@example.com', $panier);
    }

    public function testCreerCommandeEnregistreLaCommande(): void
    {
        $numero = $this->commander($this->panier([1 => [24.9, 2]]));

        $commandes = $this->lire('SELECT * FROM Commande');
        $this->assertCount(1, $commandes);
        $this->assertSame((int) $numero, $commandes[0]['numeroCommande']);
        $this->assertSame(5, $commandes[0]['IdUser']);
        $this->assertSame('Payée', $commandes[0]['Etat']);
        $this->assertSame('12 rue des Lilas', $commandes[0]['AdrLivraison']);
        $this->assertSame('3 rue Verte', $commandes[0]['AdrFacturation']);
        $this->assertSame('marie@example.com', $commandes[0]['Contact']);
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}/', (string) $commandes[0]['DateCommande']);
    }

    public function testCreerCommandeEnregistreUneLigneParProduitAvecQuantiteEtPrix(): void
    {
        $numero = $this->commander($this->panier([1 => [24.9, 2], 2 => [18.5, 1]]));

        $lignes = $this->lire(
            'SELECT IdProduit, qte, prixUnitaire FROM LigneCommande WHERE numeroCommande = ? ORDER BY IdProduit',
            [$numero]
        );

        $this->assertSame([
            ['IdProduit' => 1, 'qte' => 2, 'prixUnitaire' => 24.9],
            ['IdProduit' => 2, 'qte' => 1, 'prixUnitaire' => 18.5],
        ], $lignes);
    }

    public function testCreerCommandeRetourneLeNumeroDeLaCommandeCreee(): void
    {
        $premier = $this->commander($this->panier([1 => [10.0, 1]]));
        $second  = $this->commander($this->panier([1 => [10.0, 1]]));

        $this->assertSame(1, (int) $premier);
        $this->assertSame(2, (int) $second);
        $this->assertSame(1, $this->compter('LigneCommande', 'numeroCommande = 2'));
    }

    public function testCreerCommandeIgnoreLesLignesDeQuantiteNulle(): void
    {
        $panier = new Panier(
            [1 => $this->produitObjet(1), 2 => $this->produitObjet(2)],
            [1 => 0, 2 => 3]
        );

        $this->commander($panier);

        $this->assertSame([['IdProduit' => 2, 'qte' => 3]], $this->lire('SELECT IdProduit, qte FROM LigneCommande'));
    }

    public function testCreerCommandeAvecUnPanierVideRetourneNullEtNEnregistreRien(): void
    {
        $resultat = $this->commander(new Panier());

        $this->assertNull($resultat);
        $this->assertSame(0, $this->compter('Commande'));
    }

    /** Comportement actuel : sans base, la méthode renvoie la chaîne "0". */
    public function testCreerCommandeSansBaseRetourneZero(): void
    {
        $this->simulerAbsenceDeBase();

        $this->assertSame('0', $this->commander($this->panier([1 => [10.0, 1]])));
    }

    public function testCreerCommandeAnnuleToutSiUneLigneNePeutPasEtreEnregistree(): void
    {
        $this->pdo->exec('DROP TABLE LigneCommande');

        $resultat = $this->commander($this->panier([1 => [10.0, 1]]));

        $this->assertNull($resultat);
        $this->assertSame(0, $this->compter('Commande'), 'aucune commande orpheline ne doit rester');
    }
}
