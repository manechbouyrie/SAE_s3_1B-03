<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class CompteTest extends TestCase
{
    public function testLeConstructeurInitialiseTousLesChamps(): void
    {
        $compte = new Compte(7, 'Dupont', 'Marie', 'marie.dupont@example.com', '0612345678', 150);

        $this->assertSame(7, $compte->getId());
        $this->assertSame('Dupont', $compte->getNom());
        $this->assertSame('Marie', $compte->getPrenom());
        $this->assertSame('marie.dupont@example.com', $compte->getEmail());
        $this->assertSame('0612345678', $compte->getNumeroTelephone());
        $this->assertSame(150, $compte->getPtsFidelite());
    }

    /**
     * Le téléphone doit rester une chaîne : un entier perdrait le 0 initial.
     */
    public function testLeNumeroDeTelephoneConserveLeZeroInitial(): void
    {
        $compte = new Compte(1, 'Martin', 'Paul', 'paul@example.com', '0123456789', 0);

        $this->assertSame('0123456789', $compte->getNumeroTelephone());
    }

    public function testUnCompteNeufPeutAvoirZeroPointDeFidelite(): void
    {
        $compte = new Compte(1, 'Martin', 'Paul', 'paul@example.com', '0123456789', 0);

        $this->assertSame(0, $compte->getPtsFidelite());
    }

    public function testLesCaracteresAccentuesSontConserves(): void
    {
        $compte = new Compte(2, 'Lefèvre', 'Zoé', 'zoe@example.com', '0600000000', 10);

        $this->assertSame('Lefèvre', $compte->getNom());
        $this->assertSame('Zoé', $compte->getPrenom());
    }
}
