<?php
require_once './includes/functions.php';
demarrerSession();

$newsletterEmail = '';
$newsletterError = '';
$newsletterMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $newsletterEmail = is_string($_POST['email']) ? trim($_POST['email']) : '';
    if (!verifierJetonFormulaire($_POST['jeton_formulaire'] ?? null)) {
        $newsletterError = 'Le formulaire a expiré. Rechargez la page et réessayez.';
    } elseif ($newsletterEmail === '' || filter_var($newsletterEmail, FILTER_VALIDATE_EMAIL) === false) {
        $newsletterError = 'Saisissez une adresse e-mail valide.';
    } else {
        require_once './config/database.php';
        $newsletterEmail = strtolower($newsletterEmail);

        try {
            $requete = $pdo->prepare(
                'INSERT INTO newsletter_inscriptions (email) VALUES (:email)'
            );
            $requete->execute(['email' => $newsletterEmail]);
            $newsletterMessage = 'Merci, votre inscription est enregistrée.';
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) {
                $newsletterError = 'Cette adresse est déjà inscrite.';
            } else {
                error_log('Erreur d’inscription newsletter : ' . $e->getMessage());
                $newsletterError = 'L’inscription a échoué. Réessayez plus tard.';
            }
        }
    }
}

require_once './config/database.php';
$produitsAccueil = $pdo->query('SELECT id, nom, prix, image, description FROM produits ORDER BY id DESC LIMIT 6')->fetchAll();

