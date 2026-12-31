# 10. Exigences de qualité

Chaque scénario précise un objectif de [la section 1](01-introduction-et-objectifs.md).

| Objectif        | Scénario                                                                  | Ce qui le vérifie                              |
| --------------- | ------------------------------------------------------------------------- | ---------------------------------------------- |
| Écoute continue | Un morceau joue, le visiteur ouvre une liste : la musique continue        | Essai à la main                                |
| Écoute continue | Le JavaScript échoue : les liens et la lecture d'une page marchent encore | Essai à la main                                |
| Longévité       | Une modification passe sous PHP 8.3                                       | Workflow des tests                             |
| Longévité       | Une dépendance a une faille critique : la pull request est bloquée        | Workflow des failles connues                   |
| Longévité       | Une mise en ligne casse le site : un contrôle passe au rouge              | Workflow « Site en ligne », aussi chaque matin |
| Ouverture       | Une réponse s'écarte du contrat OpenAPI : les tests échouent              | Test du contrat                                |
| Ouverture       | Le contrat n'est plus servi en ligne : un contrôle passe au rouge         | Workflow « Contrat en production »             |
| Discrétion      | Un désastre appelle un CDN, ou une page Google Fonts : les tests échouent | Test des dépendances tierces                   |

## Ce qui n'est pas mesuré

- **L'audience.** C'est un choix : le site n'a pas à rendre de comptes à un chiffre.
- **Les temps de réponse.** Aucun seuil n'est fixé.
- **La couverture des tests.** L'objectif est de 90 % :
  [ADR-0007, tests](../../adr/ontrack-engineering/ADR-0007-tests.md).
