---
title: Dépendances tierces
description: Bibliothèques et hôtes extérieurs, avec les exceptions
sidebar:
  order: 10
---

## Bibliothèques, servies par le site

| Bibliothèque             | Version | Emplacement                                |
| ------------------------ | ------- | ------------------------------------------ |
| GSAP                     | 3.13.0  | `web/frontend/assets/javascripts/gsap/`    |
| SplitText (greffon GSAP) | 3.13.0  | `web/frontend/assets/javascripts/gsap/`    |
| anime.js                 | 3.2.2   | `web/frontend/assets/javascripts/animejs/` |
| Redoc                    | 2.5.3   | `web/frontend/assets/javascripts/redoc/`   |

Chaque fichier porte sa version dans son nom et s'accompagne de sa licence. La version
dans le nom rend une mise à jour explicite là où un chemin nu la masquerait.

**Auto-héberger, c'est redistribuer.** La licence de chaque fichier a été vérifiée comme
l'autorisant avant que le fichier soit versé — `anime.js` sous MIT, GSAP et SplitText
utilisables sans frais depuis la 3.13, GreenSock documentant le téléchargement et le
chargement depuis son propre site comme méthode d'installation supportée.

## Polices, servies par le site

| Police | Version | Emplacement                              |
| ------ | ------- | ---------------------------------------- |
| Arvo   | 23      | `web/frontend/assets/font/google-fonts/` |
| Rambla | 14      | `web/frontend/assets/font/google-fonts/` |

Elles venaient de Google Fonts. Leur licence, SIL Open Font License 1.1, autorise la
redistribution.

## Domaines du collectif

Ce ne sont pas des tiers au sens de cette décision.

- `musiqueapproximative.net` et ses sous-domaines
- `musiques-incongrues.net` — dont le webhook `n8n` employé par le désastre `tts_jinglist`
- `partouze-cagoule.fr` — sert le jingle du désastre `mamie`

## Exceptions écrites

| Hôte          | Où                                      | Pourquoi elle n'est pas levée                                                                                                                                                                                                                                                                                                                                                        |
| ------------- | --------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `lottie.host` | `web/desastres/fish/javascript/fish.js` | Le désastre `fish` embarque un `<iframe>` servi par ce service d'animations. Le rapatrier demanderait de verser le fichier d'animation et un lecteur local — or **la licence de cette animation n'est pas établissable** : son adresse est un identifiant anonyme. Verser sans vérifier est exclu. L'exception est écrite ici en attendant que l'origine de l'animation soit connue. |

Une exception écrite vaut mieux qu'une contradiction muette. C'est le motif même de cette
page.
