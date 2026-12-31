# 7. Vue de déploiement

## Production

<!-- vue:production -->

```mermaid
graph TB
  DeviceNavigateurBrowser@{ shape: rectangle, label: "Page dans le navigateur" }
  ForgeGithub@{ shape: rectangle, label: "GitHub" }
  EdgeCloudflare@{ shape: rectangle, label: "Cloudflare" }
  subgraph Plesk["`Serveur Plesk`"]
    subgraph Plesk.Php["`Apache et PHP 8.3`"]
      Plesk.Php.Admin@{ shape: rectangle, label: "Administration" }
      Plesk.Php.Frontend@{ shape: rectangle, label: "Application publique" }
      Plesk.Php.Domain@{ shape: rectangle, label: "Modèle" }
    end
    subgraph Plesk.Mariadb["`MariaDB 10.11`"]
      Plesk.Mariadb.Db@{ shape: disk, label: "Base de données" }
    end
    subgraph Plesk.Disque["`Disque`"]
      Plesk.Disque.Tracks@{ shape: disk, label: "Fichiers audio" }
    end
  end
  Plesk.Php.Frontend -. "`lit les morceaux`" .-> Plesk.Php.Domain
  Plesk.Php.Domain -. "`vide le cache après une écriture`" .-> Plesk.Php.Frontend
  Plesk.Php.Admin -. "`écrit les morceaux`" .-> Plesk.Php.Domain
  Plesk.Php.Admin -. "`dépose le fichier`" .-> Plesk.Disque.Tracks
  Plesk.Php.Domain -. "`lit et écrit`" .-> Plesk.Mariadb.Db
  Plesk.Php.Domain -. "`mesure durée et taille`" .-> Plesk.Disque.Tracks
  DeviceNavigateurBrowser -. "`demande pages et fichiers`" .-> EdgeCloudflare
  EdgeCloudflare -. "`transmet les pages`" .-> Plesk.Php.Frontend
  EdgeCloudflare -. "`lit un morceau`" .-> Plesk.Disque.Tracks
  ForgeGithub -. "`purge le cache`" .-> EdgeCloudflare
  ForgeGithub -. "`met une version en ligne`" .-> Plesk
```

<!-- /vue -->

Le serveur Plesk est partagé avec d'autres sites. La base de données tourne sur la même
machine que PHP.

## Une mise en ligne

```mermaid
flowchart LR
  A[Fusion sur main] --> B[PR de version]
  B -->|fusionnée par le mainteneur| C[Tag]
  C --> D[Branche production]
  D --> E[Plesk tire le code]
  E --> F[composer install, cache vidé]
  D --> G[Purge de Cloudflare]
  D --> H[Contrôle du site]
```

Fusionner sur la branche principale ne change rien en ligne :
[ADR-0012, livraison](../../adr/ontrack-engineering/ADR-0012-delivery.md). La marche à suivre et le
retour arrière sont dans [la page de déploiement](../../src/content/docs/guides/exploiter/mettre-en-ligne.md).

Deux choses ne suivent pas le code :

- **La base de données.** Une migration se passe à la main, avant la mise en ligne.
- **Les fichiers audio.** Ils n'existent que sur le serveur.

## Autres environnements

| Environnement | Différences avec la production                         |
| ------------- | ------------------------------------------------------ |
| Développement | Docker, PHP 8.3 avec son serveur intégré, Nginx devant |
| Tests         | GitHub Actions, PHP 8.3                                |

Il n'y a pas de préproduction. L'image Docker sert au développement seulement.
