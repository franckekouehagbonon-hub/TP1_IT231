<?php
/**
 * ============================================================================
 *  includes/fonctions.php — FONCTIONS UTILITAIRES
 * ============================================================================
 *
 * Ce fichier regroupe toutes les fonctions réutilisées par les pages.
 * Intérêt : on écrit la logique UNE seule fois et on l'appelle partout
 * (principe « DRY » : Don't Repeat Yourself).
 *
 * Il est chargé dans chaque page avec :
 *     require __DIR__ . '/includes/fonctions.php';
 *
 * Notation utilisée dans les signatures (PHP 8) :
 *   function nom(type $param): typeRetour
 *   - string|int|float  = « type union » : le paramètre peut être l'un OU l'autre ;
 *   - ?array            = « type nullable » : un tableau OU null.
 * Si on passe une valeur du mauvais type, PHP déclenche une erreur : c'est
 * une sécurité supplémentaire.
 */

/**
 * e() — Échappe une valeur avant de l'afficher dans le HTML.
 *
 * C'est la protection contre les failles XSS (injection de code JavaScript).
 * htmlspecialchars() transforme les caractères spéciaux en entités HTML :
 *     <  devient  &lt;      >  devient  &gt;
 *     "  devient  &quot;    '  devient  &#039;   (grâce à ENT_QUOTES)
 *     &  devient  &amp;
 * Ainsi, si une donnée contient « <script> », elle s'affiche comme du texte
 * au lieu d'être exécutée par le navigateur.
 *
 * Le nom très court « e » (pour « escape ») rend l'usage pratique :
 *     <?= e($livre['titre']) ?>
 *
 * (string) $valeur : on convertit d'abord en chaîne, car htmlspecialchars()
 * n'accepte que des chaînes (les nombres comme l'année ou l'id sont convertis).
 * 'UTF-8' : l'encodage des caractères, pour bien gérer les accents.
 */
