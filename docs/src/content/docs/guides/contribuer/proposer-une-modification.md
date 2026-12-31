---
title: Proposer une modification
description: De la branche à la pull request
sidebar:
  order: 2
---

Merci de votre intérêt pour contribuer à Musique Approximative ! 🎵

## Processus de développement

### 1. Cloner le dépôt

```bash
git clone git@github.com:constructions-incongrues/musiqueapproximative.git
cd musiqueapproximative
```

### 2. Configurer l'environnement

Suivez les instructions dans le [guide de démarrage](/musiqueapproximative/tutoriels/demarrer/) pour configurer Docker et démarrer l'application.

### 3. Créer une branche

```bash
git checkout -b feat/ma-nouvelle-fonctionnalite
```

### 4. Développer et tester

- Faites vos modifications
- Testez localement avec `./start-dev.sh`
- Vérifiez que le code fonctionne correctement

### 5. Commiter avec Conventional Commits

```bash
git add .
git commit -m "feat: description de ma fonctionnalité"
```

### 6. Pousser et créer une Pull Request

```bash
git push origin feat/ma-nouvelle-fonctionnalite
```

Créez ensuite une Pull Request sur GitHub.

## Tests

Avant de soumettre une PR :

1. Vérifiez la syntaxe PHP : `find src -name "*.php" -exec php -l {} \;`
1. Testez l'application localement
1. Vérifiez que Docker build fonctionne : `docker-compose build`

## Questions ?

N'hésitez pas à ouvrir une issue pour poser vos questions !

Merci de contribuer à Musique Approximative ! 🎶
