---
title: Le contrôle du double encodage
description: Ce qui arrête la conversion utf8mb4, et pourquoi
sidebar:
  order: 2
---

`CONVERT TO CHARACTER SET` réinterprète les octets comme du `latin1` authentique. Si le
corpus portait de l'UTF-8 rangé dans des colonnes `latin1` — un double encodage — la
conversion produirait du **mojibake définitif**.

Le contrôle cherche les formes `latin1` des séquences UTF-8 les plus courantes en
français : `Ã©` pour `é`, `Ã¨` pour `è`, `Ã` suivi d’une espace pour `à`. S'il en trouve une, il s'arrête.

Ne pas forcer. Un corpus doublement encodé demande un traitement différent, et le
forcer détruit ce qui restait.

## Le défaut que MariaDB a révélé

La première version du contrôle cherchait `LIKE '%Ã©%'`. Une chaîne littérale traverse une
conversion de jeu de caractères avant d'atteindre une colonne `latin1`, et **le résultat
dépend du client**. Sur MariaDB avec son client `utf8mb3` par défaut, ce motif remontait
**3 538 corps sur 8 216** : le contrôle se serait arrêté à tous les coups.

Un garde-fou qui se déclenche toujours ne vaut pas mieux qu'un garde-fou qui ne se
déclenche jamais.

La comparaison porte désormais sur les **octets**, via `HEX()`, qui ne traverse aucune
conversion. Un `é` doublement encodé occupe deux octets `C3 A9` dans une colonne `latin1` ;
un `é` latin1 authentique en occupe un seul, `E9`. La distinction est nette et ne dépend
d'aucun réglage de connexion — 0 sur le corpus réel, 1 dès qu'on empoisonne une ligne.

## Un faux positif écarté

Une sonde a signalé un `C3 83` après conversion, dans le corps du morceau `3062`. Ce n'est
pas du mojibake : ce corps porte **83 octets de contrôle avant conversion**, reliquats d'un
import binaire que le gabarit XSPF documente déjà et nettoie à l'affichage. La conversion
les préserve fidèlement — elle n'en crée pas.
