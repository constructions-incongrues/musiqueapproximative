## MODIFIED Requirements

### Requirement: La suite de tests passe sous chaque version de PHP déclarée supportée

Une version SHALL être tenue pour supportée quand la suite y passe, et non quand une
dépendance la déclare dans son `composer.json`. La déclaration est une intention ; le
passage est une preuve. Les deux ont divergé ici : toute la chaîne déclarait PHP 8 alors
que 64 tests sur 408 y échouaient.

L'intégration continue SHALL exécuter la suite sous la version de production. Quand une
montée est envisagée, elle SHALL l'exécuter aussi sous la version visée. L'échec de l'une
SHALL faire échouer la vérification, sans hiérarchie de gravité entre les deux — une passe
consultative ne serait pas lue.

La montée faite, l'ancienne version SHALL quitter la suite et la contrainte déclarée par le
projet, dans le même changement. Une version déclarée que rien n'exerce est une intention.

L'échec SHALL nommer le fichier et la ligne, faute de quoi il désigne « PHP 8 » et non
le défaut.

#### Scenario: la version de production

- **GIVEN** le code de `main`
- **WHEN** la suite complète est exécutée sous PHP 8.3
- **THEN** elle passe entièrement

#### Scenario: une montée envisagée

- **GIVEN** une version que l'hébergement propose et vers laquelle on veut monter
- **WHEN** elle est ajoutée à la suite
- **THEN** son échec bloque la fusion, comme celui de la version de production

#### Scenario: une montée terminée

- **GIVEN** une production qui sert la nouvelle version
- **WHEN** l'ancienne est retirée de la suite
- **THEN** `src/composer.json` ne la déclare plus
- **AND** l'installation des dépendances la refuse

#### Scenario: une régression que seul PHP 8 révèle

- **GIVEN** un accès à une propriété d'une valeur nulle, introduit dans le code
- **WHEN** l'intégration continue s'exécute
- **THEN** la suite échoue
- **AND** l'échec nomme le fichier et la ligne
