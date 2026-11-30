<?php
/**
 * ============================================================================
 *  apropos.php — PAGE « À PROPOS »
 * ============================================================================
 *
 * Page essentiellement statique (texte fixe), avec un seul élément dynamique :
 * la date du jour, calculée par la fonction dateDuJour().
 *
 * Remarque : cette page n'inclut PAS data/livres.php, car elle n'a pas besoin
 * de la liste des livres. On ne charge que ce qui est utile.
 */

// Seules les fonctions sont nécessaires (pour e() et dateDuJour()).
require __DIR__ . '/includes/fonctions.php';

$titrePage = 'À propos'; // titre de l'onglet, lu par header.php

require __DIR__ . '/includes/header.php';
?>
        <h2>À propos de la Médiathèque IPNET</h2>
        <p>
            La Médiathèque IPNET met à la disposition des étudiants et du personnel de
            l'institut un fonds de livres variés : littérature africaine, ouvrages
            techniques d'informatique, sciences et histoire.
        </p>
        <p>
            Ce site est une première version de son catalogue en ligne, réalisée dans le
            cadre de l'UE IT 231 – Développement Web I. Les données sont stockées dans
            un tableau PHP, sans base de données.
        </p>

        <?php /* Date en français, ex. « lundi 30 novembre 2026 »,
                 recalculée à chaque chargement de la page. */ ?>
        <p class="stat">Nous sommes le <strong><?= e(dateDuJour()) ?></strong>.</p>
<?php
require __DIR__ . '/includes/footer.php';
?>
