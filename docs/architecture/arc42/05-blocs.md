# 5. Vue des blocs

## Niveau 1 : les conteneurs

<!-- vue:conteneurs -->

```mermaid
graph TB
  Visitor@{ shape: rounded, label: "Visiteur" }
  Contributor@{ shape: rounded, label: "Contributeur" }
  Cloudflare@{ shape: rectangle, label: "Cloudflare" }
  subgraph Site["`Musique Approximative`"]
    Site.Browser@{ shape: rectangle, label: "Page dans le navigateur" }
    Site.Admin@{ shape: rectangle, label: "Administration" }
    Site.Frontend@{ shape: rectangle, label: "Application publique" }
    Site.Domain@{ shape: rectangle, label: "Modèle" }
    Site.Db@{ shape: disk, label: "Base de données" }
    Site.Tracks@{ shape: disk, label: "Fichiers audio" }
  end
  Gliche@{ shape: rectangle, label: "Gliche" }
  Jingles@{ shape: rectangle, label: "n8n" }
  Fonts@{ shape: rectangle, label: "Google Fonts" }
  Visitor -. "`écoute et navigue`" .-> Site.Browser
  Contributor -. "`publie un morceau`" .-> Site.Admin
  Cloudflare -. "`transmet les pages`" .-> Site.Frontend
  Cloudflare -. "`lit un morceau`" .-> Site.Tracks
  Site.Frontend -. "`lit les morceaux`" .-> Site.Domain
  Site.Domain -. "`vide le cache après une écriture`" .-> Site.Frontend
  Site.Admin -. "`écrit les morceaux`" .-> Site.Domain
  Site.Admin -. "`dépose le fichier`" .-> Site.Tracks
  Site.Domain -. "`lit et écrit`" .-> Site.Db
  Site.Domain -. "`mesure durée et taille`" .-> Site.Tracks
  Site.Browser -. "`demande pages et fichiers`" .-> Cloudflare
  Site.Browser -. "`demande un logo déformé`" .-> Gliche
  Site.Browser -. "`demande un texte à lire`" .-> Jingles
  Site.Browser -. "`demande les polices`" .-> Fonts
```

<!-- /vue -->

Les pages de l'administration passent aussi par Cloudflare. Le schéma l'omet pour rester
lisible.

| Bloc                    | Rôle                                                   | Où                               |
| ----------------------- | ------------------------------------------------------ | -------------------------------- |
| Page dans le navigateur | Lecture, navigation, effets                            | `src/web/`                       |
| Application publique    | Pages, formats, API                                    | `src/apps/frontend/`             |
| Administration          | Publication, droits des contributeurs                  | `src/apps/admin/`                |
| Modèle                  | Morceaux, profils, règle de visibilité                 | `src/lib/model/doctrine/`        |
| Base de données         | Tables `post`, `post_index`, `user_profile` et comptes | `src/config/doctrine/schema.yml` |
| Fichiers audio          | Morceaux envoyés par les contributeurs                 | `src/web/tracks/`, hors de git   |

## Niveau 2 : l'application publique

<!-- vue:frontend -->

```mermaid
graph TB
  subgraph SiteFrontend["`Application publique`"]
    SiteFrontend.Rest@{ shape: rectangle, label: "Module rest" }
    SiteFrontend.Cache@{ shape: rectangle, label: "Cache de pages" }
    SiteFrontend.Post@{ shape: rectangle, label: "Module post" }
    SiteFrontend.Disasters@{ shape: rectangle, label: "Moteur des désastres" }
  end
  SiteDomain@{ shape: rectangle, label: "Modèle" }
  SiteDomain -. "`vide le cache après une écriture`" .-> SiteFrontend.Cache
  SiteFrontend.Cache -. "`produit la page absente`" .-> SiteFrontend.Post
  SiteFrontend.Post -. "`demande un tirage`" .-> SiteFrontend.Disasters
  SiteFrontend.Post -. "`lit les morceaux`" .-> SiteDomain
  SiteFrontend.Rest -. "`lit les morceaux`" .-> SiteDomain
```

<!-- /vue -->

| Bloc                 | Rôle                                       | Où                                  |
| -------------------- | ------------------------------------------ | ----------------------------------- |
| Cache de pages       | Garde la réponse entière, en-têtes compris | `config/cache.yml` et `filters.yml` |
| Module post          | Presque toutes les adresses du site        | `modules/post/`                     |
| Module rest          | API Subsonic, jamais mise en cache         | `modules/rest/`                     |
| Moteur des désastres | Règles, recettes et tirage                 | `src/plugins/sfDesastrePlugin/`     |

Un contributeur ne voit que ses propres morceaux dans l'administration, sauf s'il a le droit
de modifier ceux des autres.

## Le navigateur

- **Le lecteur** garde un seul élément audio pour toutes les pages.
- **Les scènes des désastres** jouent un effet, puis le défont au départ du visiteur.
- **Le service worker** garde les fichiers statiques, et rend la dernière copie d'une page
  quand le réseau manque.

| Bloc                 | Fichier dans `src/web/`                  |
| -------------------- | ---------------------------------------- |
| Lecteur              | `frontend/assets/javascripts/lecteur.js` |
| Scènes des désastres | `desastres/shared/desastres.js`          |
| Service worker       | `sw.js`                                  |