function e(string|int|float $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

/**
 * formaterPrix() — Met en forme un prix en FCFA.
 * Exemple : 4500 -> "4 500 FCFA".
 *
 * number_format($nombre, $decimales, $separateurDecimal, $separateurMilliers)
 *   - 0   : aucune décimale (le FCFA n'a pas de centimes) ;
 *   - ',' : séparateur décimal à la française (inutilisé ici puisque 0 décimale) ;
 *   - ' ' : espace comme séparateur des milliers.
 * L'opérateur « . » concatène (colle) deux chaînes.
 */
function formaterPrix(int|float $prix): string
{
    return number_format($prix, 0, ',', ' ') . ' FCFA';
}

/**
 * afficherLivre() — Construit le HTML d'une ligne de tableau (<tr>) pour un livre.
 *
 * La fonction ne fait PAS d'echo : elle RETOURNE une chaîne de caractères.
 * C'est la page appelante (catalogue.php) qui décide de l'afficher avec <?= ... ?>.
 * Cette séparation rend la fonction plus réutilisable et plus facile à tester.
 *
 * Toutes les données du livre passent par e() pour éviter les failles XSS.
 */
function afficherLivre(array $livre): string
{
    // Opérateur ternaire :  condition ? valeurSiVrai : valeurSiFaux
    // Selon la disponibilité, on prépare un <span> avec une classe CSS différente
    // (.dispo = gras, .indispo = barré, voir css/style.css).
    // Ce HTML est écrit par nous (pas une donnée externe), donc pas besoin de e().
    $disponibilite = $livre['disponible']
        ? '<span class="dispo">Disponible</span>'
        : '<span class="indispo">Indisponible</span>';

    // Construction progressive de la chaîne :
    //   $html  = "..."  initialise la variable,
    //   $html .= "..."  AJOUTE du texte à la fin (concaténation-affectation).
    // Les "\n" (entre guillemets doubles) sont des retours à la ligne : ils
    // rendent seulement le code source HTML plus lisible (Ctrl+U dans le navigateur).
    $html  = "        <tr>\n";
    $html .= '            <td>' . e($livre['id']) . "</td>\n";

    // Le titre est un lien vers la page de détail : detail.php?id=3 par exemple.
    // Le "?id=..." est un paramètre GET que detail.php lira dans $_GET['id'].
    $html .= '            <td><a href="detail.php?id=' . e($livre['id']) . '">'
           . e($livre['titre']) . "</a></td>\n";
    $html .= '            <td>' . e($livre['auteur']) . "</td>\n";
    $html .= '            <td>' . e($livre['annee']) . "</td>\n";

    // ucfirst() met la première lettre en majuscule : "roman" -> "Roman".
    $html .= '            <td>' . e(ucfirst($livre['categorie'])) . "</td>\n";
    $html .= '            <td>' . e(formaterPrix($livre['prix'])) . "</td>\n";
    $html .= '            <td>' . $disponibilite . "</td>\n";
    $html .= "        </tr>\n";

    return $html;
}

/**
 * filtrerParCategorie() — Retourne uniquement les livres d'une catégorie donnée.
 * La comparaison ignore la casse : "Roman", "ROMAN" et "roman" donnent le même résultat.
 *
 * Exemple : filtrerParCategorie($livres, 'histoire') -> les livres n°7 et n°10.
 */
function filtrerParCategorie(array $livres, string $categorie): array
{
    // strtolower() passe la chaîne en minuscules.
    $categorie = strtolower($categorie);

    // array_filter() parcourt le tableau et ne garde que les éléments pour
    // lesquels la fonction de rappel (« callback ») renvoie true.
    //
    // fn(...) => ...  est une « fonction fléchée » (arrow function, PHP 7.4+) :
    // une petite fonction anonyme sur une ligne. Elle a accès automatiquement
    // à $categorie, définie juste au-dessus.
    //
    // === compare la valeur ET le type (comparaison stricte, plus sûre que ==).
    $resultat = array_filter(
        $livres,
        fn(array $livre): bool => strtolower($livre['categorie']) === $categorie
    );

    // array_filter() CONSERVE les indices d'origine (par ex. 0, 1, 7).
    // array_values() renumérote le tableau proprement : 0, 1, 2...
    return array_values($resultat);
}

/**
 * trouverLivreParId() — Cherche un livre à partir de son identifiant.
 * Retourne le tableau du livre s'il est trouvé, sinon null.
 *
 * Le type de retour ?array signifie « un array OU null ».
 * La page detail.php teste ensuite  if ($livre === null)  pour afficher une erreur.
 */
function trouverLivreParId(array $livres, int $id): ?array
{
    // Parcours séquentiel : on examine les livres un par un.
    foreach ($livres as $livre) {
        // Comparaison stricte : $id est un int (garanti par le typage du
        // paramètre) et $livre['id'] aussi, donc === fonctionne correctement.
        if ($livre['id'] === $id) {
            // return arrête immédiatement la fonction : inutile de continuer
            // la boucle une fois le livre trouvé.
            return $livre;
        }
    }

    // Si la boucle se termine sans rien trouver, aucun livre ne correspond.
    return null;
}

/**
 * compterLivresDisponibles() — Compte les livres dont 'disponible' vaut true.
 * Utilisée sur la page d'accueil (index.php).
 *
 * Algorithme classique du « compteur » : on part de 0 et on ajoute 1
 * chaque fois que la condition est vraie.
 */
function compterLivresDisponibles(array $livres): int
{
    $compteur = 0;

    foreach ($livres as $livre) {
        // 'disponible' est un booléen : pas besoin d'écrire "=== true".
        if ($livre['disponible']) {
            $compteur++; // équivaut à $compteur = $compteur + 1;
        }
    }

    return $compteur;
}

/**
 * listerCategories() — Retourne la liste des catégories distinctes, triées A→Z.
 * Résultat ici : ['histoire', 'informatique', 'jeunesse', 'roman', 'science'].
 *
 * Avantage : la liste est calculée à partir des données. Si on ajoute un livre
 * d'une nouvelle catégorie dans data/livres.php, le bouton de filtre apparaît
 * automatiquement dans catalogue.php, sans modifier le code.
 */
function listerCategories(array $livres): array
{
    // array_column($livres, 'categorie') extrait la colonne « categorie » de
    //   chaque livre : ['roman', 'roman', 'jeunesse', 'informatique', ...]
    // array_unique() supprime ensuite les doublons.
    $categories = array_unique(array_column($livres, 'categorie'));

    // sort() trie le tableau par ordre alphabétique ET renumérote ses indices.
    // Attention : sort() modifie le tableau « sur place » (passage par
    // référence) et ne retourne pas le tableau trié.
    sort($categories);

    return $categories;
}

/**
 * dateDuJour() — Retourne la date du jour en toutes lettres et en français.
 * Exemple : "lundi 30 novembre 2026".
 *
 * Pourquoi ne pas utiliser simplement date() ? Parce que date() affiche les
 * noms de jours et de mois en anglais (Monday, November...). On utilise donc
 * nos propres tableaux de traduction.
 */
function dateDuJour(): string
{
    // Indices 0 à 6 : le format 'w' de PHP renvoie 0 pour dimanche, 1 pour lundi...
    $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];

    // « 1 => 'janvier' » force le premier indice à 1 ; les suivants continuent
    // automatiquement (2 => 'février', ..., 12 => 'décembre').
    // Ainsi l'indice correspond directement au numéro du mois.
    $mois  = [
        1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
        'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre',
    ];

    // Objet DateTime représentant « maintenant », dans le fuseau horaire de
    // Lomé (Togo), pour avoir la bonne date quel que soit le réglage du serveur.
    $maintenant = new DateTime('now', new DateTimeZone('Africa/Lome'));

    // format() renvoie une chaîne selon des lettres-codes :
    //   'w' = numéro du jour de la semaine (0-6)
    //   'j' = jour du mois sans zéro initial (1-31)
    //   'n' = numéro du mois sans zéro initial (1-12)
    //   'Y' = année sur 4 chiffres
    // (int) convertit la chaîne en entier pour l'utiliser comme indice de tableau.
    return $jours[(int) $maintenant->format('w')] . ' '
         . $maintenant->format('j') . ' '
         . $mois[(int) $maintenant->format('n')] . ' '
         . $maintenant->format('Y');
}
