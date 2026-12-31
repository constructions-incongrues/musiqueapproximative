# Architecture

L'architecture de Musique Approximative, selon le plan [arc42](https://arc42.org/overview) et
[ADR-0010, documentation d'architecture](../adr/ontrack-engineering/ADR-0010-architecture-documentation.md).

1. [Introduction et objectifs](arc42/01-introduction-et-objectifs.md)
2. [Contraintes](arc42/02-contraintes.md)
3. [Contexte et périmètre](arc42/03-contexte.md)
4. [Stratégie de solution](arc42/04-strategie.md)
5. [Vue des blocs](arc42/05-blocs.md)
6. [Vue d'exécution](arc42/06-execution.md)
7. [Vue de déploiement](arc42/07-deploiement.md)
8. [Concepts transversaux](arc42/08-concepts.md)
9. [Décisions d'architecture](arc42/09-decisions.md)
10. [Exigences de qualité](arc42/10-exigences-de-qualite.md)
11. [Risques et dette technique](arc42/11-risques-et-dette.md)
12. [Glossaire](arc42/12-glossaire.md)

## Modifier un schéma

Les schémas des sections 3, 5 et 7 viennent du [modèle LikeC4](model/). Pour en changer un :

1. modifier le modèle ;
2. lancer `mise run architecture`, qui valide le modèle et réécrit les schémas ;
3. commiter le modèle et les pages.

Pour parcourir le modèle dans un navigateur : `npx likec4 start docs/architecture/model`.

Les autres schémas sont en Mermaid et s'écrivent directement dans les pages.
