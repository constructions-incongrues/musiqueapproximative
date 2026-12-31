---
title: Désastres visuels
description: Effets sur le texte et la page, avec leurs options
sidebar:
  order: 2
---

## mangelettres

Fait disparaître progressivement certaines lettres du texte.

**Technologie** : GSAP SplitText

**Options** :

- `rate` : Taux de suppression (0.0 à 1.0)
- `letters` : Lettres à supprimer (exemple : `aeiou`)
- `selector` : Sélecteur CSS de l'élément cible

**Exemple** :

```yaml
recettes:
  mange_voyelles:
    enabled: true
    desastre: mangelettres
    options:
      rate: 0.5
      letters: `aeiou`
      selector: "section.content"
```

## splitouine

Animation de texte avec effets de division et de mouvement.

**Technologie** : GSAP SplitText

**Caractéristiques** :

- Division du texte en caractères individuels
- Animations fluides et personnalisables
- Effets de rotation, translation, opacité

## fish

Affiche un poisson animé qui suit le curseur de la souris.

**Technologie** : Lottie

**Comportement** :

- Suivi du curseur avec décalage vertical
- Animation Lottie en boucle
- Superposition en z-index élevé

## light

Crée des rayons lumineux traversant la page.

**Technologie** : CSS + Web Animations API

**Effet** :

- Trois rayons lumineux animés
- Déplacement horizontal de gauche à droite
- Rotation à 45°

## musique

Retire les lettres « M » et les fait défiler sur une portée musicale SVG.

**Technologie** : anime.js + SVG

**Particularités** :

- Extraction des lettres « M » et « m »
- Génération dynamique d'une portée SVG
- Animation sinusoïdale des lettres

## noir / bleu

Change la couleur de fond de la page.

**Implémentation** : CSS simple

**Options** :

- `noir` : Fond noir
- `bleu` : Fond bleu
