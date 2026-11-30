<?php
/**
 * ============================================================================
 *  data/livres.php — DONNÉES DU CATALOGUE
 * ============================================================================
 *
 * Ce fichier joue le rôle d'une « base de données » très simple.
 * Le projet n'utilise pas MySQL : tous les livres sont rangés dans une seule
 * variable PHP, $livres, qui est un TABLEAU DE TABLEAUX :
 *
 *   - $livres est un tableau indexé (indices 0, 1, 2 … 9) ;
 *   - chaque élément est un tableau ASSOCIATIF qui décrit un livre
 *     avec des clés nommées (comme les colonnes d'une table SQL).
 *
 * Clés utilisées pour chaque livre :
 *   'id'         (int)    identifiant unique, utilisé dans l'URL detail.php?id=…
 *   'titre'      (string) titre du livre
 *   'auteur'     (string) nom de l'auteur
 *   'annee'      (int)    année de publication
 *   'categorie'  (string) catégorie en minuscules (sert au filtrage)
 *   'prix'       (int)    prix en FCFA, sans espace ni symbole
 *                         (le formatage « 4 500 FCFA » est fait par formaterPrix())
 *   'disponible' (bool)   true = disponible, false = emprunté / indisponible
 *
 * Comment ce fichier est utilisé :
 *   Les pages font   require __DIR__ . '/data/livres.php';
 *   ce qui « colle » ce code dans la page : la variable $livres devient
 *   alors utilisable dans cette page.
 *
 * Remarque : ce fichier ne contient que du PHP, il n'a donc pas de balise
 * de fermeture « ?> ». C'est une bonne pratique : cela évite d'envoyer par
 * erreur des espaces ou retours à la ligne au navigateur.
 */

// Syntaxe courte des tableaux : [ ... ] équivaut à array( ... ).
// L'opérateur « => » associe une clé à une valeur.
$livres = [
    [
        'id'         => 1,
        'titre'      => 'Une si longue lettre',
        'auteur'     => 'Mariama Bâ',
        'annee'      => 1979,
        'categorie'  => 'roman',
        'prix'       => 4500,
        'disponible' => true,
    ],
    [
        'id'         => 2,
        // Guillemets doubles ici car le titre contient une apostrophe (').
        'titre'      => "L'Enfant noir",
        'auteur'     => 'Camara Laye',
        'annee'      => 1953,
        'categorie'  => 'roman',
        'prix'       => 3800,
        'disponible' => true,
    ],
    [
        'id'         => 3,
        'titre'      => 'Le Petit Prince',
        'auteur'     => 'Antoine de Saint-Exupéry',
        'annee'      => 1943,
        'categorie'  => 'jeunesse',
        'prix'       => 3000,
        'disponible' => false,
    ],
    [
        'id'         => 4,
        'titre'      => 'Clean Code',
        'auteur'     => 'Robert C. Martin',
        'annee'      => 2008,
        'categorie'  => 'informatique',
        'prix'       => 28000,
        'disponible' => true,
    ],
    [
        'id'         => 5,
        'titre'      => 'Apprendre PHP et MySQL',
        'auteur'     => 'Jean-Pierre Dupont',
        'annee'      => 2020,
        'categorie'  => 'informatique',
        'prix'       => 18500,
        'disponible' => true,
    ],
    [
        'id'         => 6,
        'titre'      => 'Une brève histoire du temps',
        'auteur'     => 'Stephen Hawking',
        'annee'      => 1988,
        'categorie'  => 'science',
        'prix'       => 9000,
        'disponible' => false,
    ],
    [
        'id'         => 7,
        // Autre façon de gérer l'apostrophe : guillemets simples + antislash (\').
        'titre'      => 'Sapiens : une brève histoire de l\'humanité',
        'auteur'     => 'Yuval Noah Harari',
        'annee'      => 2011,
        'categorie'  => 'histoire',
        'prix'       => 12000,
        'disponible' => true,
    ],
    [
        'id'         => 8,
        'titre'      => 'Les Soleils des indépendances',
        'auteur'     => 'Ahmadou Kourouma',
        'annee'      => 1968,
        'categorie'  => 'roman',
        'prix'       => 5000,
        'disponible' => true,
    ],
    [
        'id'         => 9,
        'titre'      => 'Algorithmique : cours et exercices',
        'auteur'     => 'Thomas H. Cormen',
        'annee'      => 2010,
        'categorie'  => 'informatique',
        'prix'       => 32000,
        'disponible' => false,
    ],
    [
        'id'         => 10,
        'titre'      => 'Histoire générale de l\'Afrique',
        'auteur'     => 'Joseph Ki-Zerbo',
        'annee'      => 1972,
        'categorie'  => 'histoire',
        'prix'       => 15000,
        'disponible' => true,
    ],
];
