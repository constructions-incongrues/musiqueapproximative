---
title: Démarrer le site sur son poste
description: Lancer Musique Approximative en local avec Docker
sidebar:
  order: 1
---

## Prérequis

- Docker Desktop installé et en cours d'exécution

## Installation

### Cloner le dépôt

```bash
git clone git@github.com:constructions-incongrues/musiqueapproximative.git
cd musiqueapproximative
```

### Démarrage automatique

```bash
./start-dev.sh
```

Le script `start-dev.sh` va :

1. Démarrer les conteneurs Docker
1. Initialiser la base de données
1. Configurer l'environnement de développement

### Arrêt de l'application

```bash
./stop-dev.sh
```

## Accès à l'application

Une fois l'application démarrée, vous pouvez y accéder via :

- **Direct** : <http://localhost:8001>
- **Via Nginx** : <http://localhost:8080>

### Interfaces disponibles

- Frontend (prod) : <http://localhost:8080>
- Frontend (dev) : <http://localhost:8080/frontend_dev.php>
- Admin (prod) : <http://localhost:8080/admin_prod.php>
- Admin (dev) : <http://localhost:8080/admin_dev.php>
  - Identifiants : `root` / `root`

## Prochaines étapes

- Consultez le [guide de contribution](/musiqueapproximative/guides/contribuer/proposer-une-modification/) pour apprendre à contribuer
- Explorez l'[architecture du projet](/musiqueapproximative/reference/architecture/)
- Découvrez les [commandes utiles](/musiqueapproximative/reference/commandes/)
