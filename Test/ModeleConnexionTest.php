<?php

declare(strict_types=1);

final class ModeleConnexionTest extends BaseModeleTestCase
{
    // ================================================================ getCompteByEmail()

    public function testConnexionAvecDesIdentifiantsValidesRetourneLeCompte(): void
    {
        $this->insererCompte(7, 'marie@example.com', 'secret', 150);

        $compte = (new modeleConnexion())->getCompteByEmail('marie@example.com', 'secret');

        $this->assertInstanceOf(Compte::class, $compte);
        $this->assertSame(7, $compte->getId());
        $this->assertSame('Dupont', $compte->getNom());
        $this->assertSame('Marie', $compte->getPrenom());
        $this->assertSame('marie@example.com', $compte->getEmail());
        $this->assertSame('0612345678', $compte->getNumeroTelephone());
        $this->assertSame(150, $compte->getPtsFidelite());
    }

    public function testConnexionAvecUnMauvaisMotDePasseRetourneNull(): void
    {
        $this->insererCompte(7, 'marie@example.com', 'secret');

        $this->assertNull((new modeleConnexion())->getCompteByEmail('marie@example.com', 'mauvais'));
    }

    public function testConnexionAvecUnMotDePasseVideRetourneNull(): void
    {
        $this->insererCompte(7, 'marie@example.com', 'secret');

        $this->assertNull((new modeleConnexion())->getCompteByEmail('marie@example.com', ''));
    }

    public function testConnexionAvecUnEmailInconnuRetourneNull(): void
    {
        $this->insererCompte(7, 'marie@example.com', 'secret');

        $this->assertNull((new modeleConnexion())->getCompteByEmail('inconnu@example.com', 'secret'));
    }

    public function testLeMotDePasseDUnAutreCompteNEstPasAccepte(): void
    {
        $this->insererCompte(7, 'a@example.com', 'secretDeA');
        $this->insererCompte(8, 'b@example.com', 'secretDeB');

        $this->assertNull((new modeleConnexion())->getCompteByEmail('a@example.com', 'secretDeB'));
    }

    /**
     * Sécurité : une panne de base ne doit JAMAIS connecter quelqu'un.
     * (Dans le code actuel, une PDOException renvoie un compte « Test ».)
     */
    public function testUneErreurSqlNeConnectePersonne(): void
    {
        $this->simulerPanneDeBase();

        $this->assertNull((new modeleConnexion())->getCompteByEmail('marie@example.com', 'secret'));
    }

    /**
     * Comportement actuel (mode développement) : sans connexion PDO, la méthode renvoie un
     * compte de test, quels que soient l'email et le mot de passe.
     */
    public function testSansBaseRetourneLeCompteDeTest(): void
    {
        $this->simulerAbsenceDeBase();

        $compte = (new modeleConnexion())->getCompteByEmail('n.importe@qui.fr', 'peu importe');

        $this->assertInstanceOf(Compte::class, $compte);
        $this->assertSame(0, $compte->getId());
        $this->assertSame('test.test@exemple.com', $compte->getEmail());
    }

    // ================================================================ addCompte()

    public function testAddCompteInsereLeCompteAvecUnMotDePasseHache(): void
    {
        $resultat = (new modeleConnexion())->addCompte('Dupont', 'Marie', 'marie@example.com', '0612345678', 'secret');

        $this->assertTrue($resultat);
        $lignes = $this->lire('SELECT * FROM Compte');
        $this->assertCount(1, $lignes);
        $this->assertSame(1, $lignes[0]['IdCompte']);
        $this->assertSame('Dupont', $lignes[0]['Nom']);
        $this->assertSame('Marie', $lignes[0]['Prenom']);
        $this->assertSame('marie@example.com', $lignes[0]['Email']);
        $this->assertSame('0612345678', $lignes[0]['numeroTelephone']);
        $this->assertSame(0, $lignes[0]['PtsFidelite']);
        $this->assertNotSame('secret', $lignes[0]['MotDePasse'], 'le mot de passe ne doit pas être stocké en clair');
        $this->assertTrue(password_verify('secret', $lignes[0]['MotDePasse']));
    }

    public function testUnCompteCreeParAddComptePeutSeConnecter(): void
    {
        $modele = new modeleConnexion();
        $modele->addCompte('Dupont', 'Marie', 'marie@example.com', '0612345678', 'secret');

        $compte = $modele->getCompteByEmail('marie@example.com', 'secret');

        $this->assertInstanceOf(Compte::class, $compte);
        $this->assertSame('Dupont', $compte->getNom());
    }

    public function testAddCompteRetourneFalseSiLInsertionEchoue(): void
    {
        $modele = new modeleConnexion();
        $modele->addCompte('Dupont', 'Marie', 'marie@example.com', '0612345678', 'secret');

        $doublon = $modele->addCompte('Autre', 'Personne', 'marie@example.com', '0600000000', 'autre');

        $this->assertFalse($doublon);
        $this->assertSame(1, $this->compter('Compte'));
    }

    /** Comportement actuel : sans base, addCompte répond true alors que rien n'est enregistré. */
    public function testAddCompteSansBaseRetourneTrue(): void
    {
        $this->simulerAbsenceDeBase();

        $this->assertTrue((new modeleConnexion())->addCompte('Dupont', 'Marie', 'm@e.com', '0612345678', 'secret'));
    }

    // ================================================================ addAdresse()

    public function testAddAdresseInsereLAdresseDuCompte(): void
    {
        $resultat = (new modeleConnexion())->addAdresse(7, '12 rue des Lilas', 'Tournefeuille', '31170');

        $this->assertTrue($resultat);
        $this->assertSame(
            [['IdAdresse' => 1, 'IdCompte' => 7, 'Adresse' => '12 rue des Lilas', 'Ville' => 'Tournefeuille', 'CodePostal' => '31170']],
            $this->lire('SELECT IdAdresse, IdCompte, Adresse, Ville, CodePostal FROM Adresse')
        );
    }

    public function testUneAdresseCreeeParAddAdresseEstRetrouveeParGetAdresseByCompteId(): void
    {
        $modele = new modeleConnexion();
        $modele->addAdresse(7, '12 rue des Lilas', 'Tournefeuille', '31170');

        $adresse = $modele->getAdresseByCompteId(7);

        $this->assertSame('12 rue des Lilas', $adresse->getAdresse());
        $this->assertSame('Tournefeuille', $adresse->getVille());
        $this->assertSame('31170', $adresse->getCodePostal());
    }

    public function testAddAdresseRetourneFalseSiLInsertionEchoue(): void
    {
        $this->simulerPanneDeBase();

        $this->assertFalse((new modeleConnexion())->addAdresse(7, '12 rue des Lilas', 'Tournefeuille', '31170'));
    }

    /** Comportement actuel : sans base, addAdresse répond true alors que rien n'est enregistré. */
    public function testAddAdresseSansBaseRetourneTrue(): void
    {
        $this->simulerAbsenceDeBase();

        $this->assertTrue((new modeleConnexion())->addAdresse(7, '12 rue des Lilas', 'Tournefeuille', '31170'));
    }
}
