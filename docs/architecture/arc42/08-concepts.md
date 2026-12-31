# 8. Concepts transversaux

## Visibilité d'un morceau

Un morceau est public s'il est en ligne, si sa date est atteinte à deux heures près et s'il
a une adresse. Cette règle est écrite une seule fois, dans la constante `WHERE_ONLINE` de
`PostTable`. Toute requête nouvelle doit l'employer.

## Désastres

Une règle compare l'artiste, le titre ou le contributeur, puis tire au sort. Elle désigne
des recettes, qui ajoutent des styles et des scripts à la page. Un paramètre d'adresse peut
forcer une recette, pour la montrer ou la mettre au point. Voir
[l'anatomie d'un désastre](../../src/content/docs/explications/desastres/fonctionnement.md).

## Caches

| Couche                         | Durée                      | Comment elle se vide                                |
| ------------------------------ | -------------------------- | --------------------------------------------------- |
| Pages Symfony                  | 24 heures                  | À chaque morceau enregistré, à chaque mise en ligne |
| Cloudflare                     | 31 jours pour les fichiers | Purge après chaque mise en ligne                    |
| Navigateur, fichiers statiques | 10 minutes                 | Expiration seulement                                |
| Service worker                 | Sans limite                | Changement du nom de son cache                      |

## Formats de sortie

Une action prépare les données, un gabarit par format les écrit. Les erreurs d'une requête
JSON, XSPF ou Max reviennent en JSON, avec le type de contenu du format demandé.

## Sécurité

- Le site public est ouvert. L'API Subsonic accepte n'importe quels identifiants, car les
  fichiers audio sont déjà publics.
- L'administration exige une connexion, gérée par sfDoctrineGuardPlugin.
- Les gabarits échappent les valeurs par défaut.
- Une faille se signale en privé : [SECURITY.md](../../../SECURITY.md).

## Encodage

La base et la connexion sont en `utf8mb4`. L'adresse `/encodage` dit si la connexion l'est
encore, et un contrôle l'interroge les jours ouvrés.

## Configuration

Un fichier par site, sous `etc/`, remplit les modèles dont le nom finit par `-dist`. Les
fichiers produits ne sont pas suivis par git et ne se modifient pas à la main.
