<?php
require_once './config/database.php';
require_once './includes/functions.php';

$produit = chargerProduit($pdo, $_GET['id'] ?? null);

if ($produit) {
    $imagesBien = chargerImagesProduit($pdo, $produit, __DIR__ . '/assets/images');
}

if (!$produit) {
    http_response_code(404);
}

require 'includes/header.php';
?>
<main class="fiche-produit-page">
    <?php if ($produit): ?>
        <a class="retour-annonces" href="annonces.php">← Retour aux annonces</a>

        <div class="fiche-produit-entete">
            <div>
                <p class="fiche-ville"><?php echo echapper($produit['ville']); ?></p>
                <h1><?php echo echapper($produit['nom']); ?></h1>
            </div>
            <p class="fiche-prix">
                <?php echo prixFormate($produit['prix']); ?> FCFA
                <span>/mois</span>
            </p>
        </div>

        <div class="fiche-produit-contenu">
            <div class="fiche-produit-principal">
                <div class="galerie-bien">
                    <img class="photo-principale" src="assets/images/<?php echo echapper($imagesBien[0]); ?>"
                         alt="Photo de <?php echo echapper($produit['nom']); ?>">
                    <span class="galerie-indication">Photo du logement</span>
                </div>
                <div class="galerie-vignettes" aria-label="Photos du logement">
                    <?php foreach ($imagesBien as $numeroImage => $imageBien): ?>
                        <button class="vignette-bien<?php echo $numeroImage === 0 ? ' vignette-active' : ''; ?>"
                                type="button"
                                data-photo="assets/images/<?php echo echapper($imageBien); ?>"
                                data-description="Photo <?php echo $numeroImage + 1; ?> de <?php echo echapper($produit['nom']); ?>"
                                aria-label="Afficher la photo <?php echo $numeroImage + 1; ?>"
                                aria-pressed="<?php echo $numeroImage === 0 ? 'true' : 'false'; ?>">
                            <img src="assets/images/<?php echo echapper($imageBien); ?>"
                                 alt="Aperçu photo <?php echo $numeroImage + 1; ?>">
                        </button>
                    <?php endforeach; ?>
                </div>

                <section class="description-bien">
                    <h2>Description</h2>
                    <p><?php echo nl2br(echapper($produit['description'])); ?></p>
                </section>

                <section class="localisation-bien">
                    <h2>Localisation</h2>
                    <div class="localisation-carte" aria-label="Ville du logement">
                        <span class="localisation-epingle" aria-hidden="true">●</span>
                        <p><?php echo echapper($produit['ville']); ?></p>
                        <small>La localisation précise est communiquée par IMO.</small>
                    </div>
                </section>
            </div>

            <aside class="contact-bien">
                <p class="contact-bien-legende">Ce logement vous intéresse ?</p>
                <h2>Contactez IMO</h2>
                <p>Notre équipe peut vous renseigner sur ce logement et organiser la suite de votre démarche.</p>
                <a class="contact-bien-bouton" href="index.php#contact">Nous contacter</a>
                <div class="contact-bien-note">
                    <span aria-hidden="true">✓</span>
                    <p>Les informations de cette annonce sont fournies par IMO.</p>
                </div>
            </aside>
        </div>
    <?php else: ?>
        <section class="annonce-introuvable">
            <h1>Annonce introuvable</h1>
            <p>Ce logement n'existe pas ou n'est plus disponible.</p>
            <a class="contact-bien-bouton" href="annonces.php">Voir les annonces</a>
        </section>
    <?php endif; ?>
</main>
<?php require 'includes/footer.php'; ?>
</body>
</html>
