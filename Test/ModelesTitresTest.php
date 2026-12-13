<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Modèles sans base de données : simples fournisseurs de titres.
 */
final class ModelesTitresTest extends TestCase
{
    #[DataProvider('modelesAvecTitre')]
    public function testGetTitreRetourneLeTitreDeLaPage(string $classe, string $titreAttendu): void
    {
        $this->assertSame($titreAttendu, (new $classe())->getTitre());
    }

    public static function modelesAvecTitre(): array
    {
        return [
            'initiation'  => ['modeleInitiation', 'Initiation'],
            'accessoire'  => ['modeleAccessoire', 'Accessoire'],
            'compétition' => ['modeleCompetition', 'Compétition'],
        ];
    }

    #[DataProvider('routesConnues')]
    public function testLaNavigationConnaitLesTitresDesRoutes(string $route, string $titreAttendu): void
    {
        $this->assertSame($titreAttendu, (new modelePageNavigation())->getTitre($route));
    }

    public static function routesConnues(): array
    {
        return [
            'recherche' => ['recherche', 'Recherche'],
            'panier'    => ['panier', 'Panier'],
            'compte'    => ['compte', 'Mon compte'],
            'commandes' => ['commandes', 'Mes commandes'],
        ];
    }

    #[DataProvider('routesInconnues')]
    public function testUneRouteInconnueDonneLeTitreParDefaut(string $route): void
    {
        $this->assertSame('Page', (new modelePageNavigation())->getTitre($route));
    }

    public static function routesInconnues(): array
    {
        return [
            'inexistante'      => ['nimportequoi'],
            'chaîne vide'      => [''],
            'casse différente' => ['Panier'],
        ];
    }
}
