# 6. Vue d'exécution

## Ouvrir la page d'un morceau

```mermaid
sequenceDiagram
  participant N as Navigateur
  participant CF as Cloudflare
  participant C as Cache de pages
  participant P as Module post
  participant D as Désastres
  participant B as Base de données

  N->>CF: GET /post/titre
  CF->>C: transmet
  alt page en cache
    C-->>N: page, avec son désastre d'origine
  else page absente
    C->>P: produit la page
    P->>B: cherche le morceau visible
    P->>D: artiste, titre, contributeur
    D-->>P: effets tirés au sort
    P-->>C: page à garder 24 heures
    C-->>N: page
  end
  N->>CF: GET /tracks/fichier.mp3
```

Le tirage a lieu quand la page est produite. Tous les visiteurs reçoivent donc le même
désastre, jusqu'à ce que la page soit produite à nouveau.

## Passer au morceau suivant

```mermaid
sequenceDiagram
  participant V as Visiteur
  participant L as Lecteur
  participant S as Scènes
  participant W as Site

  V->>L: clique sur un lien
  L->>W: demande la page complète
  W-->>L: HTML
  L->>S: arrête les effets en cours
  L->>L: remplace l'en-tête, la page et les formats
  L->>S: démarre les effets de la nouvelle page
  Note over L: l'élément audio n'est jamais remplacé
```

En cas d'échec, le lien redevient ordinaire et le navigateur charge la page.

## Publier un morceau

```mermaid
sequenceDiagram
  participant U as Contributeur
  participant A as Administration
  participant M as Modèle
  participant F as Fichiers audio
  participant B as Base de données

  U->>A: fichier, titre, artiste, texte, date
  A->>F: dépose le fichier
  A->>M: enregistre
  M->>F: mesure durée et taille
  M->>B: écrit le morceau et son index
  M->>M: vide le cache de pages, en arrière-plan
```

Un morceau daté du futur reste invisible jusqu'à sa date, à deux heures près.
