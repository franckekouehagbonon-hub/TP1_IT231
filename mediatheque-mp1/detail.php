<?php
/**
 * ============================================================================
 *  detail.php — FICHE DÉTAILLÉE D'UN LIVRE
 * ============================================================================
 *
 * URL attendue : detail.php?id=3   (lien généré par afficherLivre() dans le catalogue)
 *
 * Cas gérés proprement (sans erreur PHP visible) :
 *   detail.php            -> « Aucun identifiant de livre n'a été fourni. »
 *   detail.php?id=abc     -> « L'identifiant fourni est invalide. »
 *   detail.php?id=-5      -> « L'identifiant fourni est invalide. »
 *   detail.php?id=99      -> « Aucun livre ne correspond à cet identifiant. »
 *   detail.php?id=3       -> fiche du livre « Le Petit Prince »
 */

// --- Chargement des données et des fonctions --------------------------------
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

// --- Valeurs par défaut -----------------------------------------------------
$titrePage = 'Détail du livre';
$livre = null;   // restera null tant qu'aucun livre valide n'est trouvé
$erreur = '';    // message expliquant pourquoi le livre n'est pas affiché

// --- Validation de l'identifiant : présent, entier strictement positif, existant ---
// On enchaîne les vérifications avec if / elseif / else : dès qu'un test
// échoue, on s'arrête avec le message d'erreur correspondant.

if (!isset($_GET['id']) || $_GET['id'] === '') {
    // Étape 1 : le paramètre est absent (detail.php) ou vide (detail.php?id=).
    // ! = NON logique ;  || = OU logique.
    $erreur = "Aucun identifiant de livre n'a été fourni.";

} elseif (!is_string($_GET['id']) || filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
    // Étape 2 : la valeur doit être une chaîne (pas un tableau comme ?id[]=1)
    // représentant un entier >= 1.
    // filter_var() avec FILTER_VALIDATE_INT renvoie l'entier si la valeur est
    // valide, ou false sinon. L'option min_range => 1 refuse 0 et les négatifs.
    // Exemples refusés : "abc", "3.5", "0", "-2", "3abc".
    // On compare avec === false (et non == false) car == considérerait aussi
    // l'entier 0 comme « faux ».
    $erreur = "L'identifiant fourni est invalide.";

} else {
    // Étape 3 : l'identifiant est un entier valide. On cherche le livre.
    // (int) convertit la chaîne "3" en entier 3, comme l'exige la signature
    // trouverLivreParId(array $livres, int $id).
    $livre = trouverLivreParId($livres, (int) $_GET['id']);

    if ($livre === null) {
        // Étape 4 : format correct, mais aucun livre ne porte cet id (ex. 99).
        $erreur = "Aucun livre ne correspond à cet identifiant.";
    } else {
        // Livre trouvé : son titre devient le titre de l'onglet du navigateur.
        // (header.php l'échappe avec htmlspecialchars().)
        $titrePage = $livre['titre'];
    }
}

// --- En-tête HTML -----------------------------------------------------------
require __DIR__ . '/includes/header.php';

// --- Affichage : erreur OU fiche du livre -----------------------------------
// Il suffit de tester $livre : il n'est différent de null que si TOUTES les
// étapes de validation ont réussi.
?>
<?php if ($livre === null): ?>
        <h2>Livre introuvable</h2>
        <p class="erreur"><?= e($erreur) ?></p>
<?php else: ?>
        <h2><?= e($livre['titre']) ?></h2>

        <?php /* <dl> = liste de définitions : <dt> pour le libellé (terme),
                 <dd> pour la valeur (définition). Idéal pour une fiche
                 « champ : valeur ». */ ?>
        <dl class="fiche">
            <dt>Auteur</dt>
            <dd><?= e($livre['auteur']) ?></dd>
            <dt>Année de publication</dt>
            <dd><?= e($livre['annee']) ?></dd>
            <dt>Catégorie</dt>
            <dd><?= e(ucfirst($livre['categorie'])) ?></dd>
            <dt>Prix</dt>
            <dd><?= e(formaterPrix($livre['prix'])) ?></dd>
            <dt>Disponibilité</dt>
            <?php /* Même logique que dans afficherLivre() : ternaire qui choisit
                     le <span> et sa classe CSS selon le booléen 'disponible'. */ ?>
            <dd><?= $livre['disponible'] ? '<span class="dispo">Disponible</span>' : '<span class="indispo">Indisponible</span>' ?></dd>
        </dl>
<?php endif; ?>

        <?php /* Lien de retour affiché dans tous les cas (erreur ou succès). */ ?>
        <p><a href="catalogue.php">&larr; Retour au catalogue</a></p>
<?php
// --- Pied de page -----------------------------------------------------------
require __DIR__ . '/includes/footer.php';
?>
