<?php include_once __DIR__ . '/../Modele/modeleConnexion.php';
class ControleurConnexion {
    public function read(): void
    {
        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);

        $rememberedUser = $_COOKIE['identifiant_souvenu'] ?? '';

        include 'include/head.php';
        include 'include/header.php';
        include 'Vue/VueConnexion.php';
        include 'include/footer.php';
    }

    public function login(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: index.php?route=login');
            exit;
        }

        $identifiant = trim($_POST['identifiant'] ?? '');
        $mot_de_passe = $_POST['mot_de_passe'] ?? '';
        $souvenir = isset($_POST['souvenir']);

        if ($identifiant === '' || $mot_de_passe === '') {
            $_SESSION['login_error'] = 'Veuillez remplir tous les champs.';
            header('Location: index.php?route=home');
            exit;
        }
        $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        $modelConnexion = new modeleConnexion();
        $compte = $modelConnexion->getCompteByEmail($identifiant, $hash);

        if ($compte !== null) {
            
       
            session_regenerate_id(true);
            $_SESSION['user'] = $compte;
            $_SESSION['acces'] = 'yes';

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

        $_SESSION['login_error'] = 'Identifiant ou mot de passe incorrect.';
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

        session_destroy();
        destroySessionCookie();
        setcookie('identifiant_souvenu', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        header('Location: index.php?route=home');
        exit;
    }

    public function inscription(): void
    {
        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);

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
            $_SESSION['login_error'] = 'Veuillez remplir tous les champs obligatoires.';
            header('Location: index.php?route=inscription');
            exit;
        }

        if ($mot_de_passe !== $confirmation_mot_de_passe) {
            $_SESSION['login_error'] = 'Les mots de passe ne correspondent pas.';
            header('Location: index.php?route=inscription');
            exit;
        }

        if (isset($_POST['numTelephone']) && !preg_match('/^\d{10}$/', $numTelephone)) {
            $_SESSION['login_error'] = 'Le numéro de téléphone doit contenir exactement 10 chiffres.';
            header('Location: index.php?route=inscription');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['login_error'] = 'Adresse e-mail invalide.';
            header('Location: index.php?route=inscription');
            exit;
        }

        

        $modelConnexion = new modeleConnexion();
        $success = $modelConnexion->addCompte($nom, $prenom, $email, $numTelephone, $mot_de_passe);

        $idCompte = $modelConnexion->getCompteByEmail($email, password_hash($mot_de_passe, PASSWORD_DEFAULT));
        if ($idCompte === null) {
            $idCompte = 0; // Valeur par défaut si l'ID du compte n'est pas trouvé
        }
        else {
            $idCompte = $idCompte->getId();
        }
        if (isset($_POST['rue']) && isset($_POST['ville']) && isset($_POST['codePostal']) && isset($_POST['pays'])) {
            $rue = trim($_POST['rue']);
            $ville = trim($_POST['ville']);
            $codePostal = trim($_POST['codePostal']);
            $pays = trim($_POST['pays']);

            if ($rue !== '' || $ville !== '' || $codePostal !== '' || $pays !== '') {
                $modeleConnexion = new modeleConnexion();
                $success = $modeleConnexion->addAdresse($idCompte, $rue, $ville, $codePostal, $pays);
            }
        }

        if ($success) {
            $_SESSION['changes_ok'] = 'Inscription réussie. Vous pouvez maintenant vous connecter.';
            header('Location: index.php?route=connexion');
        } else {
            $_SESSION['login_error'] = 'Une erreur est survenue lors de l\'inscription.';
            header('Location: index.php?route=inscription');
        }
        exit;
    }
}
?>