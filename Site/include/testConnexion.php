<?php
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim($_POST['identifiant'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $souvenir = isset($_POST['souvenir']);

    if ($identifiant === '' || $mot_de_passe === '') {
        $message = 'Veuillez remplir tous les champs.';
    } else {
        // Exemple avec un compte de test (en production, récupérez l'utilisateur en base de données)
        $identifiant_attendu = 'test';
        // Mot de passe de test : "secret123"
        $hash_attendu = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

        if ($identifiant === $identifiant_attendu && password_verify($mot_de_passe, $hash_attendu)) {
            session_regenerate_id(true);
            $_SESSION['user'] = $identifiant;
            $_SESSION['acces'] = 'yes';

            if ($souvenir) {
                setcookie('identifiant_souvenu', $identifiant, [
                    'expires'  => time() + 60 * 60 * 24 * 30, // 30 jours
                    'path'     => '/',
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }

            $message = 'Connexion réussie. Bienvenue, ' . htmlspecialchars($identifiant, ENT_QUOTES, 'UTF-8') . ' !';
        } else {
            $message = 'Identifiant ou mot de passe incorrect.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat de connexion</title>
</head>
<body>
    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <p><a href="index.html">Retour au formulaire</a></p>
</body>
</html>