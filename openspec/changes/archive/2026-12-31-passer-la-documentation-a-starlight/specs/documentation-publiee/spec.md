## MODIFIED Requirements

### Requirement: Toute page publiée est atteignable

Le site de documentation SHALL présenter une navigation qui mène à chacune de ses pages
publiées. Aucune page servie SHALL être atteignable seulement par son adresse directe.

La navigation SHALL se déduire de l'emplacement des pages. Aucune liste tenue à la main ne SHALL
la doubler : une seconde liste diverge de la première, et c'est ce qui s'est produit.

#### Scénario : Une page nouvellement publiée entre dans la navigation

- **QUAND** une page est ajoutée à la documentation, dans un dossier existant ou nouveau
- **ALORS** elle apparaît dans la navigation à la construction suivante
- **ET** aucun autre fichier n'est à modifier

#### Scénario : Navigation complète

- **QUAND** un lecteur ouvre le site de documentation
- **ALORS** chaque page publiée est atteignable depuis la navigation
- **ET** aucune n'exige d'en connaître l'adresse à l'avance

#### Scénario : La page d'accueil ne redouble pas la navigation

- **QUAND** un lecteur ouvre la page d'accueil
- **ALORS** elle présente le projet et les façons d'y participer
- **ET** elle ne tient pas une seconde liste exhaustive des pages, que la navigation porte
  déjà

## ADDED Requirements

### Requirement: Une page se lit en deux minutes

Une page publiée SHALL tenir en 400 mots au plus, blocs de code exclus. Un sujet plus long se
découpe en plusieurs pages reliées entre elles.

#### Scénario : Une page trop longue est signalée

- **QUAND** une pull request porte une page de plus de 400 mots
- **ALORS** la relecture automatique avertit, en donnant le temps de lecture

### Requirement: Une ancienne adresse mène à la page qui la remplace

Quand l'adresse d'une page publiée change, l'ancienne SHALL conduire à la page qui la remplace.

#### Scénario : Un lien vers l'ancien site

- **QUAND** un lecteur ouvre l'adresse qu'avait la page de déploiement avant décembre 2026
- **ALORS** il arrive sur la page « Mettre en ligne »
