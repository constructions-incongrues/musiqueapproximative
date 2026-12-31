---
title: Comment fonctionnent les désastres
description: Règles, recettes et effets
sidebar:
  order: 1
---

Les **désastres** sont un système d'effets visuels et sonores qui se déclenchent automatiquement sur le site selon des règles définies. Ils créent des expériences interactives surprenantes et ludiques pour les visiteurs.

Le système repose sur trois composants principaux :

- **Règles** : Conditions de déclenchement basées sur le contenu (titre, artiste, etc.)
- **Recettes** : Configuration des effets à appliquer
- **Désastres** : Implémentations JavaScript/CSS des effets visuels

## Structure des fichiers

```text
src/
├── apps/frontend/config/desastres/
│   ├── desastres.yml              # Configuration principale avec imports
│   ├── regles/                    # Règles de déclenchement
│   │   ├── colors.yml
│   │   ├── misc.yml
│   │   └── ...
│   ├── recettes/                  # Configuration des effets
│   │   ├── mangelettres.yml
│   │   ├── tts.yml
│   │   ├── splitouine.yml
│   │   └── ...
│   └── schemas/                   # Schémas de validation JSON
│       ├── regles.schema.json
│       ├── recettes.schema.json
│       └── desastres-main.schema.json
└── web/desastres/                 # Implémentations des désastres
    ├── mangelettres/
    ├── splitouine/
    ├── fish/
    ├── light/
    ├── tts/
    └── ...
```

## Du titre à l'effet

1. La page est produite, et les règles sont évaluées une à une.
1. Une règle dont la condition est remplie passe un tirage, selon sa probabilité.
1. Si le tirage réussit, ses recettes sont retenues.
1. Le navigateur charge les scripts de ces recettes.
1. L'effet s'applique, et se défait quand le visiteur change de page.

Sans condition remplie ni tirage réussi, la page reste telle quelle.
