---
title: New WebSite for NDBI (NeuroDivergent Brain Intelligences)
description: Mini-Projet Site Web PHP / HTML / CSS / GitHub (FITECH)
date-de-debut: 2026-12-17
---

- [1. Présentation du projet](#1-présentation-du-projet)
- [2. Pages et fonctionnalités de base](#2-pages-et-fonctionnalités-de-base)
- [3. Améliorations et fonctionnalités avancées](#3-améliorations-et-fonctionnalités-avancées)
- [4. Contraintes HTML5, CSS et Responsive Design](#4-contraintes-html5-css-et-responsive-design)
- [5. Qualité graphique](#5-qualité-graphique)
- [6. Arborescence du projet](#6-arborescence-du-projet)
- [7. Échéances, GitHub et présentation](#7-échéances-github-et-présentation)

---

## 1. Présentation du projet
- Réalisation d'un site web en **PHP**, **HTML5** et **CSS** avec suivi de version sur **GitHub** (centre de formation **FITECH**).
- Structure globale articulée autour de **9 pages différentes** avec `header` et `footer` personnalisables.

## 2. Pages et fonctionnalités de base
- **Home** : page d'accueil avec titre, image, et courte description sur le sujet de ton choix.
- **DEBUG** : affichage de toutes les sessions actives en mode debug.
- **RESET** : arrêt et réinitialisation de toutes les sessions.
- **Addition** : formulaire à 2 nombres (chiffres/numéros uniquement) avec affichage et sauvegarde du résultat.
- **Multiplication** : formulaire à 2 nombres (chiffres/numéros uniquement) avec affichage et sauvegarde du résultat.
- **Division** : formulaire à 2 nombres (chiffres/numéros uniquement), gestion et message d'erreur pour la **division par 0**, et sauvegarde du résultat.
- **Soustraction** : formulaire à 2 nombres (chiffres/numéros uniquement) avec affichage et sauvegarde du résultat.
- **Mon Profile** : affiche un message de bienvenue avec le prénom si connecté, ou redirige vers `Login` sinon.
- **Login** : connexion via le prénom comme login et le mot de passe `cfitech` ; redirige vers `Mon Profile` si l'utilisateur est déjà connecté.
- **Logout** : déconnexion de l'utilisateur.
- **Navigation & Footer** : mise en surbrillance de l'onglet actif (sauf `Logout`) et pied de page contenant les onglets **Home**, **Debug** et **Reset**.

## 3. Améliorations et fonctionnalités avancées
- **Affichage conditionnel des onglets** : `Logout` visible uniquement si connecté ; `Login` visible uniquement si déconnecté.
- **Dernier calcul par opération** : mémorisation des 2 nombres et du résultat pour chaque opération et affichage dans `Mon Profile` (ex. *« Votre dernière division faite, est: nb1 divisé par nb2 donne résultat »*).
- **Nettoyage à la déconnexion** : suppression uniquement des opérations effectuées lors de la déconnexion.
- **Bibliothèque de fonctions** : création de `functionsMath.php` dans le dossier `functions/` contenant au minimum `addition`, `soustraction`, `division` et `multiplication`.
- **Menu Calculatrice** : onglet principal **Calculatrice** regroupant en sous-onglets **Addition**, **Division**, **Multiplication** et **Soustraction**.
- **Visibilité & sécurité des pages de calcul** : menu `Calculatrice` masqué si non connecté et redirection vers `Login` en cas d'accès direct par URL (ex. `addition.php`).
- **Compteur global persistant** : affichage dans `Mon Profile` du nombre total d'opérations réussies, conservé même après déconnexion et reconnexion.
- **Mise en page et fond** : styles CSS (centrage, marges, etc.) avec un fond gris très clair sur toutes les pages **sauf** `Login`.
- **Avatar** : ajout d'une petite image de profil visible dans `Mon Profile`.
- **Champ résultat** : affichage du résultat des calculs directement dans un formulaire.
- **Date et heure** : affichage de la date et de l'heure/minutes actuelles dans le footer.
- **Icônes d'opération** : ajout d'une image du signe mathématique entre les 2 champs de saisie et d'une image du signe `=` entre le 2e champ et le champ résultat.
- **Historique complet** : sauvegarde de **toutes** les opérations effectuées et affichage dans `Mon Profile` sous forme d'un tableau de 4 colonnes : `opérations`, `nombre 1`, `nombre 2` et `résultat`.

## 4. Contraintes HTML5, CSS et Responsive Design
- **HTML5** : utilisation des balises sémantiques (`header`, `nav`, `main`, `section`, `article`, `footer`, etc.), formulaires avec `<label>` et pages valides sans erreurs majeures.
- **CSS** : design moderne et cohérent (couleurs, polices, marges, paddings, bordures, `:hover`, transitions, dimensions d'images, style personnalisé des boutons/formulaires/menus). **Bootstrap non autorisé** (une partie du CSS doit être écrite soi-même).
- **Responsive Design (obligatoire)** : compatibilité ordinateur et smartphone avec **Media Queries**, menu adapté (menu burger conseillé sur mobile), images proportionnelles, formulaires adaptatifs, textes lisibles et tableaux consultables sur mobile (scroll horizontal ou adaptation).

## 5. Qualité graphique
- Évaluation sur l'harmonie des couleurs, la cohérence du design, l'organisation des informations, la lisibilité, le choix des polices, les icônes/images et l'aspect général d'un véritable site web (texte et boutons bruts insuffisants).

## 6. Arborescence du projet
```text
ProjetPHP/
├── index.php
├── login.php
├── logout.php
├── profile.php
├── debug.php
├── reset.php
├── addition.php
├── soustraction.php
├── multiplication.php
├── division.php
├── css/
│   └── style.css
├── images/
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── menu.php
├── functions/
│   └── functionsMath.php
└── assets/
```

## 7. Échéances, GitHub et présentation
- **Date limite de rendu** : semaine du **3 janvier 2026 à 23h59** sur **GitHub**.
- **Commits** : au moins **20 commits** attendus.
- **Présentation** : revue/retours le **4 janvier**, puis présentation de la version finale devant la classe dans les jours suivants.