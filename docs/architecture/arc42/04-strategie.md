# 4. Stratégie de solution

Le site existe depuis plus de quinze ans. La stratégie est de garder son socle et de le rendre sûr à
modifier, plutôt que de le réécrire.

| Objectif        | Choix                                                                                | Pourquoi                                                 |
| --------------- | ------------------------------------------------------------------------------------ | -------------------------------------------------------- |
| Longévité       | Garder Symfony 1 et Doctrine 1, joués par les tests sous quatre versions de PHP      | Une réécriture coûterait plus que l'entretien            |
| Écoute continue | Le serveur rend des pages complètes, un script remplace leur contenu                 | La musique continue, et la page se lit sans JavaScript   |
| Ouverture       | Les mêmes actions servent HTML, JSON, XSPF et Max                                    | Un format de plus ne demande pas une application de plus |
| Discrétion      | Les bibliothèques JavaScript et les polices sont servies par le site                 | Aucun CDN ne voit passer les visiteurs                   |
| Réparable seul  | Une version mise en ligne par une fusion, un retour arrière en relançant un workflow | Aucune étape à retenir                                   |

## Les choix écartés

- **Astro.** Une refonte de l'interface a été étudiée le 2026-12-31, puis écartée :
  [ADR-0013, interface](../../adr/ontrack-engineering/ADR-0013-frontend.md).
- **Une application séparée pour l'API Subsonic.** Elle éviterait d'ouvrir une session à
  chaque appel. Le gain ne justifie pas encore le travail.
- **La conformité complète à JSON:API.** La cible est gardée
  [en archive](../../API_JSON_API_TARGET.md), pas comme un plan.
