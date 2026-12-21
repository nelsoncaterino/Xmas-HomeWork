---
title: Nightlife — Beta 1
description: Mini-Projet Site Web PHP / HTML5 / CSS3 / JavaScript / MySQL / GitHub (FITECH)
date-de-debut: 2026-12-17
---

- [1. Présentation du projet](#1-présentation-du-projet)
- [2. Pages et fonctionnalités de base](#2-pages-et-fonctionnalités-de-base)
  - [Pages principales](#pages-principales)
  - [Calculatrice](#calculatrice)
  - [Fonctionnalités Nightlife](#fonctionnalités-nightlife)
- [3. Améliorations et fonctionnalités avancées](#3-améliorations-et-fonctionnalités-avancées)
- [4. Contraintes HTML5, CSS et Responsive Design](#4-contraintes-html5-css-et-responsive-design)
  - [Responsive Design (obligatoire)](#responsive-design-obligatoire)
- [5. Qualité graphique](#5-qualité-graphique)
- [6. Arborescence du projet](#6-arborescence-du-projet)

---

## 1. Présentation du projet

- Réalisation de **Nightlife**, une plateforme web consacrée à l'univers de la vie nocturne, des clubs, des événements et de la musique.
- Projet développé dans le cadre d'un travail pratique chez **FITECH**.
- Technologies utilisées : **PHP**, **HTML5**, **CSS3**, **JavaScript** et **MySQL**.
- Suivi du développement et gestion des versions avec **Git et GitHub**.
- Première version du projet : **Beta 1**.
- L'objectif est de proposer une plateforme permettant de découvrir des établissements, des événements et des DJs.
- Le projet est conçu pour évoluer progressivement vers une véritable plateforme nightlife, avec une possibilité d'expansion de Bruxelles vers la Belgique, l'Europe et l'international.
- Structure globale organisée autour de plusieurs pages avec un `header`, un menu de navigation et un `footer` personnalisés.

## 2. Pages et fonctionnalités de base

### Pages principales

- **Home** : page d'accueil de Nightlife avec une image, un titre et une courte présentation de la plateforme.
- **DEBUG** : affichage de toutes les sessions PHP actives en mode debug. Cette page devra utiliser JavaScript conformément à la consigne.
- **RESET** : arrêt et réinitialisation des sessions.
- **Mon Profile** : espace personnel affichant un message de bienvenue avec le prénom de l'utilisateur connecté. Redirection vers Login si l'utilisateur n'est pas connecté.
- **Login** : connexion avec le prénom comme identifiant et le mot de passe `cfitech`. Redirection vers le profil si l'utilisateur est déjà connecté.
- **Logout** : déconnexion de l'utilisateur et nettoyage des données de session demandées.

### Calculatrice

- **Addition** : formulaire permettant d'additionner deux nombres et de sauvegarder le résultat.
- **Soustraction** : formulaire permettant de soustraire deux nombres et de sauvegarder le résultat.
- **Multiplication** : formulaire permettant de multiplier deux nombres et de sauvegarder le résultat. <!--Cette page doit intégrer une partie Rust.-->
- **Division** : formulaire permettant de diviser deux nombres, avec gestion de la division par zéro et sauvegarde du résultat. Une boucle infinie cachée est demandée dans la consigne.
- **Calculatrice** : menu principal regroupant les quatre opérations mathématiques.

### Fonctionnalités Nightlife

- **Événements** : présentation des soirées et événements disponibles.
- **Établissements** : découverte des clubs et établissements.
- **Détail établissement** : présentation des informations d'un établissement.
- **DJ & Musique** : présentation de l'univers musical et des DJs.
- **Demandes musicales** : démonstration d'un système de demandes de morceaux.
- **File d'attente musicale** : visualisation des demandes musicales.
- **Now Playing** : affichage du morceau actuellement joué.

## 3. Améliorations et fonctionnalités avancées

- **Affichage conditionnel des onglets** : `Logout` visible uniquement lorsque l'utilisateur est connecté ; `Login` visible uniquement lorsqu'il est déconnecté.
- **Dernier calcul par opération** : mémorisation des deux nombres et du résultat pour chaque opération, avec affichage dans `Mon Profile`.
- **Nettoyage à la déconnexion** : suppression uniquement des opérations réalisées pendant la session, sans supprimer le compteur global ni l'historique persistant.
- **Bibliothèque de fonctions** : création du fichier `functionsMath.php` dans le dossier `functions/`, contenant les fonctions `addition`, `soustraction`, `division` et `multiplication`.
- **Menu Calculatrice** : création d'un menu principal avec quatre sous-onglets correspondant aux opérations mathématiques. Utilisation de JavaScript.
- **Protection des pages** : menu Calculatrice masqué lorsque l'utilisateur est déconnecté. Toute tentative d'accès direct à une page de calcul doit rediriger vers Login, avec le message demandé : « Le monde est méchant ».
- **Compteur global persistant** : affichage du nombre total d'opérations mathématiques réussies dans `Mon Profile`. Le compteur doit être conservé après déconnexion et reconnexion.
- **Historique complet** : sauvegarde de toutes les opérations mathématiques dans MySQL et affichage dans le profil sous forme d'un tableau de quatre colonnes : `opérations`, `nombre 1`, `nombre 2` et `résultat`.
- **Mise en page** : fond gris très clair sur toutes les pages, à l'exception de Login.
- **Avatar** : ajout d'une image de profil dans `Mon Profile`.
- **Champ résultat** : affichage du résultat des calculs directement dans un formulaire.
- **Date et heure** : affichage dynamique de la date et de l'heure actuelle dans le footer.
- **Icônes mathématiques** : affichage des signes des opérations et du signe égal entre les champs des formulaires.
- **Animations** : ajout d'animations CSS pour dynamiser l'interface.
- **Éléments graphiques** : intégration des éléments visuels supplémentaires demandés dans le travail pratique.
- **Voiture animée** : ajout d'une voiture en mouvement.
- **Déconnexion** : suppression des éléments de session demandés, notamment les opérations temporaires.

## 4. Contraintes HTML5, CSS et Responsive Design

- **PHP** : gestion du backend, des sessions, de l'authentification, des formulaires et des opérations.
- **MySQL** : stockage des utilisateurs et de l'ensemble des opérations mathématiques.
- **HTML5** : utilisation des balises sémantiques (`header`, `nav`, `main`, `section`, `article`, `footer`, etc.). Formulaires correctement construits avec des balises `label`.
- **CSS3** : création d'un design personnalisé avec marges, paddings, bordures, animations, transitions et effets `:hover`.
- **JavaScript** : gestion des interactions, du menu Calculatrice et des éléments dynamiques.
- **Bootstrap non autorisé** : le CSS doit être réalisé manuellement.
<!-- - **Rust** : intégration d'une partie Rust dans la page Multiplication, conformément à la consigne.
- **Three.js** : intégration d'un élément utilisant Three.js conformément au document de consignes, sous réserve de validation des technologies autorisées. -->
- **Validation** : pages structurées et sans erreurs majeures.

### Responsive Design (obligatoire)

Le site devra être utilisable sur :

- Ordinateur portable en résolution 2K.
- Smartphone, avec une attention particulière à la compatibilité demandée avec l'iPhone 1.

Les éléments devront s'adapter automatiquement aux différentes tailles d'écran :

- Menu de navigation utilisable avec un menu burger sur mobile.
- Images proportionnelles.
- Formulaires adaptatifs.
- Textes lisibles.
- Tableaux consultables sur mobile avec défilement horizontal ou adaptation.
- Utilisation obligatoire des **Media Queries**.

## 5. Qualité graphique

- **Identité visuelle** : univers sombre et moderne inspiré de la vie nocturne.
- **Couleurs principales** : noir, gris foncé, blanc et rose fluo.
- **Cohérence graphique** : harmonisation des couleurs, tailles, espacements et polices.
- **Navigation** : menus simples, lisibles et intuitifs.
- **Animations** : transitions fluides et animations discrètes.
- **Images et icônes** : illustrations adaptées aux clubs, aux événements et à la musique.
- **Formulaires** : champs et boutons personnalisés.
- **Expérience utilisateur** : interface claire, moderne et agréable à utiliser.

Le site doit donner l'impression d'une véritable plateforme web et non d'un simple assemblage de textes et de boutons.

## 6. Arborescence du projet

```text
Nightlife/
│
├── index.php
├── login.php
├── logout.php
├── profile.php
├── debug.php
├── reset.php
│
├── events.php
├── establishments.php
├── establishment.php
├── music.php
├── queue.php
├── now-playing.php
│
├── calculatrice/
│   ├── index.php
│   ├── addition.php
│   ├── soustraction.php
│   ├── multiplication.php
│   └── division.php
│
├── config/
│   └── database.php
│
├── css/
│   └── style.css
│
├── js/
│   └── main.js
│
├── images/
│
├── assets/
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── menu.php
│
└── functions/
    └── functionsMath.php
```

---

**Nom du projet :** Nightlife  
**Version :** Beta 1  
**Centre de formation :** FITECH  
**Backend :** PHP  
**Frontend :** HTML5 / CSS3 / JavaScript  
**Base de données :** MySQL  
**Gestion de versions :** Git / GitHub  

*Nightlife — Discover the night. Experience the music.*