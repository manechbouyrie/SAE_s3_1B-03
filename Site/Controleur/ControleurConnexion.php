<?php include_once __DIR__ . '/../Modele/modeleConnexion.php';
class ControleurConnexion {
    public function read(): void
    {

        $rememberedUser = $_COOKIE['identifiant_souvenu'] ?? '';

        include 'include/head.php';
        include 'include/header.php';
        include 'Vue/VueConnexion.php';
        include 'include/footer.php';
    }

    public function login(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: index.php?route=connexion');
            exit;
        }

        $identifiant = trim($_POST['identifiant'] ?? '');
        $mot_de_passe = $_POST['mot_de_passe'] ?? '';
        $souvenir = isset($_POST['souvenir']);

        if ($identifiant === '' || $mot_de_passe === '') {
            $_SESSION['changes_error'] = 'Veuillez remplir tous les champs.';
            header('Location: index.php?route=home');
            exit;
        }

        $modelConnexion = new modeleConnexion();
        $compte = $modelConnexion->getCompteByEmail($identifiant, $mot_de_passe);
        
        if ($compte !== null) {
            session_regenerate_id(true);
            unset($_SESSION['admin']);
            $_SESSION['user'] = $compte;
            $_SESSION['acces'] = 'yes';

            // Le panier rempli avant la connexion passe dans le panier du compte
            if (isset($_SESSION['panier'])) {
                foreach ($_SESSION['panier']->getQuantites() as $idProduit => $quantite) {
                    if ($modelConnexion->ajouterArticle($compte->getId(), $idProduit, $quantite) !== 'ok') {
                        $_SESSION['changes_error'] = 'Certains articles n\'ont pas pu être ajoutés à votre panier (stock insuffisant ou indisponible).';
                    }
                }
                unset($_SESSION['panier']);
            }

            if ($souvenir) {
                setcookie('identifiant_souvenu', $identifiant, [
                    'expires'  => time() + 60 * 60 * 24 * 30,
                    'path'     => '/',
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }
            $_SESSION['changes_ok'] = 'Connexion réussie.';
            header('Location: index.php?route=home');
            exit;
            
        }

        $_SESSION['changes_error'] = 'Identifiant ou mot de passe incorrect.';
        header('Location: index.php?route=connexion');
        exit;
    }

    public function deconnexion(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $params['path'],
                'domain'   => $params['domain'],
                'secure'   => (bool) $params['secure'],
                'httponly' => (bool) $params['httponly'],
                'samesite' => $params['samesite'] ?: 'Lax',
            ]);
        }
        $_SESSION['acces'] = 'no';
        session_destroy();
        header('Location: index.php?route=home&msg=Déconnéter avec succès.');
        exit;
    }

    public function inscription(): void
    {

        include 'include/head.php';
        include 'include/header.php';
        include 'Vue/VueInscription.php';
        include 'include/footer.php';
    }

    public function doInscription(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: index.php?route=inscription');
            exit;
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $numTelephone = trim($_POST['numTelephone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $mot_de_passe = $_POST['mot_de_passe'] ?? '';
        $confirmation_mot_de_passe = $_POST['confirmation_mot_de_passe'] ?? '';

        if ($nom === '' || $prenom === '' || $email === '' || $mot_de_passe === '' || $confirmation_mot_de_passe === '') {
            $_SESSION['changes_error'] = 'Veuillez remplir tous les champs obligatoires.';
            header('Location: index.php?route=inscription');
            exit;
        }

        if ($mot_de_passe !== $confirmation_mot_de_passe) {
            $_SESSION['changes_error'] = 'Les mots de passe ne correspondent pas.';
            header('Location: index.php?route=inscription');
            exit;
        }

        if (isset($_POST['numTelephone']) && !preg_match('/^\d{10}$/', $numTelephone)) {
            $_SESSION['changes_error'] = 'Le numéro de téléphone doit contenir exactement 10 chiffres.';
            header('Location: index.php?route=inscription');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['changes_error'] = 'Adresse e-mail invalide.';
            header('Location: index.php?route=inscription');
            exit;
        }

        

        $modelConnexion = new modeleConnexion();
        $idUser = $modelConnexion->addCompte($nom, $prenom, $email, $numTelephone, $mot_de_passe);
        $success = ($idUser !== false);

        if ($success && isset($_POST['rue'], $_POST['ville'], $_POST['codePostal'])) {
            $rue = trim($_POST['rue']);
            $ville = trim($_POST['ville']);
            $codePostal = trim($_POST['codePostal']);
            $pays = trim($_POST['pays'] ?? '');

            if ($rue !== '' && $ville !== '' && $codePostal !== '') {
                $success = $modelConnexion->addAdresse($idUser, $rue, $ville, $codePostal, $pays);
            }
        }

        if ($success) {
            $_SESSION['changes_ok'] = 'Inscription réussie. Vous pouvez maintenant vous connecter.';
            header('Location: index.php?route=connexion');
        } else {
            $_SESSION['changes_error'] = 'Une erreur est survenue lors de l\'inscription.';
            header('Location: index.php?route=inscription');
        }
        exit;
    }
}
?>