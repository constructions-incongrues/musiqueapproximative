---
title: Ce qui a été mesuré
description: Trois passes, de la syntaxe à l’exécution
sidebar:
  order: 4
---

Trois passes, dans cet ordre — et l'ordre compte, chacune voyant ce que la précédente
ne pouvait pas voir.

## 1. Syntaxe

`php -l` sous PHP 8.4 sur les 289 fichiers du projet hors `vendor` : **aucun refus dans le
code exécuté**. Les quatorze fichiers refusés — sept dans `src/plugins`, sept dans
`src/vendor` — sont tous des gabarits de générateur sous `skeleton/`, porteurs de
marqueurs `##CLASS##`, jamais évalués comme PHP.

## 2. Suppressions invisibles au linter

`php -l` ne voit que la syntaxe. Une fonction supprimée en PHP 8 reste un appel
syntaxiquement valide, et ne se manifeste qu'à l'exécution.

| Fonction                 | Constat                                                                                                                                                                                                                             |
| ------------------------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `create_function()`      | Deux occurrences, aucune joignable : une tâche d'empaquetage de plugin que le site ne lance pas, et PHP-Markdown ligne 1645 — derrière un `if (function_exists(...)) return;` sur `mb_strlen`, présent dans l'image. Branche morte. |
| `split()`                | Deux occurrences, toutes deux du **JavaScript** dans une chaîne PHP de la barre de débogage. Faux positifs du `grep`.                                                                                                               |
| `get_magic_quotes_gpc()` | Dans `getid3`, dont le code du projet ne fait aucune référence. Dépendance vendue et morte.                                                                                                                                         |

## 3. Exécution

La seule passe qui prouve quelque chose. Suite complète sous PHP 8.1, contre la même
base, avec `cache/` et `log/` isolés.

Elle a trouvé **64 échecs sur 408**, là où les deux premières passes ne trouvaient rien.
