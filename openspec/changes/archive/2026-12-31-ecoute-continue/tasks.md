## 1. Réalisation

- [x] 1.1 Remplacer jPlayer et jQuery par `lecteur.js`
- [x] 1.2 Donner aux désastres un début et une fin (`desastres.js`), et y porter les recettes
- [x] 1.3 Mettre à jour le service worker, la documentation et les gabarits
- [x] 1.4 Couvrir le gabarit par `lecteurGabaritTest`

## 2. Vérification manuelle

- [x] 2.1 Chromium, base de test locale : lecture, pause, avance, volume, vitesse, raccourcis,
  hasard, enchaînement, recherche, retour arrière
- [x] 2.2 Chromium : treize désastres joués puis quittés, sans reste sur la page suivante
- [ ] 2.3 Safari et iPhone : lancer un morceau, ouvrir « tous les morceaux », la musique continue
- [ ] 2.4 Téléphone verrouillé : le morceau suivant s'enchaîne
- [ ] 2.5 À l'oreille : ouvrir un morceau avec `?bande_usee=1`, passer au suivant, le son
  redevient droit et ne se coupe pas
