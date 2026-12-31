---
title: Ce que compte le relevé
description: Des tirages, et non une audience
sidebar:
  order: 4
---

Dix-neuf recettes de désastre sont déclarées, dix-neuf règles les déclenchent. Cette page
décrit ce que le site enregistre de ces tirages, comment le lire — et surtout ce que le
chiffre obtenu ne dit pas.

**Des tirages.** C'est-à-dire des productions de page.

Ce n'est pas une audience, et la distinction n'est pas de vocabulaire. Le tirage a lieu au
moment où la page est produite ; le cache englobe la mise en page et vaut vingt-quatre
heures. Toutes les consultations servies pendant cette période reçoivent la même
représentation, donc le même désastre — c'est ce qui distingue un désastre d'un effet
aléatoire, et c'est voulu.

Un tirage peut donc correspondre à une consultation comme à dix mille. **Le rapport entre
les deux n'est pas connu.**

Compter les consultations demanderait que PHP s'exécute là où le cache l'évite
précisément. Les trois contournements possibles ont été examinés et écartés : désactiver le
cache détruirait la propriété mesurée, compter côté client mesurerait les navigateurs qui
exécutent le script tout en ajoutant une dépendance tierce, et compter au niveau du serveur
web mesurerait des requêtes sur une URL sans savoir quel désastre la représentation portait.
