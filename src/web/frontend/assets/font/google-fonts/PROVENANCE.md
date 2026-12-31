# Arvo v23 et Rambla v14 — polices versionnées

| Fichier                      | Octets | sha256                                                             |
| ---------------------------- | ------ | ------------------------------------------------------------------ |
| `arvo-v23-latin.woff2`       | 17268  | `b4eb4284188dcd4a4643d900bbe50b2d6b336afeb7c126eace219276b5d30521` |
| `rambla-v14-latin.woff2`     | 10944  | `7c852c25498a31ecba8d03614a7375aff0a653911fb8210e3e5ea1a586f374e8` |
| `rambla-v14-latin-ext.woff2` | 1280   | `6b75e079d4eff6f8ce4bb62a7ed41e35904de118d36453234fa88892070f52bc` |

Source : les fichiers que Google Fonts servait au site le 2026-12-31, sans modification.
Adresses : <https://fonts.googleapis.com/css?family=Arvo> et
<https://fonts.googleapis.com/css?family=Rambla>.

## Pourquoi elles sont ici

Le visiteur n'a pas à être annoncé à un tiers. Voir
`docs/src/content/docs/reference/dependances-tierces.md`.

## Ce qui autorise ce versement

Les deux polices sont sous SIL Open Font License 1.1. Elle permet de les redistribuer
avec un logiciel, licence jointe. Vérifié le 2026-12-31. Les textes viennent du dépôt
`google/fonts` : `arvo-v23.LICENSE.txt` et `rambla-v14.LICENSE.txt`.

La licence réserve les noms « Arvo » et « Rambla » : un fichier modifié devrait changer
de nom. Ne pas redécouper ni convertir ces fichiers.

## Comment les remplacer

1. Ouvrir les deux adresses ci-dessus dans un navigateur récent.
2. Télécharger les fichiers `.woff2` indiqués, avec la nouvelle version dans leur nom.
3. Reporter les noms et les `unicode-range` dans `stylesheets/polices.css`.
4. Mettre à jour ce fichier et `DesastreDependancesTiercesTest.php`.
5. Supprimer l'ancienne version.
