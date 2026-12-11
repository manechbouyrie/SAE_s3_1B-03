<?php

class Panier {
    private array $articles, $quantites;

    public function __construct(array $articles = [], array $quantites = []) {
        $this->articles = $articles;
        $this->quantites = $quantites;
    }

    public function ajouterArticle(Produit $produit, int $quantite = 1): void {
        $idProduit = $produit->getId();
        if (isset($this->articles[$idProduit])) {
            $this->quantites[$idProduit] += $quantite;
        } else {
            $this->articles[$idProduit] = $produit;
            $this->quantites[$idProduit] = $quantite;
        }
    }

    public function isEmpty(): bool {
        return empty($this->articles);
    }

    public function getArticles(): array {
        return $this->articles;
    }

    public function getQuantites(): array {
        return $this->quantites;
    }

    public function setArticles(array $articles): void {
        $this->articles = $articles;
    }

    public function setQuantites(array $quantites): void {
        $this->quantites = $quantites;
    }
}