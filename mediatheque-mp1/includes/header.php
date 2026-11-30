<?php
/**
 * ============================================================================
 *  includes/header.php — EN-TÊTE COMMUN À TOUTES LES PAGES
 * ============================================================================
 *
 * Ce fichier contient le début du document HTML : <!doctype>, <head>,
 * le titre du site, le menu de navigation, puis l'ouverture de <main>.
 * La balise <main> est refermée dans includes/footer.php.
 *
 * Chaque page fait :
 *     $titrePage = 'Catalogue';                 // 1. on définit le titre
 *     require __DIR__ . '/includes/header.php'; // 2. on inclut l'en-tête
 *     ... contenu propre à la page ...
 *     require __DIR__ . '/includes/footer.php'; // 3. on inclut le pied de page
 *
 * Avantage : si on modifie le menu ici, il change sur TOUTES les pages.
 *
 * Variable attendue : $titrePage (texte affiché dans l'onglet du navigateur).
 */

// Opérateur « null coalescent » ?? :
// si $titrePage existe et n'est pas null, on la garde ;
// sinon on utilise la valeur par défaut 'Médiathèque IPNET'.
// Cela évite un avertissement « Undefined variable » si une page oublie de la définir.
$titrePage = $titrePage ?? 'Médiathèque IPNET';

/* La balise de fermeture PHP ci-dessous quitte le mode PHP : tout ce qui suit
   est du HTML envoyé tel quel au navigateur. */
?>
<!doctype html>
<html lang="fr">
<head>
    <!-- Encodage UTF-8 : indispensable pour afficher correctement les accents. -->
    <meta charset="UTF-8">
    <!-- Adapte l'affichage à la largeur de l'écran (téléphones, tablettes). -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php /* <?= ... ?> est le raccourci de <?php echo ... ?>.
             htmlspecialchars() protège le titre (qui peut venir d'un titre de
             livre sur detail.php). On n'utilise pas e() ici pour que l'en-tête
             fonctionne même si fonctions.php n'a pas été inclus. */ ?>
    <title><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?> – Médiathèque IPNET</title>
    <!-- Chemin relatif : le CSS se trouve dans le dossier css/ à la racine du site. -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="entete">
        <h1>Médiathèque IPNET</h1>
        <!-- Menu principal, identique sur toutes les pages. -->
        <nav>
            <a href="index.php">Accueil</a>
            <a href="catalogue.php">Catalogue</a>
            <a href="apropos.php">À propos</a>
        </nav>
    </header>
    <!-- Ouverture du contenu principal ; fermé par </main> dans footer.php. -->
    <main>
