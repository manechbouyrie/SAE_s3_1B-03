<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

/**
 * getAdresseByCompteId() est dupliquée à l'identique dans modeleLivraison, modeleCompte et
 * modeleConnexion : les mêmes tests sont donc exécutés sur les trois classes.
 */
final class ModelesAdresseParCompteTest extends BaseModeleTestCase
{
    public static function modeles(): array
    {
        return [
            'modeleLivraison' => ['modeleLivraison'],
            'modeleCompte'    => ['modeleCompte'],
            'modeleConnexion' => ['modeleConnexion'],
        ];
    }

    #[DataProvider('modeles')]
    public function testRetourneLAdresseDuCompte(string $classe): void
    {
        $this->insererAdresse(3, 7, '12 rue des Lilas', '31170', 'Tournefeuille', 'France');

        $adresse = (new $classe())->getAdresseByCompteId(7);

        $this->assertInstanceOf(Adresse::class, $adresse);
        $this->assertSame(3, $adresse->getId());
        $this->assertSame('12 rue des Lilas', $adresse->getAdresse());
        $this->assertSame('31170', $adresse->getCodePostal());
        $this->assertSame('Tournefeuille', $adresse->getVille());
        $this->assertSame('France', $adresse->getPays());
    }

    #[DataProvider('modeles')]
    public function testNeRetournePasLAdresseDUnAutreCompte(string $classe): void
    {
        $this->insererAdresse(3, 7, '12 rue des Lilas');
        $this->insererAdresse(4, 8, '5 avenue Foch', '75016', 'Paris', 'France');

        $adresse = (new $classe())->getAdresseByCompteId(8);

        $this->assertSame(4, $adresse->getId());
        $this->assertSame('Paris', $adresse->getVille());
    }

    #[DataProvider('modeles')]
    public function testLesColonnesNullesSontRemplaceesParDesValeursParDefaut(string $classe): void
    {
        $this->insererAdresse(3, 7, '12 rue des Lilas', null, null, null);

        $adresse = (new $classe())->getAdresseByCompteId(7);

        $this->assertSame('12 rue des Lilas', $adresse->getAdresse());
        $this->assertSame('00000', $adresse->getCodePostal());
        $this->assertSame('Ville inconnue', $adresse->getVille());
        $this->assertSame('Pays inconnu', $adresse->getPays());
    }

    #[DataProvider('modeles')]
    public function testUnCompteSansAdresseRetourneUneAdresseVide(string $classe): void
    {
        $adresse = (new $classe())->getAdresseByCompteId(999);

        $this->assertAdresseVide($adresse);
    }

    #[DataProvider('modeles')]
    public function testEnCasDErreurSqlRetourneUneAdresseVide(string $classe): void
    {
        $this->simulerPanneDeBase();

        $this->assertAdresseVide((new $classe())->getAdresseByCompteId(7));
    }

    #[DataProvider('modeles')]
    public function testSansBaseRetourneUneAdresseVide(string $classe): void
    {
        $this->simulerAbsenceDeBase();

        $this->assertAdresseVide((new $classe())->getAdresseByCompteId(7));
    }

    private function assertAdresseVide(mixed $adresse): void
    {
        $this->assertInstanceOf(Adresse::class, $adresse);
        $this->assertSame(0, $adresse->getId());
        $this->assertSame('', $adresse->getAdresse());
        $this->assertSame('', $adresse->getCodePostal());
        $this->assertSame('', $adresse->getVille());
        $this->assertSame('', $adresse->getPays());
    }
}
