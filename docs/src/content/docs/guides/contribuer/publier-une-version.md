---
title: Publier une version
description: Ce que Release Please fait, et ce qui reste à faire
sidebar:
  order: 3
---

## Qu'est-ce que Release Please ?

[Release Please](https://github.com/googleapis/release-please) est un outil qui automatise la gestion des versions et des changelogs en se basant sur les Conventional Commits.

## 2. Création automatique de PR

Quand des commits sont poussés sur `main`, Release Please :

1. Analyse les commits depuis la dernière release
1. Détermine le nouveau numéro de version (Semantic Versioning)
1. Génère le CHANGELOG
1. Crée ou met à jour une PR de release

## 3. Publication de la release

Quand la PR de release est mergée :

1. Un tag Git est créé
1. Une release GitHub est publiée
1. Le CHANGELOG est mis à jour dans le dépôt

## Utilisation

### Workflow standard

1. **Développer** : Créer une branche et développer
1. **Commiter** : Utiliser Conventional Commits

   ```bash
   git commit -m "feat: ajout du support des thèmes sombres"
   ```

1. **Merger** : Créer une PR et la merger dans `main`
1. **Attendre** : Release Please crée automatiquement une PR de release
1. **Publier** : Merger la PR de release pour publier

### Exemple de PR de release

Release Please crée une PR avec :

- **Titre** : `chore(main): release 1.2.0`
- **Description** : Changelog complet
- **Fichiers modifiés** :
  - `CHANGELOG.adoc` : mis à jour
  - `src/VERSION` : nouvelle version
  - `.release-please-manifest.json` : Nouvelle version

### Breaking changes

Pour indiquer un breaking change :

```bash
# Option 1 : Utiliser !
git commit -m "feat!: migration vers PHP 8.0"

# Option 2 : Utiliser BREAKING CHANGE dans le footer
git commit -m "feat: migration vers PHP 8.0

BREAKING CHANGE: PHP 7.4 n'est plus supporté"
```

Cela créera une release MAJOR (exemple : 1.0.0 → 2.0.0).

## Troubleshooting

### La PR de release n'est pas créée

- Vérifier que les commits utilisent Conventional Commits
- Vérifier que le workflow a les bonnes permissions
- Consulter les logs du workflow

### Version incorrecte

- Vérifier `.release-please-manifest.json`
- Vérifier les types de commits
- Vérifier s'il y a des breaking changes

### CHANGELOG non généré

- Vérifier `release-please-config.json`
- Vérifier que les sections sont bien configurées
- Relancer le workflow manuellement

## Ressources

- [Documentation officielle](https://github.com/googleapis/release-please)
- [Conventional Commits](https://www.conventionalcommits.org/)
- [Semantic Versioning](https://semver.org/)
