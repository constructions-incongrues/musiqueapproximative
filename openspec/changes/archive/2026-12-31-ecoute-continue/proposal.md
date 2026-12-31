## Why

La musique s'arrêtait à chaque changement de page. Parcourir la liste ou chercher un
morceau coupait celui qu'on écoutait, et l'enchaînement rechargeait un document entier.

Le lecteur reposait sur jQuery 1.9.1 et jPlayer, qui prévoyait encore un repli sur Flash.

## What Changes

- La musique continue d'une page à l'autre (capacité nouvelle, `ecoute-continue`).
- Sur une liste, un bandeau nomme le morceau en cours et permet de l'arrêter.
- Un désastre s'arrête quand on quitte sa page. Le rechargement s'en chargeait.
- jQuery, jquery.hotkeys et jPlayer sont retirés du site public. Aucune dépendance ajoutée.

**Le contrat public n'est pas concerné.** Aucune route ni aucun format ne change.

### Contrainte du socle qui oriente la solution

Le serveur continue de rendre des pages complètes, tirage des désastres compris. Le
navigateur les demande et n'en remplace que l'en-tête, le contenu et les liens de formats.
La refonte de l'interface avec Astro a été étudiée et écartée le 2026-12-31 par Tristan.

## Capabilities

### New Capabilities

- `ecoute-continue` : la musique se poursuit pendant la navigation.

### Modified Capabilities

- `desastres` : un désastre s'arrête avec sa page.

## Hors périmètre

- Découper la page « tous les morceaux ».
- Changer l'apparence du site, hors le bandeau d'écoute.
- L'administration et ses propres scripts.
- Les fichiers d'habillage du lecteur déjà morts avant ce change.
