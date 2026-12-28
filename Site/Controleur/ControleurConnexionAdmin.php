<?php include_once __DIR__ . '/../Modele/modeleConnexionAdmin.php';
class ControleurConnexionAdmin {
    public function read(): void
    {
        $error = $_SESSION['changes_error'] ?? null;
        unset($_SESSION['changes_error']);

        include 'include/head.php';
        include 'include/header.php';
        include 'Vue/VueConnexionAdmin.php';
        include 'include/footer.php';
    }

    public function login(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: index.php?route=home');
            exit;
        }

        $identifiant = trim($_POST['identifiant'] ?? '');
        $mot_de_passe = $_POST['mot_de_passe'] ?? '';

        if ($identifiant === '' || $mot_de_passe === '') {
            $_SESSION['changes_error'] = 'Veuillez remplir tous les champs.';
            header('Location: index.php?route=connexion-admin');
            exit;
        }

        $modelConnexionAdmin = new modeleConnexionAdmin();
        $compte = $modelConnexionAdmin->getCompteAdmin($identifiant, $mot_de_passe);
        
        if ($compte) {
            session_regenerate_id(true);
            $_SESSION['admin'] = 'yes';

            $_SESSION['changes_ok'] = 'Connexion réussie.';
            header('Location: index.php?route=home');
            exit;
            
        }

        $_SESSION['changes_error'] = 'Identifiant ou mot de passe incorrect.';
        header('Location: index.php?route=connexion-admin');
        exit;
    }
}
?>