<?php

declare(strict_types=1);

final class ModeleCommandeTest extends BaseModeleTestCase
{
    use LecturePanierTests; // getArticles()

    protected function modele(): object
    {
        return new modeleCommande();
    }
}
