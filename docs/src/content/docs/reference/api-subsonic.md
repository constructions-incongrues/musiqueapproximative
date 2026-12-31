---
title: API Subsonic
description: Brancher un client Subsonic sur l'archive de Musique Approximative
sidebar:
  order: 8
---

Musique Approximative expose son archive via l'API Subsonic 1.16.1, en lecture
seule. N'importe quel client Subsonic peut donc parcourir et écouter le
catalogue.

## Configuration d'un client

| Champ              | Valeur                                 |
| ------------------ | -------------------------------------- |
| Adresse du serveur | `https://www.musiqueapproximative.net` |
| Nom d'utilisateur  | n'importe lequel                       |
| Mot de passe       | n'importe lequel                       |

L'authentification est ouverte : les fichiers audio sont déjà servis
publiquement en statique depuis `/tracks/`, une authentification ne
protégerait rien. Les clients qui exigent un mot de passe non vide accepteront
n'importe quelle valeur, et les deux modes du protocole — mot de passe en clair
et jeton `t`/`s` — fonctionnent indifféremment.

## Structure de la bibliothèque

Musique Approximative est un flux quotidien, pas une discothèque. La
bibliothèque est donc organisée chronologiquement :

- **un album = un mois de publication**, nommé `Musique Approximative — 2024-06` ;
- l'artiste de chaque morceau reste le véritable artiste ;
- l'artiste d'un album est `Various Artists`, un mois contenant une trentaine
  d'artistes différents ;
- **une playlist = un contributeur**, avec l'ensemble de ses morceaux.

`getAlbumList2?type=newest` affiche donc le mois en cours en tête, ce qui est
l'usage attendu : on ouvre l'application, les derniers morceaux sont là.

## Exemples

```bash
curl 'https://www.musiqueapproximative.net/rest/ping.view?f=json&u=x&p=x&c=test&v=1.16.1'
curl 'https://www.musiqueapproximative.net/rest/getAlbumList2.view?f=json&type=newest&size=5'
curl 'https://www.musiqueapproximative.net/rest/search3.view?f=json&query=bowie'
```
