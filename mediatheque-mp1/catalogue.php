<?php
/**
 * ============================================================================
 *  catalogue.php — LISTE DES LIVRES + FILTRAGE PAR CATÉGORIE
 * ============================================================================
 *
 * URL possibles :
 *   catalogue.php                     -> tous les livres
 *   catalogue.php?categorie=roman     -> uniquement les romans
 *   catalogue.php?categorie=xyz       -> message d'erreur (catégorie inconnue)
 *
 * Le texte après « ? » dans l'URL est la « chaîne de requête » (query string).
 * PHP la décode automatiquement dans le tableau superglobal $_GET :
 *   catalogue.php?categorie=roman  =>  $_GET['categorie'] vaut 'roman'.
 *
 * RÈGLE DE SÉCURITÉ : $_GET vient de l'utilisateur, qui peut taper n'importe
 * quoi dans l'URL. On ne lui fait donc JAMAIS confiance : on le valide avant
 * de s'en servir, et on l'échappe avant de l'afficher.
 */

// --- Chargement des données et des fonctions --------------------------------
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

// --- Valeurs par défaut (cas « aucun filtre ») ------------------------------
$titrePage = 'Catalogue';
$categories = listerCategories($livres); // catégories existantes, triées A→Z
$message = '';                           // message d'erreur ('' = pas d'erreur)
$livresAffiches = $livres;               // par défaut : tous les livres
$categorieActive = '';                   // catégorie sélectionnée ('' = aucune)

// --- Filtrage : le paramètre GET "categorie" est validé avant utilisation ---
// Trois conditions, toutes nécessaires (opérateur && = ET) :
//   1. isset()      : le paramètre existe bien dans l'URL ;
//   2. is_string()  : c'est une chaîne. Un petit malin pourrait écrire
//                     ?categorie[]=x, et PHP fournirait alors un TABLEAU,
//                     ce qui ferait planter strtolower() ;
//   3. trim(...) !== '' : la valeur n'est pas vide (ni composée d'espaces).
//                     trim() supprime les espaces au début et à la fin.
// Grâce à « l'évaluation paresseuse », si la condition 1 est fausse, PHP ne
// teste pas les suivantes : aucun risque d'accéder à une clé inexistante.
if (isset($_GET['categorie']) && is_string($_GET['categorie']) && trim($_GET['categorie']) !== '') {
    // Normalisation : sans espaces et en minuscules, pour que
    // ?categorie=Roman et ?categorie=ROMAN fonctionnent aussi.
    $demande = strtolower(trim($_GET['categorie']));

    // in_array(valeur, tableau, true) : la catégorie fait-elle partie de la
    // liste autorisée ? (« liste blanche »). Le 3e argument true active la
    // comparaison stricte (===).
    if (in_array($demande, $categories, true)) {
        // Catégorie valide : on la mémorise et on filtre les livres.
        $categorieActive = $demande;
        $livresAffiches = filtrerParCategorie($livres, $demande);
    } else {
        // Catégorie inconnue : message d'erreur, aucun livre affiché.
        // La valeur saisie est échappée avec e() car elle sera réaffichée
        // dans la page : sans cela, ?categorie=<script>... serait exécuté (XSS).
        // \' permet d'écrire une apostrophe dans une chaîne entre guillemets simples.
        $message = 'La catégorie « ' . e($demande) . ' » n\'existe pas.';
        $livresAffiches = [];
    }
}
// Si le paramètre est absent ou invalide (vide, tableau...), on ne fait rien :
// les valeurs par défaut s'appliquent et tous les livres sont affichés.

// --- En-tête HTML -----------------------------------------------------------
require __DIR__ . '/includes/header.php';
?>
        <h2>Catalogue des livres</h2>

        <?php /*
          Barre de filtres : un lien « Tous » + un lien par catégorie.
          aria-label décrit la zone pour les lecteurs d'écran (accessibilité).

          Le lien reçoit la classe CSS "actif" (fond noir) quand il correspond
          au filtre en cours. Le ternaire renvoie soit ' class="actif"', soit ''.
          « Tous » est actif seulement s'il n'y a ni filtre ni erreur.
        */ ?>
        <nav class="filtres" aria-label="Filtrer par catégorie">
            <a href="catalogue.php"<?= $categorieActive === '' && $message === '' ? ' class="actif"' : '' ?>>Tous</a>
<?php
// Syntaxe alternative « foreach (...): ... endforeach; » : plus lisible quand
// on mélange PHP et HTML qu'avec des accolades { }.
// urlencode() encode les caractères spéciaux pour l'URL (espaces, accents...),
// puis e() protège le résultat pour l'attribut HTML href.
foreach ($categories as $categorie): ?>
            <a href="catalogue.php?categorie=<?= e(urlencode($categorie)) ?>"<?= $categorieActive === $categorie ? ' class="actif"' : '' ?>><?= e(ucfirst($categorie)) ?></a>
<?php endforeach; ?>
        </nav>

<?php
// --- Deux affichages possibles : erreur OU tableau des livres ---------------
if ($message !== ''): ?>
        <?php /* $message est affiché sans e() car il a DÉJÀ été échappé lors de
                 sa construction (plus haut). L'échapper deux fois afficherait
                 « &amp;lt; » au lieu de « < ». */ ?>
        <p class="erreur"><?= $message ?></p>
        <p><a href="catalogue.php">&larr; Revenir au catalogue complet</a></p>
<?php else: ?>
        <?php /* count() donne le nombre de livres effectivement affichés
                 (10 sans filtre, 3 pour « roman », etc.). */ ?>
        <p class="stat"><?= count($livresAffiches) ?> livre(s) affiché(s).</p>

        <table>
            <?php /* <thead> : ligne d'en-tête des colonnes. */ ?>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Année</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Disponibilité</th>
                </tr>
            </thead>
            <?php /* <tbody> : une ligne <tr> par livre, générée par afficherLivre()
                     (voir includes/fonctions.php). La fonction échappe déjà
                     toutes les données, on peut donc afficher son résultat tel quel. */ ?>
            <tbody>
<?php foreach ($livresAffiches as $livre): ?>
<?= afficherLivre($livre) ?>
<?php endforeach; ?>
            </tbody>
        </table>

<?php
    // Lien de retour affiché uniquement quand un filtre est actif.
    if ($categorieActive !== ''): ?>
        <p><a href="catalogue.php">&larr; Revenir au catalogue complet</a></p>
<?php endif; ?>
<?php endif; ?>
<?php
// --- Pied de page -----------------------------------------------------------
require __DIR__ . '/includes/footer.php';
?>
