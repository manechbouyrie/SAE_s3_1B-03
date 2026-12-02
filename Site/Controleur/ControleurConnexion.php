<?php include_once __DIR__ . '/../Modele/modeleConnexion.php';
class ControleurConnexion {
    public function read(): void
    {
        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);

        $rememberedUser = $_COOKIE['identifiant_souvenu'] ?? '';

        include 'Include/head.php';
        include 'Include/header.php';
        include 'Vue/VueConnexion.php';
        include 'Include/footer.php';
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

        if ($compte === null) {
            
        // Exemple de test (à remplacer par une requête vers un Modèle / base de données)
        $identifiant_attendu = 'test';
        // Mot de passe de test : "secret123"
        $hash_attendu = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

        if ($identifiant === $identifiant_attendu && password_verify($mot_de_passe, $hash_attendu)) {
            session_regenerate_id(true);
            $_SESSION['user'] = $identifiant;
            $_SESSION['acces'] = 'yes';

            if ($souvenir) {
                setcookie('identifiant_souvenu', $identifiant, [
                    'expires'  => time() + 60 * 60 * 24 * 30,
                    'path'     => '/',
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }

            header('Location: index.php?route=home');
            exit;
            }
        }

        $_SESSION['login_error'] = 'Identifiant ou mot de passe incorrect.';
        header('Location: index.php?route=home');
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
        header('Location: index.php?route=home');
        exit;
    }
}
?>