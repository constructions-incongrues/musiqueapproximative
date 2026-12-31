---
title: Installer l'environnement
description: Préparer un poste de développement
sidebar:
  order: 1
---

## Prérequis

### Logiciels requis

- **Docker Desktop** : Version 20.10 ou supérieure
- **Git** : Pour cloner le dépôt
- **Éditeur de code** : VS Code, PHPStorm, ou autre

### Configuration système

#### Fichier hosts

Ajouter au fichier `/etc/hosts` (macOS/Linux) ou `C:\Windows\System32\drivers\etc\hosts` (Windows) :

```text
127.0.0.1   www.musiqueapproximative.test adminer.musiqueapproximative.test
```

#### Docker

Vérifier que Docker est bien installé et démarré :

```bash
docker --version
docker-compose --version
```

## Installation

### 1. Cloner le dépôt

```bash
git clone git@github.com:constructions-incongrues/musiqueapproximative.git
cd musiqueapproximative
```

### 2. Démarrer

```bash
./start-dev.sh
```

Au premier lancement, le script écrit le profil local, `etc/musiqueapproximative.localhost/.env`.
Il démarre ensuite les conteneurs, qui installent les dépendances et chargent la base.

### 3. Préparer la base de test

La suite de tests a sa propre base : voir [Préparer la base de test](/musiqueapproximative/guides/developper/preparer-la-base-de-test/).

## Workflow de développement

1. **Créer une branche** : `git checkout -b feat/ma-fonctionnalite`
1. **Développer** : Modifier le code dans `src/`
1. **Tester** : Vérifier dans le navigateur
1. **Commiter** : Utiliser Conventional Commits
1. **Pousser** : `git push origin feat/ma-fonctionnalite`
1. **Pull Request** : Créer une PR sur GitHub
