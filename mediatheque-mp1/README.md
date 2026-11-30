# Médiathèque IPNET – Catalogue dynamique (TP 1 – IT 231)

## Description

Premier site web de la médiathèque IPNET, réalisé en PHP 8 sans framework ni base de données.
Les livres sont stockés dans un tableau associatif PHP (`data/livres.php`) et les pages HTML
sont générées dynamiquement à partir de ces données.

Projet réalisé dans le cadre de l'UE **IT 231 – Développement Web I** (Licence 2, Semestre 3, 2026-2027).

## Prérequis

- PHP **8.0 ou supérieur**
- Un serveur local : XAMPP, WAMP, MAMP, Laragon, ou le serveur intégré de PHP
- Un navigateur web

## Installation et lancement

### Avec XAMPP / WAMP / Laragon

1. Copier le dossier `mediatheque-mp1` dans `htdocs` (XAMPP) ou `www` (WAMP, Laragon).
2. Démarrer Apache.
3. Ouvrir `http://localhost/mediatheque-mp1/` dans le navigateur.

### Avec le serveur intégré de PHP

```bash
cd mediatheque-mp1
php -S localhost:8000
```

Puis ouvrir `http://localhost:8000/`.

> Les pages doivent être ouvertes via `http://localhost/...` : un double-clic sur un fichier
> `.php` n'exécute pas le code PHP.

## Structure du projet

```
mediatheque-mp1/
├── index.php          Page d'accueil
├── catalogue.php      Liste des livres + filtrage par catégorie
├── detail.php         Détail d'un livre (detail.php?id=3)
├── apropos.php        Présentation + date du jour
├── includes/
│   ├── header.php     En-tête et menu communs
│   ├── footer.php     Pied de page commun
│   └── fonctions.php  Fonctions utilitaires
├── data/
│   └── livres.php     Tableau $livres (10 livres)
├── css/
│   └── style.css      Feuille de style
└── README.md
```

## Fonctionnalités réalisées

- **Accueil** : message de bienvenue, lien vers le catalogue, nombre de livres disponibles
  (calculé en PHP).
- **Catalogue** : tableau de tous les livres (titre, auteur, année, catégorie, prix,
  disponibilité) et nombre de livres affichés.
- **Filtrage par catégorie** : liens `catalogue.php?categorie=roman`. Le paramètre est validé ;
  un message s'affiche si la catégorie n'existe pas, et un lien permet de revenir à la liste complète.
- **Détail d'un livre** : `detail.php?id=3`, avec message d'erreur propre si l'identifiant est
  absent, invalide ou inexistant.
- **À propos** : présentation statique et date du jour affichée par une fonction PHP.

### Fonctions de `includes/fonctions.php`

| Fonction | Rôle |
|---|---|
| `afficherLivre(array $livre): string` | Retourne la ligne HTML d'un livre |
| `filtrerParCategorie(array $livres, string $categorie): array` | Filtre les livres par catégorie |
| `trouverLivreParId(array $livres, int $id): ?array` | Retourne un livre ou `null` |
| `compterLivresDisponibles(array $livres): int` | Compte les livres disponibles |

Fonctions complémentaires : `e()` (raccourci de `htmlspecialchars()`), `formaterPrix()`,
`listerCategories()`, `dateDuJour()`.

## Sécurité de base

- Toutes les données affichées passent par `htmlspecialchars()`.
- Les paramètres GET `categorie` et `id` sont validés avant utilisation
  (type, valeur entière positive, existence).

## Auteur

EKOUE Franck – LPGL, IPNET Institute of Technology
