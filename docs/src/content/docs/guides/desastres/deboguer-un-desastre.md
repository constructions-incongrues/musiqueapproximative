---
title: Déboguer un désastre
description: Forcer un désastre et comprendre pourquoi il ne sort pas
sidebar:
  order: 4
---

## Forcer un désastre avec trigger

Ajoutez le paramètre `trigger` dans l'URL :

```text
https://musiqueapproximative.net/post/123?debug_bleu
```

## Logs console

Tous les désastres loguent leur activation :

```javascript
console.log('🎭 Désastre "mangelettres" activé');
console.log("Options:", options);
```

## Inspecter la configuration

La configuration est disponible dans `window.DesastreOptions` :

```javascript
console.log(window.DesastreOptions);
```

## Troubleshooting

### Le désastre ne se déclenche pas

1. **Vérifier la règle** : La condition est-elle remplie ?

   ```javascript
   console.log("Titre:", document.title);
   ```

1. **Vérifier la probabilité** : Essayer avec `probability: 1.0`

1. **Utiliser le trigger** : Forcer avec `?debug_nom_desastre`

1. **Vérifier les scripts** : Ouvrir la console pour voir les erreurs

### Erreur de chargement de script

- Vérifier le chemin dans `scripts`
- S'assurer que le fichier existe
- Vérifier les permissions

### Conflit entre désastres

- Certains désastres peuvent interférer (exemple : deux désastres modifiant le même texte)
- Utiliser des sélecteurs CSS spécifiques
- Tester les combinaisons

### Performance dégradée

- Réduire le nombre d'éléments animés
- Utiliser `will-change` CSS pour optimiser
- Débouncer les événements (scroll, mousemove)

## Ressources

- [Architecture du projet](/musiqueapproximative/reference/architecture/)
- [Environnement de développement](/musiqueapproximative/guides/developper/installer-l-environnement/)
- [Documentation GSAP](https://gsap.com/docs/v3/)
- [Documentation anime.js](https://animejs.com/documentation/)
- [Web Speech API](https://developer.mozilla.org/en-US/docs/Web/API/Web_Speech_API)
- [Lottie Documentation](https://airbnb.io/lottie/)
