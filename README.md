# 🎙️ Cap Éloquence — Thème WordPress Officiel

## Documentation Technique & Guide Utilisateur

Auteur : GUEYE Madicke (Résilient Voyageur)

---

## 1. Introduction

Le thème **Cap Éloquence** est un thème WordPress professionnel développé spécifiquement pour une structure spécialisée dans l’art oratoire, le leadership et le développement personnel.

Ce thème a été conçu pour répondre à deux objectifs principaux :

* Offrir un outil simple et puissant aux utilisateurs non techniques.
* Fournir une base propre, maintenable et évolutive aux développeurs.

Il repose exclusivement sur les technologies natives de WordPress, sans dépendance à des constructeurs externes.

---

## 2. Vision du projet

Cap Éloquence n’est pas un thème générique.

Il a été pensé comme une véritable plateforme de communication, capable de :

* Valoriser une marque.
* Inspirer confiance.
* Mettre en avant l’expertise.
* Convertir les visiteurs en clients.

Chaque section, chaque animation et chaque composant a été conçu dans une logique d’impact, de lisibilité et de crédibilité.

---

## 3. Public concerné

Ce thème s’adresse à :

* Entrepreneurs
* Coachs
* Formateurs
* Associations
* Centres de formation
* Développeurs WordPress

Il est utilisable sans code, mais reste entièrement personnalisable.

---

## 4. Technologies utilisées

* WordPress 6+
* Gutenberg / FSE
* PHP 8+
* HTML5
* CSS3
* JavaScript ES6

Aucun framework externe n’est utilisé.

---

## 5. Architecture générale

Le thème est structuré de manière modulaire.

```
cap-eloquence/
├─ style.css
├─ functions.php
├─ theme.json
├─ index.php
├─ screenshot.png
├─ templates/
├─ parts/
├─ patterns/
├─ assets/
```

Chaque dossier a un rôle précis.

---

## 6. Fichiers racine

### style.css

Permet à WordPress d’identifier le thème.
Contient les métadonnées officielles.

### functions.php

Cœur fonctionnel du thème.

Gère :

* Scripts
* Styles
* Formulaire
* Sécurité
* Shortcodes
* Hooks

### theme.json

Définit l’identité visuelle globale :

* Couleurs
* Polices
* Tailles
* Espacements

### index.php

Fichier de secours pour éviter les erreurs.

### screenshot.png

Aperçu du thème dans l’administration.

---

## 7. Dossier templates

Contient les modèles principaux du site.

| Fichier         | Rôle            |
| --------------- | --------------- |
| front-page.html | Page d’accueil  |
| page.html       | Pages standards |
| single.html     | Articles        |
| archive.html    | Archives        |
| search.html     | Recherche       |
| 404.html        | Erreur          |
| index.html      | Fallback        |

---

## 8. Dossier parts

Éléments réutilisables.

### header.html

* Logo
* Menu
* Boutons
* Navigation mobile

### footer.html

* Contacts
* Réseaux
* Mentions

### hero.html

Hero générique.

---

## 9. Dossier patterns

Les patterns sont des sections prêtes à l’emploi intégrées à Gutenberg.

Ils permettent de construire un site rapidement.

### Liste principale

* hero-cap.php
* activites.php
* mission.php
* valeurs.php
* grande-photo.php
* temoignages.php
* objectifs.php
* programmes.php
* faq.php
* contact.php
* top-slider.php

Chaque pattern correspond à une section métier.

---

## 10. Dossier assets/css

### theme.css

Fichier principal de design.

Gère :

* Responsive
* Cartes
* Slider
* Boutons
* Formulaires
* Animations

### editor-style.css

Harmonise Gutenberg avec le rendu réel.

---

## 11. Dossier assets/js

### theme.js

Gère :

* Slider
* Menu mobile
* Animations
* Interactions

Code volontairement simple.

---

## 12. Dossier assets/img

Contient toutes les images du thème.

Recommandation : toujours optimiser avant upload.

---

## 13. Système de Slider

Le slider est 100% natif.

Il est défini dans :

* patterns/top-slider.php
* theme.js
* theme.css

Fonctionnalités :

* Autoplay
* Navigation
* Responsive
* Lazy loading

---

## 14. Formulaire de contact

Le formulaire est interne.

Il utilise :

* Nonce
* Captcha mathématique
* Validation PHP
* wp_mail

Avantages :

* Sécurité
* Performance
* Pas de dépendance

---

## 15. Personnalisation (Utilisateur)

### Modifier un texte

1. Ouvrir l’éditeur Gutenberg
2. Cliquer sur le bloc
3. Modifier
4. Enregistrer

### Changer une image

1. Sélectionner l’image
2. Remplacer
3. Publier

### Ajouter une section

1. Ajouter un bloc
2. Onglet Patterns
3. Choisir Cap Éloquence

---

## 16. Personnalisation (Développeur)

### Recommandation

Créer un child-theme.

### Modifier un style

Utiliser theme.css ou theme.json.

### Ajouter une fonctionnalité

Via functions.php.

---

## 17. Installation

1. Copier dans wp-content/themes
2. Activer
3. Régler page d’accueil
4. Vérifier permaliens
5. Tester mails

---

## 18. Déploiement Git

Structure recommandée :

```
cap-eloquence/
README.md
LICENSE
```

Utiliser GitFlow.

---

## 19. Sécurité

Le thème intègre :

* Validation serveur
* Nonces
* Sanitization
* Protection spam

Aucune donnée sensible n’est stockée.

---

## 20. Performance

Optimisations :

* CSS regroupé
* JS léger
* Pas de framework
* Images lazy

Résultat : chargement rapide.

---

## 21. Bonnes pratiques

* Sauvegardes régulières
* Mises à jour WP
* Tests mobile
* SMTP configuré
* CDN conseillé

---

## 22. Évolutivité

Le thème peut accueillir :

* WooCommerce
* LMS
* Espace membre
* Booking
* CRM

Sans refonte complète.

---

## 23. Auteur

Développeur principal :

GUEYE Madicke
Alias : Résilient Voyageur

Projet : Cap Éloquence

---

## 24. Philosophie finale

Ce thème a été conçu comme un outil de transmission.

Il ne s’agit pas seulement d’un design, mais d’un support pour faire passer des messages, créer de l’impact, et construire une image professionnelle durable.

---

## 25. Conclusion

Cap Éloquence est un thème :

* Stable
* Sécurisé
* Moderne
* Orienté business
* Orienté humain

Il constitue une base solide pour toute structure souhaitant valoriser la parole et le leadership.