require 'includes/header.php';
?>
    <main>
        <!-- acceuil -->
            <section class="hero">
                <h1>Trouvez le lieu <br>de votre <span class="titre-colore">prochaine <br>histoire.</span></h1>
                <p>Maisons, appartements et studios sélectionnés pour vous, <br> au meilleur prix, près de chez vous.</p>
               
                
                <!-- ################## -->
                <!-- bar-recherche -->
                <!-- ################## -->

                <form action="annonces.php" method="get" data-validate="recherche">
                    <div class="bar-de-recherche">
                        <div class="champs-recherche">
                            <div class="champ-de-recherche">
                            <label for="ville">Où?</label>
                            <select id="ville" name="ville">
                                <option value="">Toutes les villes</option>
                                <option value="sangmelima">Sangmélima</option>
                                <option value="yaounde">Yaoundé</option>
                                <option value="douala">Douala</option>
                                <option value="bafoussam">Bafoussam</option>
                            </select>
                            </div>
                            <div class="champ-de-recherche">
                            <label for="type">Type de bien</label>
                            <select name="type" id="type">
                                <option value="">Tous les biens</option>
                                <option value="villa">Villa</option>
                                <option value="appartement">Appartement</option>
                                <option value="maison">Maison</option>
                                <option value="studio">Studio</option>
                            </select>
                            </div>

                            <div class="champ-de-recherche">
                            <label for="budget">Budget mensuel max</label>
                            <select name="budget" id="budget">
                                <option value="">Sans limite</option>
                                <option value="15000">15 000 FCFA</option>
                                <option value="20000">20 000 FCFA</option>
                                <option value="25000">25 000 FCFA</option>
                                <option value="30000">30 000 FCFA</option>
                                <option value="40000">40 000 FCFA</option>
                                <option value="50000">50 000 FCFA</option>
                                <option value="plus">Plus de 50 000 FCFA</option>
                            </select>
                            </div>

                            <button type="submit" class="btn-recherche">Rechercher</button>
                        </div>
                </div>
            </form>
        </section>
        
        <!-- ################## -->
        <!-- Produits -->
        <!-- ################## -->

        <section class="produits" id="produits">
            <div class="title">
                <div class="texte">
                    <h2 class="h2-title">Nos logements de <span class="titre-colore">coup de coeur</span></h2>
                    <p>Des lieux de vie choisis avec soin, prêts à devenir les vôtres.</p>
                </div>
                    <div class="voir-plus">
                        <a class="btn-voir-plus" href="annonces.php">Voir tous les biens <span class="icon" aria-hidden="true">↗</span></a>
                    </div>
            </div>

            <hr>

            <div class="catalogue">
                <?php foreach ($produitsAccueil as $produit): ?>
                    <article class="logement">
                        <div class="img-box">
                            <span class="badge">À louer</span>
                            <img src="assets/images/<?php echo echapper($produit['image']); ?>" alt="<?php echo echapper($produit['nom']); ?>">
                        </div>
                        <div class="infos">
                            <h3 class="nom_logement"><?php echo echapper($produit['nom']); ?></h3>
                            <p class="prix"><?php echo prixFormate($produit['prix']); ?> FCFA <span>/mois</span></p>
                            <p class="description"><?php echo echapper($produit['description']); ?></p>
                            <a href="produit.php?id=<?php echo (int) $produit['id']; ?>" class="btn-pdt">Voir les détails</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <a class="btn-voir-annonces" href="annonces.php">Découvrir toutes les annonces →</a>
        </section>

        <!-- ################## -->
        <!-- A propos -->
        <!-- ################## -->

        <section class="fonctionnement-imo" aria-labelledby="titre-fonctionnement-imo">
            <div class="presentation-imo">
                <span class="sous-titre-imo">Comment IMO vous aide</span>
                <h2 class="h2-title" id="titre-fonctionnement-imo">Trouver un logement au Cameroun devient plus simple.</h2>
                <p>IMO rassemble des annonces de maisons, villas, appartements et studios dans plusieurs villes. Parcourez les logements, filtrez selon la ville, le type de bien ou votre budget, puis consultez chaque fiche pour en découvrir les détails.</p>
            </div>

            <div class="etapes-imo">
                <article class="etape-imo">
                    <span>01</span>
                    <h3>Choisissez vos critères</h3>
                    <p>Indiquez la ville, le type de logement et votre budget.</p>
                </article>
                <article class="etape-imo">
                    <span>02</span>
                    <h3>Comparez les logements</h3>
                    <p>Parcourez les annonces qui correspondent à votre recherche.</p>
                </article>
                <article class="etape-imo">
                    <span>03</span>
                    <h3>Découvrez les détails</h3>
                    <p>Consultez une fiche et contactez IMO pour en savoir plus.</p>
                </article>
            </div>

            <a class="btn-decouvrir-imo" href="#produits">Explorer les logements <span aria-hidden="true">→</span></a>
        </section>

        <section class="a-propos" id="a-propos">
            <div class="img-presentation">
                <img src="assets/images/img13.jpg" alt="">
            </div>
            <div class="container">
                <div class="content">
                <h2 class="h2-title">Le bon endroit.<br>La bonne <span class="titre-colore">rencontre</span>.</h2>
                <p>On croit que trouver un logement devrait être une belle aventure. 
                <br>Chaque annonce est vérifiée, chaque détail compte, 
                et notre équipe<br> est là à chaque étape.</p>
                <a class="cta-button bouton-orange" href="#produits">Trouver mon logement ↗</a>
                <hr>
                <ul>
                    <li>Choisissez <br>votre bien</li>
                    <li>Echangez en toute <br> confiance</li>
                    <li>Emmenagez <br>sereinement</li>
                </ul>
            </div>
            </div>
        </section>
        <section class="contact" id="contact">
            <div>
                <div class="logo">
                    <img src="assets/images/logos/logo_imo.png" alt="Logo IMO">
                </div>
            </div>

            <div class="contact-infos">
                <div class="informations">
                    <h4>Explorer</h4>
                    <ul>
                        <li><a href="#produits">Tous les biens</a></li>
                        <li><a href="#produits">Maisons</a></li>
                        <li><a href="#produits">Appartements</a></li>
                        <li><a href="#produits">Studios</a></li>
                    </ul>
                </div>
                
                <div class="informations">
                    <h4>IMO</h4>
                    <ul>
                        <li><a href="#a-propos">A propos</a></li>
                        <li><a href="#contact">Nous contacter</a></li>
                        <li><a href="">Aide & FAQ</a></li>
                    </ul>
                </div>
    
                <div class="informations">
                    <h4>Une belle adresse dans votre boîte.</h4>
                    <p>Nos nouveautés, une fois de temps en temps.</p>
                    <?php if ($newsletterError !== ''): ?>
                        <p class="form-message form-message-error" role="alert"><?php echo echapper($newsletterError); ?></p>
                    <?php elseif ($newsletterMessage !== ''): ?>
                        <p class="form-message form-message-success" role="status"><?php echo echapper($newsletterMessage); ?></p>
                    <?php endif; ?>
                    <form action="index.php" method="post" class="email-form" data-validate="newsletter" novalidate>
                        <input type="hidden" name="jeton_formulaire" value="<?php echo echapper(jetonFormulaire()); ?>">
                        <label class="visually-hidden" for="newsletter-email">Votre adresse e-mail</label>
                        <input type="email" id="newsletter-email" name="email" placeholder="Votre adresse e-mail" autocomplete="email" value="<?php echo echapper($newsletterEmail); ?>" required aria-describedby="newsletter-feedback">
                        <span id="newsletter-feedback" class="field-feedback" aria-live="polite"></span>
                        <button type="submit" class="email-send-btn">→</button>
                    </form>
                </div>
            </div>
            
        </section>
    </main>
    <?php
        require 'includes/footer.php';
    ?>
</body>
</html>
