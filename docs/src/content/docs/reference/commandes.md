---
title: Commandes utiles
description: Commandes fréquentes du développement
sidebar:
  order: 2
---

Ces commandes se lancent depuis la racine du dépôt.

## Docker

### Gestion des conteneurs

```bash
# Démarrer l'application
docker-compose up -d

# Arrêter l'application
docker-compose down

# Voir les logs
docker-compose logs -f

# Voir les logs d'un service spécifique
docker-compose logs -f php

# Redémarrer un service
docker-compose restart php

# Reconstruire les images
docker-compose build

# Reconstruire sans cache
docker-compose build --no-cache
```

### Accès aux conteneurs

```bash
# Accéder au conteneur PHP
docker-compose exec php bash

# Accéder au conteneur MySQL
docker-compose exec db mysql -u root -p

# Exécuter une commande dans le conteneur
docker-compose exec php php symfony cache:clear
```

## Symfony

### Cache

```bash
# Vider le cache
docker-compose exec php php symfony cache:clear

# Vider le cache en production
docker-compose exec php php symfony cache:clear --env=prod
```

### Base de données

```bash
# Vérifier le schéma
docker-compose exec php php symfony doctrine:check-schema

# Générer les modèles
docker-compose exec php php symfony doctrine:build-model

# Générer les formulaires
docker-compose exec php php symfony doctrine:build-forms

# Charger les fixtures
docker-compose exec php php symfony doctrine:data-load
```

### Tâches

```bash
# Lister les tâches disponibles
docker-compose exec php php symfony list

# Exécuter une tâche
docker-compose exec php php symfony <task-name>
```

## Workflow de développement

```bash
# Créer une branche
git checkout -b feat/ma-fonctionnalite

# Commiter avec Conventional Commits
git commit -m "feat: description de la fonctionnalité"

# Pousser la branche
git push origin feat/ma-fonctionnalite

# Mettre à jour depuis main
git checkout main
git pull --rebase
git checkout feat/ma-fonctionnalite
git rebase main
```

## Tests

### Vérification de la syntaxe

```bash
# Vérifier la syntaxe PHP
find src -name "*.php" -exec php -l {} \;

# Vérifier un fichier spécifique
php -l src/apps/frontend/modules/home/actions/actions.class.php
```

### Tests fonctionnels

```bash
# Exécuter les tests
docker-compose exec php php symfony test:functional

# Exécuter les tests unitaires
docker-compose exec php php symfony test:unit
```

## Maintenance

### Nettoyage

```bash
# Nettoyer les logs
rm -rf src/log/*.log

# Nettoyer le cache
rm -rf src/cache/*

# Nettoyer les conteneurs Docker arrêtés
docker system prune

# Nettoyer les images non utilisées
docker image prune -a
```

### Permissions

```bash
# Corriger les permissions du cache
chmod -R 777 src/cache

# Corriger les permissions des logs
chmod -R 777 src/log
```

## Debugging

### Logs

```bash
# Voir les logs Symfony
tail -f src/log/frontend_dev.log

# Voir les logs d'erreur
tail -f src/log/error.log

# Voir les logs Nginx
docker-compose logs nginx
```

### Variables d'environnement

```bash
# Afficher les variables d'environnement
docker-compose exec php env

# Afficher la configuration PHP
docker-compose exec php php -i
```
