---
title: Méthodes de l'API Subsonic
description: Ce qui répond, ce qui répond vide, ce qui manque
sidebar:
  order: 9
---

Navigation et lecture : `ping`, `getLicense`, `getMusicFolders`, `getArtists`,
`getArtist`, `getAlbum`, `getAlbumList`, `getAlbumList2`, `getSong`,
`getRandomSongs`, `search2`, `search3`, `getPlaylists`, `getPlaylist`,
`getCoverArt`, `stream`, `download`.

Répondent vide, pour ne pas déclencher d'erreur au démarrage des clients :
`getUser`, `getStarred`, `getStarred2`, `getGenres`, `getNowPlaying`,
`getVideos`, `scrobble`.

Renvoient l'erreur 50 (serveur en lecture seule) : `star`, `unstar`,
`createPlaylist`, `updatePlaylist`, `deletePlaylist`.

Non implémentées : `getIndexes` et `getMusicDirectory`, la navigation legacy
par répertoires. Tous les clients modernes passent par la navigation ID3. À
ajouter si un client réellement utilisé les réclame.

Conformément au protocole, **toutes les réponses sont en HTTP 200**, y compris
les erreurs : le statut est dans le corps. Les formats `f=xml` (défaut),
`f=json` et `f=jsonp` sont supportés.

## Limites connues

- **Pas de transcodage.** `maxBitRate` et `format` sont ignorés, le fichier
  d'origine est toujours servi. Il n'y a pas de ffmpeg sur l'hôte.
- **Pas de favoris ni de scrobbling.** Les écoutes ne sont pas enregistrées, et
  `getAlbumList2?type=frequent` ou `recent` retombent donc sur `newest`.
- **La recherche d'albums est toujours vide.** Un album chronologique nommé
  `2024-06` n'a rien de pertinent à faire correspondre à une requête textuelle.
  Les recherches d'artistes et de morceaux fonctionnent normalement.
- **Les durées n'apparaissent qu'après le rattrapage.** Tant que
  `musiqueapproximative:scan-tracks` n'a pas tourné sur l'hôte, les morceaux
  n'ont ni durée ni taille, donc pas de barre de progression ni de seek.
- **Les pochettes retombent sur le logo du site**, la génération d'avatars
  étant désactivée dans `Post::postSave()`.
- **`getArtists` n'est pas paginé** — le protocole ne le prévoit pas. Sur les
  5 100 artistes actuels la réponse pèse environ 360 Ko, téléchargés à chaque
  rafraîchissement de bibliothèque.
