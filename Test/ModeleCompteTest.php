<?php

declare(strict_types=1);

/**
 * Les requêtes sont jouées sur le schéma de modeleConnexion (clé de Compte = IdCompte,
 * mot de passe = MotDePasse), seul schéma cohérent avec getCompteByEmail().
 */
final class ModeleCompteTest extends BaseModeleTestCase
{
    // ================================================================ modifCompte()

    private function connecterUtilisateur(int $id = 7, int $points = 150): void
    {
        $_SESSION['user'] = new Compte($id, 'Ancien', 'Nom', 'ancien@example.com', '0600000000', $points);
    }

    public function testModifCompteMetAJourLaLigneEnBase(): void
    {
        $this->insererCompte(7, 'ancien@example.com');
        $this->insererCompte(8, 'autre@example.com');
        $this->connecterUtilisateur();

        (new modeleCompte())->modifCompte(7, 'Martin', 'Paul', 'paul@example.com', '0123456789');

        $this->assertSame(
            [['Nom' => 'Martin', 'Prenom' => 'Paul', 'Email' => 'paul@example.com', 'numeroTelephone' => '0123456789']],
            $this->lire('SELECT Nom, Prenom, Email, numeroTelephone FROM Compte WHERE IdCompte = 7')
        );
        $this->assertSame(
            'autre@example.com',
            $this->lire('SELECT Email FROM Compte WHERE IdCompte = 8')[0]['Email'],
            'les autres comptes ne doivent pas être modifiés'
        );
    }

    public function testModifCompteRetourneLeCompteMisAJourEnConservantLesPointsDeFidelite(): void
    {
        $this->insererCompte(7, 'ancien@example.com');
        $this->connecterUtilisateur(7, 150);

        $compte = (new modeleCompte())->modifCompte(7, 'Martin', 'Paul', 'paul@example.com', '0123456789');

        $this->assertInstanceOf(Compte::class, $compte);
        $this->assertSame(7, $compte->getId());
        $this->assertSame('Martin', $compte->getNom());
        $this->assertSame('Paul', $compte->getPrenom());
        $this->assertSame('paul@example.com', $compte->getEmail());
        $this->assertSame('0123456789', $compte->getNumeroTelephone());
        $this->assertSame(150, $compte->getPtsFidelite());
    }

    public function testModifCompteSansBaseRetourneQuandMemeLeCompteMisAJour(): void
    {
        $this->simulerAbsenceDeBase();
        $this->connecterUtilisateur();

        $compte = (new modeleCompte())->modifCompte(7, 'Martin', 'Paul', 'paul@example.com', '0123456789');

        $this->assertSame('Martin', $compte->getNom());
        $this->assertSame(150, $compte->getPtsFidelite());
    }

    // ================================================================ modifMdp()

    public function testModifMdpStockeLeNouveauMotDePasseHache(): void
    {
        $this->insererCompte(7, 'a@example.com', 'ancienSecret');
        $this->insererCompte(8, 'b@example.com', 'secretDeB');

        $resultat = (new modeleCompte())->modifMdp(7, 'nouveauSecret');

        $this->assertTrue($resultat);
        $hash = $this->lire('SELECT MotDePasse FROM Compte WHERE IdCompte = 7')[0]['MotDePasse'];
        $this->assertNotSame('nouveauSecret', $hash, 'le mot de passe ne doit pas être stocké en clair');
        $this->assertTrue(password_verify('nouveauSecret', $hash));
        $this->assertFalse(password_verify('ancienSecret', $hash));
    }

    public function testModifMdpNeChangePasLeMotDePasseDesAutresComptes(): void
    {
        $this->insererCompte(7, 'a@example.com', 'ancienSecret');
        $this->insererCompte(8, 'b@example.com', 'secretDeB');

        (new modeleCompte())->modifMdp(7, 'nouveauSecret');

        $hashB = $this->lire('SELECT MotDePasse FROM Compte WHERE IdCompte = 8')[0]['MotDePasse'];
        $this->assertTrue(password_verify('secretDeB', $hashB));
    }

    // ================================================================ modifAdresse()

    public function testModifAdresseMetAJourLAdresseDuCompteSeulement(): void
    {
        $this->insererAdresse(3, 7, '12 rue des Lilas');
        $this->insererAdresse(4, 8, '5 avenue Foch', '75016', 'Paris', 'France');
        $_SESSION['adresse'] = new Adresse(3, '12 rue des Lilas', '31170', 'Tournefeuille', 'France');

        (new modeleCompte())->modifAdresse(7, '1 place Neuve', '13001', 'Marseille', 'France');

        $this->assertSame(
            [['Adresse' => '1 place Neuve', 'CodePostal' => '13001', 'Ville' => 'Marseille', 'Pays' => 'France']],
            $this->lire('SELECT Adresse, CodePostal, Ville, Pays FROM Adresse WHERE IdCompte = 7')
        );
        $this->assertSame(
            '5 avenue Foch',
            $this->lire('SELECT Adresse FROM Adresse WHERE IdCompte = 8')[0]['Adresse']
        );
    }

    public function testModifAdresseRetourneLaNouvelleAdresseAvecLIdentifiantDeLaSession(): void
    {
        $this->insererAdresse(3, 7);
        $_SESSION['adresse'] = new Adresse(3, '12 rue des Lilas', '31170', 'Tournefeuille', 'France');

        $adresse = (new modeleCompte())->modifAdresse(7, '1 place Neuve', '13001', 'Marseille', 'France');

        $this->assertInstanceOf(Adresse::class, $adresse);
        $this->assertSame(3, $adresse->getId());
        $this->assertSame('1 place Neuve', $adresse->getAdresse());
        $this->assertSame('13001', $adresse->getCodePostal());
        $this->assertSame('Marseille', $adresse->getVille());
        $this->assertSame('France', $adresse->getPays());
    }

    // ================================================================ supprimerCompte()

    public function testSupprimerCompteSupprimeLeCompteSeulement(): void
    {
        $this->insererCompte(7, 'a@example.com');
        $this->insererCompte(8, 'b@example.com');

        $resultat = (new modeleCompte())->supprimerCompte(7);

        $this->assertTrue($resultat);
        $this->assertSame(0, $this->compter('Compte', 'IdCompte = 7'));
        $this->assertSame(1, $this->compter('Compte', 'IdCompte = 8'));
    }
}
