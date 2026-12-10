<?php

function echapper($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

function prixFormate($prix): string
{
    return number_format((int) $prix, 0, ',', ' ');
}

function demarrerSession(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function jetonFormulaire(): string
{
    if (empty($_SESSION['jeton_formulaire'])) {
        $_SESSION['jeton_formulaire'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['jeton_formulaire'];
}

function verifierJetonFormulaire($jeton): bool
{
    return is_string($jeton)
        && isset($_SESSION['jeton_formulaire'])
        && hash_equals($_SESSION['jeton_formulaire'], $jeton);
}

function categorieProduit(string $nom): string
{
    $nom = mb_strtolower($nom, 'UTF-8');

    if (strpos($nom, 'villa') !== false) {
        return 'villa';
    }

    if (strpos($nom, 'studio') !== false) {
        return 'studio';
    }

    if (strpos($nom, 'appartement') !== false || strpos($nom, 'appart') !== false) {
        return 'appartement';
    }

    return 'maison';
}

function rechercherProduits(PDO $pdo, array $criteres): array
{
    $villesAutorisees = [
        '' => '',
        'yaounde' => 'Yaoundé',
        'douala' => 'Douala',
        'sangmelima' => 'Sangmélima',
        'bafoussam' => 'Bafoussam',
    ];
    $typesAutorises = ['maison', 'villa', 'appartement', 'studio'];
    $trisAutorises = ['pertinence', 'prix_asc', 'prix_desc'];
    $budgetsAutorises = ['', '15000', '20000', '25000', '30000', '40000', '50000', 'plus'];
    $erreurs = [];

    $ville = $criteres['ville'] ?? '';
    if (!is_string($ville) || !array_key_exists($ville, $villesAutorisees)) {
        $erreurs[] = 'La ville sélectionnée est invalide.';
        $ville = '';
    }

    $types = $criteres['type'] ?? [];
    if ($types === '') {
        $types = [];
    }
    $typesValides = is_string($types)
        ? in_array($types, $typesAutorises, true)
        : (is_array($types)
            && count(array_filter($types, 'is_string')) === count($types)
            && array_diff($types, $typesAutorises) === []);

    if (!$typesValides) {
        $erreurs[] = 'Une catégorie sélectionnée est invalide.';
        $types = [];
    } elseif (is_string($types)) {
        $types = [$types];
    }

    $tri = $criteres['tri'] ?? 'pertinence';
    if (!is_string($tri) || !in_array($tri, $trisAutorises, true)) {
        $erreurs[] = 'Le mode de tri sélectionné est invalide.';
        $tri = 'pertinence';
    }

    $prixMax = $criteres['prix_max'] ?? '1000000';
    if (!is_string($prixMax)
        || filter_var($prixMax, FILTER_VALIDATE_INT) === false
        || (int) $prixMax < 0
        || (int) $prixMax > 1000000
        || (int) $prixMax % 5000 !== 0
    ) {
        $erreurs[] = 'Le prix maximum doit être compris entre 0 et 1 000 000 FCFA, par paliers de 5 000.';
        $prixMax = '1000000';
    }

    $budget = $criteres['budget'] ?? '';
    if (!is_string($budget) || !in_array($budget, $budgetsAutorises, true)) {
        $erreurs[] = 'Le budget sélectionné est invalide.';
        $budget = '';
    }

    $requeteProduits = 'SELECT * FROM produits WHERE prix <= :prix_max';
    $parametres = ['prix_max' => (int) $prixMax];

    if ($ville !== '') {
        $requeteProduits .= ' AND ville = :ville';
        $parametres['ville'] = $villesAutorisees[$ville];
    }

    if ($budget !== '' && $budget !== 'plus') {
        $requeteProduits .= ' AND prix <= :budget';
        $parametres['budget'] = (int) $budget;
    } elseif ($budget === 'plus') {
        $requeteProduits .= ' AND prix > 50000';
    }

    if ($tri === 'prix_asc') {
        $requeteProduits .= ' ORDER BY prix ASC';
    } elseif ($tri === 'prix_desc') {
        $requeteProduits .= ' ORDER BY prix DESC';
    } else {
        $requeteProduits .= ' ORDER BY id DESC';
    }

    $requete = $pdo->prepare($requeteProduits);
    $requete->execute($parametres);
    $produits = $requete->fetchAll();

    if ($types !== []) {
        $produits = array_values(array_filter($produits, static function ($produit) use ($types) {
            return in_array(categorieProduit($produit['nom']), $types, true);
        }));
    }

    return [
        'produits' => $produits,
        'ville' => $ville,
        'types' => $types,
        'tri' => $tri,
        'prixMax' => $prixMax,
        'budget' => $budget,
        'erreurs' => $erreurs,
    ];
}

function chargerProduit(PDO $pdo, $id): ?array
{
    $id = filter_var($id, FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        return null;
    }

    $requete = $pdo->prepare(
        'SELECT id, nom, prix, image, description, ville FROM produits WHERE id = :id'
    );
    $requete->execute(['id' => $id]);
    $produit = $requete->fetch();

    return $produit ?: null;
}

function chargerImagesProduit(PDO $pdo, array $produit, string $dossierImages): array
{
    $images = [];
    $imagePrincipale = basename((string) $produit['image']);

    if ($imagePrincipale !== '') {
        $images[] = $imagePrincipale;
    }

    $requete = $pdo->prepare(
        'SELECT image_1, image_2, image_3, image_4 FROM produits_image WHERE id = :id'
    );
    $requete->execute(['id' => $produit['id']]);
    $imagesSupplementaires = $requete->fetch();

    if ($imagesSupplementaires) {
        foreach ($imagesSupplementaires as $imageSupplementaire) {
            $nomImage = basename(trim((string) $imageSupplementaire));
            $fichierImage = rtrim($dossierImages, '/\\') . DIRECTORY_SEPARATOR . $nomImage;

            if ($nomImage !== '' && is_file($fichierImage) && !in_array($nomImage, $images, true)) {
                $images[] = $nomImage;
            }
        }
    }

    return $images;
}
