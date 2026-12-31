## ADDED Requirements

### Requirement: Un désastre s'arrête avec sa page

Un désastre SHALL cesser quand le visiteur quitte la page qui le porte, et SHALL ne laisser
aucune trace sur la suivante, que la musique continue ou non.

#### Scénario : Quitter une page abîmée

- **QUAND** le visiteur passe d'une page portant un désastre à une page qui n'en porte pas
- **ALORS** plus aucun effet visuel, sonore ou de curseur ne subsiste
- **ET** le morceau en cours reste audible

#### Scénario : Quitter avant une redirection

- **QUAND** un désastre a programmé un effet et que le visiteur part avant l'échéance
- **ALORS** l'effet n'a pas lieu
