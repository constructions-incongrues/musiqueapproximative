---
title: GitHub Actions
description: Les workflows du dépôt
sidebar:
  order: 6
---

## Vue d'ensemble

Le projet utilise GitHub Actions pour automatiser :

- La validation du code (CI)
- La gestion des releases
- La génération de la documentation

Les workflows appellent les tâches de `mise.toml`, les mêmes que sur un poste. mise vient de
`.github/actions/mise`, qui épingle sa version.

## Workflows disponibles

### CI (Continuous Integration)

**Fichier** : `.github/workflows/ci.yml`

**Déclencheurs** :

- Pull requests vers `main`
- File de fusion

**Jobs** :

- Validation de la syntaxe PHP et de `composer.json`, construction de la documentation

### Tests

**Fichier** : `.github/workflows/tests.yml`

Lance la suite sur chaque version de PHP de la matrice. Le job **Verdict des tests** résume
le résultat sous un seul nom, à exiger dans les règles de `main`.

### Conventions

**Fichier** : `.github/workflows/conventions.yml`

Lance `mise run ontrack`, qui confronte le dépôt aux décisions de `docs/adr/`. Une décision
qui attend encore son travail peut être listée dans le workflow, sous `ATTENDUS` : son
échec s'affiche alors sans bloquer.

### Site en ligne

**Fichier** : `.github/workflows/site-en-ligne.yml`

Vérifie que la production répond, après chaque mise en ligne et chaque matin. Voir
[Déploiement](/musiqueapproximative/guides/exploiter/mettre-en-ligne/).

### Mise en ligne

**Fichier** : `.github/workflows/mise-en-ligne.yml`

Après chaque version, déplace la branche `production`, que Plesk tire. Se lance aussi à la
main pour revenir à une version antérieure. Voir [Déploiement](/musiqueapproximative/guides/exploiter/mettre-en-ligne/).

### Release Please

**Fichier** : `.github/workflows/release-please.yml`

**Déclencheurs** :

- Push sur `main`

**Fonctionnement** :

1. Analyse les commits depuis la dernière release
1. Crée une PR de release avec le CHANGELOG mis à jour
1. Quand la PR est mergée, crée un tag et une release GitHub, puis lance la mise en ligne

Voir [Release Please](/musiqueapproximative/guides/contribuer/publier-une-version/) pour plus de détails.

### Documentation

**Fichier** : `.github/workflows/documentation.yml`

**Déclencheurs** :

- Push sur `main` modifiant `docs/`
- Déclenchement manuel

**Fonction** : Construit la documentation avec Starlight et la publie sur GitHub Pages.

## Configuration des secrets

Aucun secret n'est nécessaire ! Le projet utilise :

- `GITHUB_TOKEN` : Fourni automatiquement par GitHub Actions
- Permissions configurées dans chaque workflow

Voir les exécutions : [onglet Actions du dépôt](https://github.com/constructions-incongrues/musiqueapproximative/actions).
