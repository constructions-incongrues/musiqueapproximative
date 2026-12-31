# 11. Risques et dette technique

## Risques

| Risque                                                    | Effet                                         | Ce qui le limite                                                       |
| --------------------------------------------------------- | --------------------------------------------- | ---------------------------------------------------------------------- |
| Symfony 1 et Doctrine 1 n'évoluent plus                   | Une version future de PHP peut casser le site | Tests sous quatre versions de PHP                                      |
| Une seule personne maintient le site                      | Une panne attend sa disponibilité             | Cette documentation, les contrôles automatiques                        |
| Les fichiers audio ne sont que sur le serveur             | Le dépôt ne permet pas de les retrouver       | Rien dans ce dépôt                                                     |
| Une migration de base est oubliée avant une mise en ligne | Listes, flux et administration en erreur      | Un rappel dans la page de déploiement                                  |
| Plesk n'affiche pas la sortie de ses commandes            | Une installation ratée passe inaperçue        | Le contrôle « Site en ligne » voit une panne, pas une version ancienne |

## Dette

| Sujet            | État                                                                                            |
| ---------------- | ----------------------------------------------------------------------------------------------- |
| Discrétion       | Le désastre « fish » affiche une animation servie par lottie.host, dont la licence est inconnue |
| Session          | Une session s'ouvre à chaque requête, y compris pour l'API Subsonic                             |
| Tirage au hasard | La base trie toute la table pour choisir un morceau                                             |
| Liste complète   | La page de tous les morceaux n'est pas découpée                                                 |
| Pochettes        | Leur génération est coupée, le logo du site les remplace                                        |
| Développement    | Le conteneur est en PHP 7.4, la production en 8.3                                               |

D'autres points sont notés dans [TODOS.md](../../../TODOS.md). Une partie est déjà réglée :
vérifier dans le code avant de s'y fier. Le travail prévu est suivi dans
[les tickets GitHub](https://github.com/constructions-incongrues/musiqueapproximative/issues).
