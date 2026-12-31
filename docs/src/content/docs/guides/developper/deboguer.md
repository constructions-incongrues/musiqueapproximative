---
title: Déboguer
description: Outils et dépannage de l'environnement local
sidebar:
  order: 5
---

## Outils de développement

### VS Code

Extensions recommandées :

- PHP Intelephense
- Docker
- EditorConfig
- GitLens

Configuration dans `.vscode/settings.json` :

```json
{
  "php.validate.executablePath": "/usr/bin/php",
  "editor.formatOnSave": true
}
```

### PHPStorm

Configuration :

1. **Interpreter** : Configurer Docker comme PHP interpreter
1. **Database** : Connecter à MySQL via Docker
1. **Symfony Plugin** : Installer le plugin Symfony

## Debugging

### Xdebug

Xdebug est configuré dans le conteneur PHP. Pour l'activer :

```bash
# Dans le conteneur
docker-compose exec php bash
export XDEBUG_MODE=debug
```

Configuration IDE :

- **Port** : 9003
- **IDE Key** : PHPSTORM

### Logs

Les logs sont disponibles dans :

- **Symfony** : `src/log/`
- **Nginx** : `docker-compose logs nginx`
- **PHP** : `docker-compose logs php`

## Troubleshooting

### Le site ne s'affiche pas

1. Vérifier que Docker est démarré
1. Vérifier que les conteneurs sont actifs : `docker-compose ps`
1. Vérifier les logs : `docker-compose logs`
1. Vérifier le fichier hosts

### Erreur de permission

```bash
# Corriger les permissions
chmod -R 777 src/cache src/log
```

### Base de données non accessible

```bash
# Vérifier le conteneur MySQL
docker-compose ps db

# Voir les logs
docker-compose logs db

# Redémarrer le conteneur
docker-compose restart db
```

### Cache non vidé

```bash
# Vider le cache Symfony
docker-compose exec php php symfony cache:clear

# Ou manuellement
rm -rf src/cache/*
chmod -R 777 src/cache
```
