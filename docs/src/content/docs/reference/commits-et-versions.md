---
title: Commits et versions
description: Types de commits, numéros de version et journal
sidebar:
  order: 4
---

## Conventional Commits

Ce projet utilise [Conventional Commits](https://www.conventionalcommits.org/) pour la gestion automatique des versions et la génération du changelog.

### Format des commits

```text
<type>(<scope>): <description>

[corps optionnel]

[footer(s) optionnel(s)]
```

### Types de commits

| Type       | Description                                   |
| ---------- | --------------------------------------------- |
| `feat`     | Nouvelle fonctionnalité                       |
| `fix`      | Correction de bug                             |
| `docs`     | Modification de la documentation              |
| `style`    | Changements de style (CSS, formatage du code) |
| `refactor` | Refactoring du code                           |
| `perf`     | Amélioration de performance                   |
| `test`     | Ajout ou modification de tests                |
| `chore`    | Maintenance et tâches diverses                |

### Exemples

```bash
# Nouvelle fonctionnalité
git commit -m "feat: ajout du support des playlists utilisateur"

# Correction de bug
git commit -m "fix: correction du lecteur audio sur mobile"

# Documentation
git commit -m "docs: mise à jour du README avec instructions Docker"

# Style
git commit -m "style: amélioration du design du lecteur audio"

# Breaking change
git commit -m "feat!: migration vers PHP 8.0

BREAKING CHANGE: PHP 7.4 n'est plus supporté"
```

## Versioning sémantique

Le projet suit [Semantic Versioning](https://semver.org/) :

- **MAJOR** (X.0.0) : Breaking changes
- **MINOR** (0.X.0) : Nouvelles fonctionnalités
- **PATCH** (0.0.X) : Corrections de bugs

**Exemples**

| Commit                       | Bump  | Exemple       |
| ---------------------------- | ----- | ------------- |
| `fix: correction du lecteur` | PATCH | 1.0.0 → 1.0.1 |
| `feat: ajout des playlists`  | MINOR | 1.0.0 → 1.1.0 |
| `feat!: migration PHP 8`     | MAJOR | 1.0.0 → 2.0.0 |

## Sections du CHANGELOG

Les sections sont personnalisées en français :

| Type       | Section dans le CHANGELOG |
| ---------- | ------------------------- |
| `feat`     | Fonctionnalités           |
| `fix`      | Corrections de bugs       |
| `docs`     | Documentation             |
| `style`    | Styles                    |
| `refactor` | Refactoring               |
| `perf`     | Performance               |
| `test`     | Tests                     |
| `chore`    | Maintenance               |
