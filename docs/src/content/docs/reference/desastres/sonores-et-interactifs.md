---
title: Désastres sonores et interactifs
description: Synthèse vocale, redirection et images
sidebar:
  order: 3
---

## tts (Text-to-Speech)

Synthèse vocale du contenu de la page.

**Technologie** : Web Speech API

**Options configurables** :

- `rate` : Vitesse de lecture (0.1 à 10, ou plage [min, max])
- `pitch` : Hauteur de la voix (0 à 2, ou plage [min, max])
- `volume` : Volume (0 à 1, ou plage [min, max])
- `lang` : Code langue (exemple : `fr-FR`, `en-US`)
- `voices` : Liste de noms de voix préférées
- `texts` : Textes à lire (si non fourni, lit le contenu de la page)

**Exemple** :

```yaml
recettes:
  tts_robot:
    enabled: true
    desastre: tts
    options:
      rate: [0.8, 1.2] # Vitesse aléatoire entre 0.8 et 1.2
      pitch: [0.5, 0.7] # Voix grave
      volume: 0.8
      lang: "fr-FR"
      voices: ["Google français", "Microsoft Hortense"]
```

## Désastres interactifs

### redirect

Redirige vers une URL externe.

**Options** :

- `url` : URL de destination

**Exemple** :

```yaml
recettes:
  redirect_kraftwerk:
    enabled: true
    desastre: redirect
    options:
      url: "https://www.kraftwerk.com"
```

### mamie

Affiche des images aléatoires en superposition.

**Options** :

- `imageFolder` : Dossier contenant les images
- `imageBaseName` : Préfixe des noms de fichiers
- `imageExtension` : Extension des fichiers
- `imageCount` : Nombre d'images disponibles

## bande-usee

Voir [La bande usée](/musiqueapproximative/explications/desastres/la-bande-usee/).
