---
title: Créer un désastre
description: Écrire un effet, sa recette et sa règle
sidebar:
  order: 1
---

1. **Créer le dossier** dans `src/web/desastres/mon-desastre/`

   ```bash
   mkdir -p src/web/desastres/mon-desastre/javascript
   mkdir -p src/web/desastres/mon-desastre/css
   ```

1. **Créer le fichier JavaScript** `javascript/mon-desastre.js`

   ```javascript
   /**
    * Désastre Mon Désastre
    */
   Desastres.register("mon-desastre", function (scene) {
     const element = document.createElement("div");

     element.style.opacity = scene.options.intensity;

     // Tout ce qui passe par `scene` est défait quand le visiteur change de page.
     scene.append(document.body, element);
     scene.after(3000, () => element.classList.add("explose"));
   });
   ```

   On change de morceau sans recharger la page : `DOMContentLoaded` ne suffit pas, et un effet qui ne se défait pas suivrait le visiteur. Voir `src/web/desastres/shared/README.adoc`.

1. **Créer le fichier CSS** (optionnel) `css/mon-desastre.css`

1. **Créer la recette** dans `src/apps/frontend/config/desastres/recettes/mon-desastre.yml`

   ```yaml
   # yaml-language-server: $schema=../schemas/recettes.schema.json

   recettes:
     mon_desastre:
       enabled: true
       desastre: mon-desastre
       scripts:
         - "/desastres/mon-desastre/javascript/mon-desastre.js"
       options:
         # Vos options personnalisées
         intensity: 0.8
   ```

1. **Créer la règle** dans `src/apps/frontend/config/desastres/regles/mon-desastre.yml`

   ```yaml
   # yaml-language-server: $schema=../schemas/regles.schema.json

   regles:
     - query: "query.title ~ /.*test.*/i"
       recettes: [mon_desastre]
       probability: 1.0
       trigger: debug_mon_desastre
   ```

1. **Importer dans la configuration principale** `desastres.yml`

   ```yaml
   imports:
     - { resource: regles/mon-desastre.yml }
     - { resource: recettes/mon-desastre.yml }
   ```

1. **Documenter** : Créer `src/web/desastres/mon-desastre/README.adoc`

## Bibliothèques disponibles

Le système utilise plusieurs bibliothèques JavaScript :

- **GSAP** : Animations avancées
  - Core : `gsap.min.js`
  - SplitText : `SplitText.min.js`
- **anime.js** : Animations légères
- **Lottie** : Animations vectorielles
- **Web Speech API** : Synthèse vocale (natif)

**Chemin des bibliothèques partagées** :

```text
/desastres/shared/
├── gsap.min.js
├── SplitText.min.js
└── ...
```

## Bonnes pratiques

### Performance

- **Lazy loading** : Les scripts ne sont chargés que si le désastre est déclenché
- **Probabilités** : Utilisez `probability` pour éviter la lassitude
- **Cleanup** : Nettoyez les événements et éléments DOM créés

### Accessibilité

- **Respect du prefers-reduced-motion** :

  ```javascript
  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  ).matches;
  if (prefersReducedMotion) {
    // Désactiver ou réduire les animations
    return;
  }
  ```

- **Contrôles** : Permettre de désactiver les effets
- **Audio** : Respecter les préférences de volume

### Maintenance

- **Documentation** : Chaque désastre doit avoir un README.adoc
- **Versioning** : Documenter les changements dans les recettes
- **Tests** : Tester avec différents contenus et navigateurs
