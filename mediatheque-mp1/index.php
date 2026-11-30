<?php
/**
 * ============================================================================
 *  index.php — PAGE D'ACCUEIL
 * ============================================================================
 *
 * Affiche un message de bienvenue et le nombre de livres disponibles,
 * calculé en PHP à partir des données (et non écrit « en dur »).
 *
 * Structure commune à toutes les pages du site :
 *   1. charger les données et les fonctions ;
 *   2. préparer les variables (calculs, traitements) ;
 *   3. inclure l'en-tête ;
 *   4. afficher le contenu HTML ;
 *   5. inclure le pied de page.
 * On fait tous les calculs AVANT d'afficher quoi que ce soit : le HTML ne
 * contient ensuite que de l'affichage simple.
 */

// --- 1. Chargement des données et des fonctions -----------------------------
// __DIR__ est une constante magique : le chemin absolu du dossier de CE fichier.
// Grâce à elle, l'inclusion fonctionne quel que soit le dossier depuis lequel
// PHP est lancé.
// require (et non include) : si le fichier est introuvable, PHP s'arrête avec
// une erreur fatale — logique, car la page ne peut pas fonctionner sans lui.
require __DIR__ . '/data/livres.php';        // crée la variable $livres
require __DIR__ . '/includes/fonctions.php'; // rend disponibles e(), compterLivresDisponibles()...

// --- 2. Préparation des variables -------------------------------------------
$titrePage = 'Accueil';                              // lu par header.php pour <title>
$nbDisponibles = compterLivresDisponibles($livres);  // 7 avec les données actuelles
$nbTotal = count($livres);                           // count() = nombre d'éléments : 10

// --- 3. En-tête HTML commun -------------------------------------------------
require __DIR__ . '/includes/header.php';

// --- 4. Contenu de la page --------------------------------------------------
/* La balise courte « <?= $x ?> » est le raccourci de « <?php echo $x; ?> ».
   On passe quand même les nombres par e() : c'est une bonne habitude
   d'échapper systématiquement tout ce qu'on affiche.
   (Commentaire en bloc, car dans un commentaire « // » la séquence ?> fermerait le PHP.) */
?>
        <h2>Bienvenue à la Médiathèque IPNET</h2>
        <p>Parcourez notre catalogue de livres : romans, informatique, sciences, histoire et jeunesse.</p>

        <p class="stat">
            <strong><?= e($nbDisponibles) ?></strong> livre(s) disponible(s)
            sur <?= e($nbTotal) ?> au catalogue.
        </p>

        <?php /* Lien stylé en bouton grâce à la classe CSS .bouton. */ ?>
        <p><a class="bouton" href="catalogue.php">Voir le catalogue</a></p>
<?php
// --- 5. Pied de page commun (ferme aussi </main>, </body>, </html>) ---------
require __DIR__ . '/includes/footer.php';
?>
