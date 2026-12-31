---
adr: ADR-0012
slug: delivery
title: Delivery
summary: >-
  Rule what the repository ships, how a version is produced and where it
  is deployed. Recommended: release-please, with release notes written for
  consumers.
status: accepted
revision: 3
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0012
traits:
  delivery:
    target: platform
    environments: [{ name: production, trigger: tag }]
    release_tool: release-please
    release_notes: changelog
    registry: none
  deployment:
    manifests: none
---

# Delivery

## Status

Accepted

## Context

While these keys are empty, an agent finishing a change does not know what
merging does. It may put the change in front of users, or only onto the
default branch. Nor does the agent know what produces a version. Of all the conventions ontrack-engineering proposes, this is
the one where a wrong guess reaches people outside the repository.

**Releasing and deploying are two acts.** Releasing makes a named version
with its changelog (`delivery.release_tool`) and the notes that come with it
(`delivery.release_notes`). Deploying puts something in
service (each environment's trigger). A repository can do one without the
other: a library releases and never deploys; a service can deploy every
merge without naming versions. Provisioning what a service runs on is a
third act, ruled in [ADR-0027](ADR-0027-infrastructure.md).

**Semantic versioning is not ruled here**: `feat` gives a minor
version, `fix` and `perf` a patch, a breaking change a major. The commit
format is [ADR-0006](ADR-0006-commits.md). Calendar versioning would be a
departure, declared in your own ADR.

## Decision

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `delivery.target` | `platform` | Plesk tire le code, installe les bibliothèques et sert le site |
| `delivery.environments` | production, au tag | nouveau : jusqu'ici, chaque fusion sur `main` mettait en ligne |
| `delivery.release_tool` | `release-please` | en place |
| `delivery.release_notes` | `changelog` | observé : le journal généré, seul |
| `delivery.registry` | `none` | aucune image n'est publiée |
| `deployment.manifests` | `none` | les réglages de Plesk vivent dans son panneau |

**Écart avec la recommandation :** pas de préproduction, et pas de texte d'accompagnement
par version. Aucun des deux n'existe aujourd'hui.

**Règles.**

1. Plesk suit la branche `production`. Seul `.github/workflows/mise-en-ligne.yml` la
   déplace, vers le tag d'une version : personne n'y pousse.
2. Fusionner la pull request de version met en ligne : c'est une décision du mainteneur.
3. Revenir en arrière, c'est relancer ce workflow depuis un tag antérieur. La base de données
   ne recule pas.
4. Une montée Composer porte le type `fix`, pour donner lieu à une version.
5. Une documentation rendue fausse par un changement se corrige dans la même pull request.

## Consequences

### Positive

- Le site tourne sur une version nommée, avec une version précédente où revenir.
- Les fusions courantes, correctifs automatiques compris, n'atteignent plus les visiteurs
  sans un geste du mainteneur.

### Negative

- Un correctif attend la fusion de la pull request de version, celui d'une faille aussi.
- Le réglage de la branche dans Plesk se fait à la main, et rien dans le dépôt ne le vérifie.

### Neutral

- `main` peut être en avance sur le site : la version en ligne se lit sur `production`.

## Alternatives Considered

### Deploy on tag

What runs has a name. One more step, and a rollback has a target.

### Deploy on merge

The merge is enough, and the delay is minimal. What runs becomes a SHA
nobody remembers, and a rollback has no obvious target.

### Deploy by hand

Someone decides and runs it. Honest for a repository that ships rarely; the
cost is that the act is written nowhere.

### `releaser-pleaser`

It covers GitHub and GitLab
alike, and it is proven on GitHub Actions. ontrack-engineering assumes GitHub only, where
`release-please` is the more widely used choice. A repository already on
`releaser-pleaser` has no reason to migrate.

## References

- Suggested skills: `deploy-checklist` from `engineering@knowledge-work-plugins`; `verification-before-completion` from `superpowers@superpowers-marketplace`, for the last tasks of a change; `deliver-release-notes` from `pm-skills@product-on-purpose`, for the highlights.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [release-please](https://github.com/googleapis/release-please) and [Semantic Versioning](https://semver.org/).

**The keys.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `delivery.target` | what leaves the repository | `container`, `platform`, `package`, `none` |
| `delivery.environments` | the environments a version goes through, in order, each with its trigger | a list of `{ name, trigger }`, `trigger` being `tag`, `merge` or `manual`; `[]` for a repository that deploys nothing |
| `delivery.release_tool` | what makes a version and its changelog | `release-please`, `releaser-pleaser`, another tool, `manual` or `none` |
| `delivery.release_notes` | what comes with a version | `changelog`, `highlights` or `none` |
| `delivery.registry` | where images are pushed | an address, or `none` |
| `deployment.manifests` | where the deployment manifests live | a relative path, a URL with a scheme, or `none` |

**`delivery.registry` sits under `delivery`** because pushing an image builds
an artifact; it puts nothing in service. A registry is not an environment.

**What the check does not see.** It refuses an empty key and an unknown
`delivery.target`. It does not check a `trigger` value inside
`delivery.environments`, and it cannot tell a path from a URL in
`deployment.manifests`: review does.

**`rejected` means nothing leaves the repository**: no service, no package,
no image, as in a documentation, schema or configuration repository. It is
not the same as deploying by hand, which is `manual`.

**All six keys are required**: an empty key is not a value. This file
decides when, where and what is delivered; the rules a pipeline follows are
ADR-0011's. The value is written in this file and nowhere else; whoever
needs it links here. See ADR-0001 for the check command.

**Revisions.** What changed in the convention at each revision, and what
a repository that already ruled must rule on again.

- Revision 2: with `release-please` and a version below 1.0.0, `release-please-config.json` sets `"bump-minor-pre-major": true`. No key changed: if your repository is below 1.0.0, set the option.
- Revision 3: a new key, `delivery.release_notes` (`changelog`, `highlights` or `none`, recommended `highlights`), and a change's last tasks now include updating the documentation it makes false. Rule on `delivery.release_notes`; nothing else to rule on again.
