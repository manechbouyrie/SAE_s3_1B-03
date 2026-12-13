<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CarteTest extends TestCase
{
    private const MASQUE = '•••• •••• •••• ';

    public function testLeConstructeurInitialiseLesChamps(): void
    {
        $carte = new Carte('4970123456789012', '12/28');

        $this->assertSame('4970123456789012', $carte->getNumero());
        $this->assertSame('12/28', $carte->getDateLimite());
    }

    public function testGetNumeroRetourneLeNumeroBrutSansTransformation(): void
    {
        $carte = new Carte('4970 1234 5678 9012', '12/28');

        $this->assertSame('4970 1234 5678 9012', $carte->getNumero());
    }

    #[DataProvider('numerosAvecMasque')]
    public function testGetNumeroMasqueNeMontreQueLes4DerniersChiffres(string $numero, string $attendu): void
    {
        $carte = new Carte($numero, '12/28');

        $this->assertSame($attendu, $carte->getNumeroMasque());
    }

    public static function numerosAvecMasque(): array
    {
        return [
            '16 chiffres collés'     => ['4970123456789012', self::MASQUE . '9012'],
            '16 chiffres espacés'    => ['4970 1234 5678 9012', self::MASQUE . '9012'],
            '16 chiffres avec tirets' => ['4970-1234-5678-9012', self::MASQUE . '9012'],
            '15 chiffres (Amex)'     => ['378282246310005', self::MASQUE . '0005'],
            '5 chiffres (limite)'    => ['12345', self::MASQUE . '2345'],
            'lettres ignorées'       => ['49x70 1234 5678 9012', self::MASQUE . '9012'],
        ];
    }

    #[DataProvider('numerosCourts')]
    public function testUnNumeroDe4ChiffresOuMoinsEstRetourneTelQuel(string $numero, string $attendu): void
    {
        $carte = new Carte($numero, '12/28');

        $this->assertSame($attendu, $carte->getNumeroMasque());
    }

    public static function numerosCourts(): array
    {
        return [
            'exactement 4'       => ['1234', '1234'],
            '3 chiffres'         => ['123', '123'],
            'avec séparateurs'   => ['12 34', '1234'],
            'chaîne vide'        => ['', ''],
            'aucun chiffre'      => ['abcd', ''],
        ];
    }

    public function testLeNumeroMasqueNeContientPasLeNumeroComplet(): void
    {
        $carte = new Carte('4970123456789012', '12/28');
        $masque = $carte->getNumeroMasque();

        $this->assertStringNotContainsString('4970', $masque);
        $this->assertStringNotContainsString('1234', $masque);
        $this->assertStringNotContainsString('5678', $masque);
    }

    public function testLeMasqueNeModifiePasLeNumeroStocke(): void
    {
        $carte = new Carte('4970123456789012', '12/28');

        $carte->getNumeroMasque();

        $this->assertSame('4970123456789012', $carte->getNumero());
    }

    public function testLeConstructeurRefuseUnTypeInvalide(): void
    {
        $this->expectException(TypeError::class);

        new Carte([], '12/28');
    }
}
