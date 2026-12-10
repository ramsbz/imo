<?php
require_once '../includes/functions.php';
require_once '../config/database.php';
demarrerSession();

$erreurConnexion = '';
$email = '';
$messageInscription = $_SESSION['message_inscription'] ?? '';
unset($_SESSION['message_inscription']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = is_string($_POST['email'] ?? null) ? strtolower(trim($_POST['email'])) : '';
    $motDePasse = is_string($_POST['mot_de_passe'] ?? null) ? $_POST['mot_de_passe'] : '';

    if (!verifierJetonFormulaire($_POST['jeton_formulaire'] ?? null)) {
        $erreurConnexion = 'Le formulaire a expiré. Réessayez.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $motDePasse === '') {
        $erreurConnexion = 'Saisissez une adresse e-mail et un mot de passe valides.';
    } else {
        $requeteUtilisateur = $pdo->prepare(
            'SELECT id, nom_complet, email, mot_de_passe FROM utilisateurs WHERE email = :email'
        );
        $requeteUtilisateur->execute(['email' => $email]);
        $utilisateur = $requeteUtilisateur->fetch();

        if (!$utilisateur || !password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            $erreurConnexion = 'Adresse e-mail ou mot de passe incorrect.';
        } else {
            session_regenerate_id(true);
            $_SESSION['utilisateur'] = [
                'id' => (int) $utilisateur['id'],
                'nom_complet' => $utilisateur['nom_complet'],
                'email' => $utilisateur['email'],
            ];

            if (isset($_POST['se_souvenir'])) {
                setcookie(session_name(), session_id(), [
                    'expires' => time() + (30 * 24 * 60 * 60),
                    'path' => '/',
                    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }

            header('Location: ../index.php');
            exit;
        }
    }
}

$jeton = jetonFormulaire();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | IMO</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body>
    <main class="auth-page">
        <section class="auth-brand" aria-label="IMO">
            <a class="auth-retour" href="../index.php">← Retour</a>
            <img src="../assets/images/logo.png" alt="Logo de IMO">
            <h1>IMO</h1>
            <p>Votre maison, notre priorité</p>
        </section>

        <section class="auth-panel">
            <div class="auth-content">
                <h2>Connexion</h2>
                <p class="auth-intro">Accédez à votre compte</p>

                <?php if ($messageInscription !== ''): ?>
                    <p class="message-formulaire message-succes" role="status"><?php echo echapper($messageInscription); ?></p>
                <?php endif; ?>
                <?php if ($erreurConnexion !== ''): ?>
                    <p class="message-formulaire" role="alert"><?php echo echapper($erreurConnexion); ?></p>
                <?php endif; ?>

                <form class="auth-form" method="post" action="connexion.php">
                    <input type="hidden" name="jeton_formulaire" value="<?php echo echapper($jeton); ?>">
                    <div class="form-field">
                        <label for="email">Adresse e-mail</label>
                        <input type="email" name="email" id="email" value="<?php echo echapper($email); ?>" placeholder="Adresse e-mail" autocomplete="email" required>
                    </div>
                    <div class="form-field">
                        <label for="mot_de_passe">Mot de passe</label>
                        <input type="password" name="mot_de_passe" id="mot_de_passe" placeholder="Mot de passe" autocomplete="current-password" required>
                    </div>
                    <div class="auth-options">
                        <label class="remember-option" for="se_souvenir">
                            <input type="checkbox" name="se_souvenir" id="se_souvenir" value="1">
                            <span>Se souvenir de moi</span>
                        </label>
                        <a href="../index.php#contact">Besoin d'aide ?</a>
                    </div>
                    <button class="auth-submit" type="submit">Se connecter</button>
                </form>

                <p class="auth-switch">Vous n'avez pas de compte ? <a href="inscription.php">Créer un compte</a></p>
            </div>
        </section>
    </main>
</body>
</html>
