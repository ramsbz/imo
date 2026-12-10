<?php
require_once './config/database.php';
require_once './includes/functions.php';

$recherche = rechercherProduits($pdo, $_GET);
$produits = $recherche['produits'];
$ville = $recherche['ville'];
$types = $recherche['types'];
$tri = $recherche['tri'];
$prixMax = $recherche['prixMax'];
$budget = $recherche['budget'];
$formErrors = $recherche['erreurs'];

$nombreParPage = 6;
$nombreProduits = count($produits);
$nombrePages = max(1, (int) ceil($nombreProduits / $nombreParPage));
$nombrePagesMobile = max(1, (int) ceil($nombreProduits / 3));

require 'includes/header.php';
?>
    <div class="page-annonces">
        <aside class="filtres">
            <form action="annonces.php" method="get" data-validate="filtres" novalidate>
                <input type="hidden" name="tri" value="<?php echo echapper($tri); ?>">
                <input type="hidden" name="budget" value="<?php echo echapper($budget); ?>">
                <?php foreach ($formErrors as $formError): ?>
                    <p class="form-message form-message-error" role="alert"><?php echo echapper($formError); ?></p>
                <?php endforeach; ?>

                <div class="title-annonces">
                    <h2>Filtres</h2>
                    <button type="button" class="reset-button" data-reinitialiser-filtres>Réinitialiser</button>
                </div>

                <div class="filtre-groupe">
                    <h3>Ville</h3>
                    <select name="ville" id="filtre-ville">
                        <option value="">Toutes les villes</option>
                        <option value="yaounde" <?php echo $ville === 'yaounde' ? 'selected' : ''; ?>>Yaoundé</option>
                        <option value="douala" <?php echo $ville === 'douala' ? 'selected' : ''; ?>>Douala</option>
                        <option value="sangmelima" <?php echo $ville === 'sangmelima' ? 'selected' : ''; ?>>Sangmélima</option>
                        <option value="bafoussam" <?php echo $ville === 'bafoussam' ? 'selected' : ''; ?>>Bafoussam</option>
                    </select>
                </div>

                <div class="filtre-groupe">
                    <h3>Catégories</h3>
                    <label><input type="checkbox" name="type[]" value="maison" <?php echo in_array('maison', $types, true) ? 'checked' : ''; ?>>Maison</label>
                    <label><input type="checkbox" name="type[]" value="villa" <?php echo in_array('villa', $types, true) ? 'checked' : ''; ?>>Villa</label>
                    <label><input type="checkbox" name="type[]" value="appartement" <?php echo in_array('appartement', $types, true) ? 'checked' : ''; ?>>Appartement</label>
                    <label><input type="checkbox" name="type[]" value="studio" <?php echo in_array('studio', $types, true) ? 'checked' : ''; ?>>Studio</label>
                </div>

                <div class="filtre-groupe">
                    <h3>Prix maximum</h3>
                    <label class="visually-hidden" for="prix_max">Prix maximum</label>
                    <input type="range" id="prix_max" name="prix_max" min="0" max="1000000" step="5000" value="<?php echo echapper($prixMax); ?>">
                    <div class="valeur">
                        <span>0 FCFA</span>
                        <output id="prix_max_affiche" for="prix_max"><?php echo prixFormate($prixMax); ?> FCFA</output>
                    </div>
                </div>

                <button type="submit" class="btn-connexion">Appliquer les filtres →</button>
            </form>
        </aside>

        <main>
            <section class="produits arriere-plan" id="produits">
                <div class="title">
                    <div class="texte">
                        <h1 class="h2-title">Les annonces <span class="titre-colore">immobilières</span></h1>
                        <p>Des lieux de vie choisis avec soin, prêts à devenir les vôtres.</p>
                    </div>
                    <div class="voir-plus">
                        <form action="annonces.php" method="get" data-validate="tri" novalidate>
                            <input type="hidden" name="ville" value="<?php echo echapper($ville); ?>">
                            <input type="hidden" name="prix_max" value="<?php echo echapper($prixMax); ?>">
                            <input type="hidden" name="budget" value="<?php echo echapper($budget); ?>">
                            <?php foreach ($types as $type): ?>
                                <input type="hidden" name="type[]" value="<?php echo echapper($type); ?>">
                            <?php endforeach; ?>
                            <label class="visually-hidden" for="tri">Trier les annonces</label>
                            <select id="tri" name="tri">
                                <option value="pertinence" <?php echo $tri === 'pertinence' ? 'selected' : ''; ?>>Trier par : Pertinence</option>
                                <option value="prix_asc" <?php echo $tri === 'prix_asc' ? 'selected' : ''; ?>>Prix croissant</option>
                                <option value="prix_desc" <?php echo $tri === 'prix_desc' ? 'selected' : ''; ?>>Prix décroissant</option>
                            </select>
                            <button type="submit" class="btn-trier">Trier</button>
                        </form>
                    </div>
                </div>

                <hr>

                <div class="catalogue">
                    <?php if (empty($produits)): ?>
                        <p>Aucun logement ne correspond à ces filtres. Modifiez vos critères ou réinitialisez-les.</p>
                    <?php else: ?>
                        <?php foreach ($produits as $produit): ?>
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
                    <?php endif; ?>
                </div>

                <?php if ($nombrePages > 1): ?>
                    <nav class="pagination" aria-label="Pages des annonces">
                        <?php for ($numeroPage = 1; $numeroPage <= $nombrePages; $numeroPage++): ?>
                            <button type="button" class="page-numero<?php echo $numeroPage === 1 ? ' page-active' : ''; ?>" data-page="<?php echo $numeroPage; ?>" <?php echo $numeroPage === 1 ? 'aria-current="page"' : ''; ?>><?php echo $numeroPage; ?></button>
                        <?php endfor; ?>
                    </nav>
                <?php endif; ?>

                <?php if ($nombrePagesMobile > 1): ?>
                    <nav class="pagination-mobile" aria-label="Listes de logements">
                        <?php for ($numeroPageMobile = 1; $numeroPageMobile <= $nombrePagesMobile; $numeroPageMobile++): ?>
                            <button type="button" class="page-numero<?php echo $numeroPageMobile === 1 ? ' page-active' : ''; ?>" data-page="<?php echo $numeroPageMobile; ?>" <?php echo $numeroPageMobile === 1 ? 'aria-current="page"' : ''; ?>><?php echo $numeroPageMobile; ?></button>
                        <?php endfor; ?>
                    </nav>
                <?php endif; ?>
            </section>
        </main>
    </div>
    <?php require 'includes/footer.php'; ?>
</body>
</html>
