---
title: Ce que ce verdict ne prouve pas
description: Limites de la mesure, et deux fausses pistes
sidebar:
  order: 7
---

Un « la suite passe » nu se lit comme « la migration est sûre ». Il ne l'établit pas.

- **La suite ne couvre pas tout le code exécuté.** Un chemin sans test peut porter le même
  défaut sans que rien ne le signale. Les deux défauts ci-dessus n'ont été trouvés que
  parce qu'un test passait par là.
- **Les ruptures silencieuses de PHP 8 ne lèvent rien.** La comparaison entre chaîne et
  nombre a changé de sémantique en 8.0 : `0 == "foo"` valait `true`, il vaut `false`. Cela
  se manifeste par un résultat faux, jamais par une erreur. Aucune suite verte ne les
  exclut.
- **La mesure porte sur 7.4, 8.1, 8.2 et 8.3.** Elle ne dit rien de 8.4, que cet hébergement
  ne propose pas — le mesurer serait mesurer ce qu'on ne peut pas servir.
- **Une suite verte ne prouve pas l'absence de dépréciation.** Ici les deux ont été vérifiées
  séparément : la suite passe, ET aucune ligne `Deprecated`, `Warning` ou `Fatal error`
  n'est émise sous 8.2 ni sous 8.3. Le décompte est ce qui donne son poids au verdict ; le
  vert seul ne l'aurait pas donné.

## Deux fausses pistes, à ne pas reparcourir

Chacune aurait produit un verdict faux, et chacune coûte une demi-journée à celui qui la
rencontre sans être prévenu.

**Le cache d'autoload partagé.** La première exécution sous PHP 8 a échoué au démarrage sur
un chemin absolu introuvable. Ce n'était pas une incompatibilité : deux conteneurs
montaient `src/` à des emplacements différents et partageaient `src/cache/`. La mesure
refaite avec un volume isolé sur `cache/` et `log/` donne exactement les mêmes échecs, les
mêmes scripts, les mêmes numéros de test.

**Le jeu d'extensions.** Un conteneur jetable n'a pas les extensions de l'image du projet.
Elles ont été comparées terme à terme avant de conclure : identiques à `pdo_mysql` près,
installé dans la passe. Sans cette comparaison, un `mbstring` manquant aurait produit la
même ampleur de casse et fait accuser PHP 8 à tort.
