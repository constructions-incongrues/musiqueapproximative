---
title: La répétition de la migration utf8mb4
description: Mesures du 18 août 2026, sur des copies
sidebar:
  order: 3
---

Le script a été éprouvé sur quatre copies, dont **une copie des données réelles de
production**, jamais sur la production elle-même.

## Sur les données réelles

| contrôle                                        | résultat                                            |
| ----------------------------------------------- | --------------------------------------------------- |
| double encodage sur 8 216 morceaux              | **0** — la conversion fera exactement ce qu'il faut |
| tables converties                               | 12 ; les quinze tables `directus_*` non touchées    |
| `Güyôm`                                         | `47FC79F46D` → `47C3BC79C3B46D`, texte identique    |
| `variètè_Good`                                  | `E8` → `C3A8`, deux fois                            |
| nombre de morceaux                              | 8 216 avant, 8 216 après                            |
| morceaux détruits                               | 82 avant, 82 après — ni réparés, ni aggravés        |
| mojibake introduit                              | 0                                                   |
| emoji, cyrillique, idéogrammes après conversion | acceptés                                            |

## Sur des copies de structure

| épreuve                                  | résultat                                                                               |
| ---------------------------------------- | -------------------------------------------------------------------------------------- |
| conversion d'une copie `latin1` complète | 4 tables converties ; `Güyôm` conservé, `HEX` passé de `47FC79F46D` à `47C3BC79C3B46D` |
| insertion d'un emoji après conversion    | acceptée                                                                               |
| relance sur une base déjà convertie      | arrêt avec un message explicite                                                        |
| reprise après interruption à mi-parcours | 2 tables restantes converties, les 2 déjà faites intouchées                            |
| corpus portant un double encodage        | **arrêt** — le garde-fou mord                                                          |

## Répétée sur MariaDB, le moteur de la production

L'environnement de développement a été porté de MySQL 5.7 à **MariaDB 10.11**, la version
de la production. La répétition a donc eu lieu sur le moteur cible, et elle a révélé un
défaut du contrôle préalable que MySQL masquait.

| contrôle sur MariaDB 10.11      | résultat                        |
| ------------------------------- | ------------------------------- |
| contrôle préalable, corpus réel | passé                           |
| tables converties               | 12 ; `directus_*` non touchées  |
| `Güyôm`                         | `47FC79F46D` → `47C3BC79C3B46D` |
| `variètè_Good`                  | `E8` → `C3A8`, deux fois        |
| morceaux                        | 8 216 avant, 8 216 après        |
| morceaux détruits               | 82 avant, 82 après              |
| corpus empoisonné               | **arrêt — le garde-fou mord**   |
