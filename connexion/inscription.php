<?php
require_once '../includes/functions.php';
require_once '../config/database.php';
demarrerSession();

$erreurInscription = '';
$nomComplet = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomComplet = is_string($_POST['nom_complet'] ?? null) ? trim($_POST['nom_complet']) : '';
    $email = is_string($_POST['email'] ?? null) ? strtolower(trim($_POST['email'])) : '';
    $motDePasse = is_string($_POST['mot_de_passe'] ?? null) ? $_POST['mot_de_passe'] : '';
    $confirmationMotDePasse = is_string($_POST['confirmation_mot_de_passe'] ?? null)
        ? $_POST['confirmation_mot_de_passe']
        : '';

    if (!verifierJetonFormulaire($_POST['jeton_formulaire'] ?? null)) {
        $erreurInscription = 'Le formulaire a expiré. Réessayez.';
    } elseif ($nomComplet === '' || mb_strlen($nomComplet, 'UTF-8') > 120) {
        $erreurInscription = 'Saisissez votre nom complet (120 caractères maximum).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $erreurInscription = 'Saisissez une adresse e-mail valide.';
    } elseif (strlen($motDePasse) < 8 || strlen($motDePasse) > 72) {
        $erreurInscription = 'Le mot de passe doit contenir entre 8 et 72 caractères.';
    } elseif ($motDePasse !== $confirmationMotDePasse) {
        $erreurInscription = 'Les mots de passe ne correspondent pas.';
    } else {
        $requeteUtilisateur = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = :email');
        $requeteUtilisateur->execute(['email' => $email]);

        if ($requeteUtilisateur->fetch()) {
            $erreurInscription = 'Cette adresse e-mail possède déjà un compte.';
        } else {
            try {
                $requeteInscription = $pdo->prepare(
                    'INSERT INTO utilisateurs (nom_complet, email, mot_de_passe) VALUES (:nom_complet, :email, :mot_de_passe)'
                );
                $requeteInscription->execute([
                    'nom_complet' => $nomComplet,
                    'email' => $email,
                    'mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT),
                ]);

                $_SESSION['message_inscription'] = 'Votre compte est créé. Vous pouvez maintenant vous connecter.';
                header('Location: connexion.php');
                exit;
            } catch (PDOException $erreur) {
                if ($erreur->getCode() === '23000') {
                    $erreurInscription = 'Cette adresse e-mail possède déjà un compte.';
                } else {
                    error_log('Erreur lors de la création du compte : ' . $erreur->getMessage());
                    $erreurInscription = 'La création du compte a échoué. Réessayez plus tard.';
                }
            }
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
    <title>Inscription | IMO</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
    <script src="../assets/js/validation.js" defer></script>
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
                <h2>Créer un compte</h2>
                <p class="auth-intro">Inscrivez-vous pour trouver votre prochain logement.</p>
                <?php if ($erreurInscription !== ''): ?>
                    <p class="message-formulaire" role="alert"><?php echo echapper($erreurInscription); ?></p>
                <?php endif; ?>

                <form class="auth-form" method="post" action="inscription.php" data-validation="inscription">
                    <input type="hidden" name="jeton_formulaire" value="<?php echo echapper($jeton); ?>">
                    <div class="form-field">
                        <label for="nom_complet">Nom complet</label>
                        <input type="text" name="nom_complet" id="nom_complet" value="<?php echo echapper($nomComplet); ?>" placeholder="Votre nom complet" autocomplete="name" maxlength="120" required>
                    </div>
                    <div class="form-field">
                        <label for="email">Adresse e-mail</label>
                        <input type="email" name="email" id="email" value="<?php echo echapper($email); ?>" placeholder="Adresse e-mail" autocomplete="email" maxlength="190" required>
                    </div>
                    <div class="form-field">
                        <label for="mot_de_passe">Mot de passe</label>
                        <input type="password" name="mot_de_passe" id="mot_de_passe" placeholder="Créer un mot de passe" autocomplete="new-password" minlength="8" maxlength="72" required>
                    </div>
                    <div class="form-field">
                        <label for="confirmation_mot_de_passe">Confirmer le mot de passe</label>
                        <input type="password" name="confirmation_mot_de_passe" id="confirmation_mot_de_passe" placeholder="Confirmer le mot de passe" autocomplete="new-password" minlength="8" maxlength="72" aria-describedby="erreur_confirmation" required>
                        <span class="erreur-validation" id="erreur_confirmation" aria-live="polite"></span>
                    </div>
                    <button class="auth-submit" type="submit">S'inscrire</button>
                </form>

                <p class="auth-switch">Vous avez déjà un compte ? <a href="connexion.php">Se connecter</a></p>
            </div>
        </section>
    </main>
</body>
</html>
