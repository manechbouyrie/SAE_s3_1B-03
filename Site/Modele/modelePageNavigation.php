<?php
class modelePageNavigation {
    private const TITRES = [
        'recherche' => 'Recherche',
        'panier' => 'Panier',
        'compte' => 'Mon compte',
        'commandes' => 'Mes commandes',
    ];

    public function getTitre(string $route): string {
        return self::TITRES[$route] ?? 'Page';
    }
}
?>