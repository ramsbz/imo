<?php
demarrerSession();
$pageActive = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$accueilActif = $pageActive === 'index.php';
$annoncesActives = in_array($pageActive, ['annonces.php', 'produit.php'], true);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMO Enterprises</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    <script src="assets/js/validation.js" defer></script>
    <script src="assets/js/app.js" defer></script>

</head>
<body>

    <!-- Navigaton -->
    <header>
        <nav class="navigation">            
            <div class="logo">
                <img src="./assets/images/logos/logo_imo.png" alt="Logo IMO">
            </div>

            <ul>
                <li><a href="index.php" class="nav-link<?php echo $accueilActif ? ' active' : ''; ?>"<?php echo $accueilActif ? ' aria-current="page"' : ''; ?>>Accueil</a></li>
                <li><a href="annonces.php" class="nav-link<?php echo $annoncesActives ? ' active' : ''; ?>"<?php echo $annoncesActives ? ' aria-current="page"' : ''; ?>>Annonces</a></li>
                <li><a href="index.php#a-propos" class="nav-link">A propos</a></li>
                <li><a href="index.php#contact" class="nav-link">Contact</a></li>
            </ul>
            <div class="auth-actions">
                <?php if (isset($_SESSION['utilisateur'])): ?>
                    <span class="utilisateur-connecte" aria-label="Compte connecté : <?php echo echapper($_SESSION['utilisateur']['nom_complet']); ?>">
                        <span class="utilisateur-avatar" aria-hidden="true"><?php echo echapper(mb_strtoupper(mb_substr($_SESSION['utilisateur']['nom_complet'], 0, 1, 'UTF-8'), 'UTF-8')); ?></span>
                        <span class="utilisateur-nom"><?php echo echapper($_SESSION['utilisateur']['nom_complet']); ?></span>
                    </span>
                    <a class="cta-button deconnexion" href="deconnexion.php">Déconnexion</a>
                <?php else: ?>
                    <a class="cta-button connexion" href="connexion/connexion.php">Connexion</a>
                    <a class="cta-button inscription" href="connexion/inscription.php">S'inscrire</a>
                <?php endif; ?>
            </div>
            <button class="menu-burger" type="button" aria-label="Ouvrir le menu" aria-expanded="false">
                <svg  xmlns="http://www.w3.org/2000/svg" width="24" height="24"  
                fill="currentColor" viewBox="0 0 24 24" >
                <path d="M3 5h18v2H3zm0 6h18v2H3zm0 6h18v2H3z"></path>
                </svg>
            </button>
        </nav>
    </header>
