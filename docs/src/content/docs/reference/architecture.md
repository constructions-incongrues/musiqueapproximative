---
title: Architecture du projet
description: Les briques techniques et l'arborescence
sidebar:
  order: 1
---

## Briques techniques

| Couche                 | Choix                                                                |
| ---------------------- | -------------------------------------------------------------------- |
| Langage                | PHP 8.3                                                              |
| Cadre                  | Symfony 1.5                                                          |
| Accès aux données      | Doctrine 1.4                                                         |
| Base de données        | MariaDB 10.11                                                        |
| Interface              | gabarits Symfony, CSS et JavaScript du navigateur, sans bibliothèque |
| Lecteur et navigation  | `src/web/frontend/assets/javascripts/lecteur.js`                     |
| Poste de développement | Docker Compose et Nginx                                              |
| Intégration continue   | GitHub Actions                                                       |

## Applications

L'application compte deux entrées :

- **frontend** : le site public ;
- **admin** : l'administration, protégée par une authentification.

Presque tout le site public passe par un seul module, `post`.

## Données

`src/config/doctrine/schema.yml` fait foi. Le projet y déclare deux entités :

- **Post** : un morceau, son texte, sa date de publication et son contributeur ;
- **UserProfile** : le profil d'un contributeur.

Les comptes viennent du plugin d'authentification.

## Répertoires

```text
musiqueapproximative/
├── .github/              # Workflows et réglages du dépôt
├── docs/                 # Ce site, et les décisions (docs/adr/)
├── etc/                  # Profils de déploiement
├── openspec/             # Spécifications et changements
├── src/
│   ├── apps/             # Applications frontend et admin
│   ├── config/           # Configuration et schéma
│   ├── data/             # Données et migrations
│   ├── lib/              # Modèles, tâches, filtres
│   ├── plugins/          # Plugins Symfony
│   ├── test/             # Tests Lime
│   └── web/              # Fichiers publics
├── docker-compose.yml
├── Makefile
└── mise.toml             # Tâches du projet
```

## Pour aller plus loin

- [Documentation d'architecture](https://github.com/constructions-incongrues/musiqueapproximative/tree/main/docs/architecture), selon le plan arc42
- [Comment fonctionnent les désastres](/musiqueapproximative/explications/desastres/fonctionnement/)
- [Mettre en ligne](/musiqueapproximative/guides/exploiter/mettre-en-ligne/)
- [Les caches](/musiqueapproximative/explications/exploitation/caches/)
