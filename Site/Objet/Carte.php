<?php

class Carte
{
    public function __construct(
        private string $numero,
        private string $dateLimite
    ) {
    }

    public function getNumero(): string
    {
        return $this->numero;
    }

    public function getDateLimite(): string
    {
        return $this->dateLimite;
    }

    public function getNumeroMasque(): string
    {
        $chiffres = preg_replace('/\D+/', '', $this->numero) ?? '';
        if (strlen($chiffres) <= 4) {
            return $chiffres;
        }

        $fin = substr($chiffres, -4);
        return '•••• •••• •••• ' . $fin;
    }
}