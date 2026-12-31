# 3. Contexte et périmètre

<!-- vue:index -->

```mermaid
graph TB
  Visitor@{ shape: rounded, label: "Visiteur" }
  Contributor@{ shape: rounded, label: "Contributeur" }
  Machine@{ shape: rectangle, label: "Client machine" }
  Github@{ shape: rectangle, label: "GitHub" }
  Site@{ shape: rectangle, label: "Musique Approximative" }
  Cloudflare@{ shape: rectangle, label: "Cloudflare" }
  Gliche@{ shape: rectangle, label: "Gliche" }
  Jingles@{ shape: rectangle, label: "n8n" }
  Fonts@{ shape: rectangle, label: "Google Fonts" }
  Visitor -. "`écoute et navigue`" .-> Site
  Contributor -. "`publie un morceau`" .-> Site
  Machine -. "`lit un flux, une API ou un morceau`" .-> Cloudflare
  Site -. "`demande pages et fichiers`" .-> Cloudflare
  Site -. "`demande un logo déformé`" .-> Gliche
  Site -. "`demande un texte à lire`" .-> Jingles
  Site -. "`demande les polices`" .-> Fonts
  Cloudflare -. "`transmet les demandes`" .-> Site
  Github -. "`met une version en ligne`" .-> Site
  Github -. "`purge le cache`" .-> Cloudflare
```

<!-- /vue -->

Ce schéma vient du [modèle LikeC4](../model/) : il ne se modifie pas ici, voir
[la marche à suivre](../README.md).

## Qui échange avec le site

| Voisin                       | Échange                                                | Par où                          |
| ---------------------------- | ------------------------------------------------------ | ------------------------------- |
| Visiteur                     | Pages et morceaux                                      | HTTPS                           |
| Contributeur                 | Morceau, titre, artiste, texte                         | Administration, après connexion |
| Lecteur RSS                  | Cinquante derniers morceaux, ou ceux d'un contributeur | `/posts/feed`                   |
| Client Subsonic              | Tout le catalogue, en lecture seule                    | `/rest/`                        |
| Site qui embarque un morceau | Lecteur réduit                                         | `/oembed`                       |
| Autre programme              | Morceaux en JSON, XSPF ou Max                          | paramètre `format`              |

Le contrat de ces adresses est [le fichier OpenAPI](../../../src/web/openapi.yaml). L'API Subsonic a
[sa propre page](../../modules/ROOT/pages/api-subsonic.adoc).

## Services appelés

| Service      | Rôle                            | Qui l'appelle                   | S'il ne répond pas              |
| ------------ | ------------------------------- | ------------------------------- | ------------------------------- |
| Cloudflare   | Cache et porte d'entrée         | Tous les visiteurs              | Le site est injoignable         |
| Gliche       | Logo déformé, affiché au hasard | Le navigateur, les lecteurs RSS | Le logo manque                  |
| n8n          | Texte lu par un désastre sonore | Le navigateur                   | Le désastre se tait             |
| Google Fonts | Polices Arvo et Rambla          | Le navigateur                   | Une police de secours s'affiche |

Gliche et n8n appartiennent au collectif. Le site lui-même n'appelle aucun de ces services
pour produire une page. Les autres hôtes contactés sont tenus dans
[la page des dépendances tierces](../../modules/ROOT/pages/dependances-tierces.adoc).

## Hors du périmètre

- La configuration de Plesk et de Cloudflare, réglée dans leur panneau.
- Les sites saisonniers vers lesquels un désastre redirige.
