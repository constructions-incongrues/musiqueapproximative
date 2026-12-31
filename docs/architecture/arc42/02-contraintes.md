# 2. Contraintes

## Techniques

| Contrainte                               | Conséquence                                                                                                           |
| ---------------------------------------- | --------------------------------------------------------------------------------------------------------------------- |
| Symfony 1.5 et Doctrine 1.4              | Ces outils ne sont plus maintenus par leurs auteurs d'origine : les pratiques modernes de Symfony ne s'appliquent pas |
| PHP 7.4, 8.2 ou 8.3                      | Ce sont les seules versions que propose l'hébergement ; la production tourne en 8.3                                   |
| MariaDB 10.11                            | Le développement et les tests emploient la même version                                                               |
| Hébergement Plesk partagé                | Pas de conteneur en production, et des réglages qui vivent dans un panneau                                            |
| Plus de 7 000 fichiers audio hors de git | Le dépôt seul ne suffit pas à reconstruire le site                                                                    |

Le passage à PHP 8 est raconté dans
[la page de compatibilité](../../modules/ROOT/pages/developpement/compatibilite-php-8.adoc).

## Organisation

- Une personne maintient le site, avec des agents de code.
- Le mainteneur décide de chaque fusion : [ADR-0001, fusion sur demande](../../adr/local/ADR-0001-fusion-sur-demande.md).
- Toute dépendance nouvelle demande son accord : [ADR-0020, ajout d'une dépendance](../../adr/ontrack-engineering/ADR-0020-adding-dependencies.md).
- Le dépôt est public, sous licence AGPL-3.0 ou ultérieure.

## Conventions

- La documentation et les commits sont en français : [ADR-0002, langue](../../adr/ontrack-engineering/ADR-0002-localization.md).
- Aucun framework d'interface : [ADR-0013, interface](../../adr/ontrack-engineering/ADR-0013-frontend.md).
- Les désastres sont voulus. Une page altérée n'est pas une page cassée.
