# Spécification : ecoute-continue

## Purpose

Décrit comment la musique se poursuit pendant que le visiteur parcourt le site, et ce que
la navigation garde d'ordinaire malgré cela.

## Requirements

### Requirement: La musique ne s'arrête pas quand on change de page

Le système SHALL laisser le morceau en cours se poursuivre quand le visiteur passe d'une
page de morceau, d'une liste ou d'un résultat de recherche à une autre de ces pages.

#### Scénario : Ouvrir une liste pendant l'écoute

- **QUAND** un morceau joue et que le visiteur ouvre une liste ou lance une recherche
- **ALORS** le morceau continue sans interruption
- **ET** la page nomme le morceau en cours et permet de le mettre en pause

#### Scénario : Ouvrir un autre morceau pendant l'écoute

- **QUAND** un morceau joue et que le visiteur ouvre la page d'un autre morceau
- **ALORS** ce second morceau remplace le premier et joue aussitôt

#### Scénario : Ouvrir un autre morceau à l'arrêt

- **QUAND** rien ne joue et que le visiteur ouvre la page d'un morceau
- **ALORS** ce morceau est prêt à jouer, sans démarrer de lui-même

#### Scénario : Revenir au morceau en cours

- **QUAND** le visiteur revient à la page du morceau qui joue
- **ALORS** la lecture n'est ni interrompue ni reprise au début

### Requirement: Les morceaux s'enchaînent

Le système SHALL passer au morceau que désigne « précédent » quand un morceau se termine.

#### Scénario : Fin du morceau de la page

- **QUAND** le morceau de la page affichée se termine
- **ALORS** la page du morceau précédent s'affiche et ce morceau joue

#### Scénario : Fin d'un morceau pendant la lecture d'une liste

- **QUAND** le morceau en cours se termine alors que le visiteur parcourt une liste
- **ALORS** le morceau précédent joue
- **ET** la liste reste affichée

### Requirement: Chaque page garde son adresse

Une navigation sans interruption SHALL laisser au visiteur les mêmes repères qu'une
navigation ordinaire.

#### Scénario : Partager ou recharger

- **QUAND** le visiteur copie l'adresse affichée ou recharge la page
- **ALORS** il retrouve la même page

#### Scénario : Retour en arrière

- **QUAND** le visiteur revient en arrière vers une liste
- **ALORS** la liste s'affiche à la hauteur où il l'avait quittée

#### Scénario : Sans script

- **QUAND** le navigateur n'exécute pas les scripts, ou que la page demandée échoue
- **ALORS** les liens se comportent comme des liens ordinaires
