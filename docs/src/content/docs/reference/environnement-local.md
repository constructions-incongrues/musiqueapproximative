---
title: Environnement local
description: Services, volumes et image Docker
sidebar:
  order: 3
---

L'image Docker du dépôt sert au développement. Elle ne sert pas à la mise en ligne, qui
passe par Plesk : voir [Déploiement](/musiqueapproximative/guides/exploiter/mettre-en-ligne/).

## Services

`docker-compose.yml` déclare trois services :

| Service | Description                          | Adresse locale                          |
| ------- | ------------------------------------ | --------------------------------------- |
| `php`   | Serveur intégré de PHP, avec Symfony | <http://localhost:8001>                 |
| `nginx` | Serveur web, devant PHP              | <http://localhost:8080>                 |
| `db`    | MariaDB 10.11                        | aucune, joignable depuis les conteneurs |

## Volumes

| Sur le poste | Dans le conteneur | Contenu         |
| ------------ | ----------------- | --------------- |
| `./src`      | `/usr/local/src`  | Code source     |
| `./var/db`   | `/var/lib/mysql`  | Base de données |

## En local

`docker-compose.yml` construit l'image à partir du `Dockerfile`, monte `src/` dans le
conteneur et installe les dépendances au démarrage. Voir
[Environnement de développement](/musiqueapproximative/guides/developper/installer-l-environnement/).

## En intégration continue

La CI ne construit pas l'image et ne la publie pas. Un `Dockerfile` cassé ne se voit donc
qu'en local, avec `make build`.

Les images restées sur
[GitHub Container Registry](https://github.com/constructions-incongrues/musiqueapproximative/pkgs/container/musiqueapproximative)
datent au plus tard du 2 janvier 2026. Elles ne sont plus mises à jour et ne démarrent pas
le site toutes seules.

## Socle

L'image part de `php:7.4.33`, sur Debian 11. Ses paquets viennent de
`archive.debian.org` et ne reçoivent plus de correctif de sécurité.
