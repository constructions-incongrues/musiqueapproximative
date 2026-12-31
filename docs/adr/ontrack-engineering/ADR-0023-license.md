---
adr: ADR-0023
slug: license
title: License
summary: >-
  Declare a licence, in a LICENSE file and the package manifest.
  Recommended: MIT, the most common licence on npm.
status: accepted
revision: 1
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0023
traits:
  license:
    spdx: AGPL-3.0-or-later
---

# License

## Status

Accepted

## Context

**A repository with no licence may not be reused.** Without one, copyright
law applies by default. Whoever reads the code on GitHub may view and fork
it there. They have no right to copy, change or distribute it. This holds
whether or not the repository publishes a package, so the convention does not
wait for [ADR-0012](ADR-0012-delivery.md)'s `delivery.target`.

While this key is empty, an agent creating `package.json` or
`pyproject.toml` does not know **which licence to declare**. The tools do
not decide for it: measured on 2026-11-15, `npm init -y` (npm 12.2.2) and
`uv init` write no licence field at all. The agent writes MIT out of habit,
or nothing. On a published package, either one is a decision nobody made.

**The licence is an SPDX expression.** SPDX gives each licence a short
identifier (`MIT`, `Apache-2.0`), and expressions combine them
(`MIT OR Apache-2.0`). npm's `license` field takes one. So does
`[project] license` in `pyproject.toml` since PEP 639. npm also reserves
`UNLICENSED` for a package nobody may reuse.

**Not concerned:** the licences of the dependencies and whether they are
compatible with yours. That is licence compliance, which
[ADR-0019](ADR-0019-vulnerabilities.md) leaves out. Nor are SPDX headers
in source files.

## Decision

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `license.spdx` | `AGPL-3.0-or-later` | déjà déclarée dans `src/composer.json` ; le fichier `LICENSE` manquait à la racine et arrive avec cette décision |

**Écart avec la recommandation :** `MIT` est la valeur recommandée. Le code est déjà
annoncé sous AGPL, et plusieurs personnes y ont contribué : passer à MIT demanderait
leur accord.

**Trois règles.**

1. Le manifeste racine (`package.json`) déclare la même expression SPDX, comme
   `src/composer.json`.
2. Le texte complet de la licence est dans `LICENSE`, à la racine.
3. Le titulaire des droits est Constructions Incongrues, avec les contributeurs. Le
   texte de l'AGPL ne se modifie pas et n'a pas de ligne pour le projet : la mention
   est dans `README.adoc`.

## Consequences

### Positive

- Qui trouve le dépôt sait ce qu'il peut en faire.
- Qui met en ligne une version modifiée doit en proposer le code à ses visiteurs.

### Negative

- Certaines organisations refusent l'AGPL dans leurs projets.
- Le contrôle ne lit ni le texte de `LICENSE`, ni `src/composer.json`.

### Neutral

- Les composants tiers versés dans le dépôt gardent leur propre licence.
- Changer de licence plus tard n'engage que les nouvelles versions.

## Alternatives Considered

### `Apache-2.0`

As permissive as MIT, with an explicit patent grant and a clause that ends
it for whoever sues over a patent. It is longer to read, and it asks for a
`NOTICE` file to be kept when there is one. It is worth it when the code
touches an area where patents are filed.

### `MIT-0`

MIT without the obligation to keep the notice. It suits text meant to be
copied and rewritten, as ontrack-engineering's ADRs are. For a package, the
notice costs nothing, and MIT is the identifier people already know.

### A copyleft licence (`GPL-3.0-or-later`)

Whoever distributes a modified version must publish its source under the
same licence. It protects the code from closed reuse. Many companies refuse
it in their dependencies, so it costs a package most of its potential
users.

### `UNLICENSED`

Nobody may reuse the code. It is the right value for a private repository,
and the wrong one for a public repository that expects contributions or
reuse.

### A key in ADR-0012

A licence accompanies a package, but it also applies to a public repository
that publishes nothing. Putting it in ADR-0012 would tie it to
`delivery.target`. Every repository that ruled ADR-0012 would rule on it
again, for a convention that is not ADR-0012's.

## References

- Original to ontrack-engineering.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [ADR-0012](ADR-0012-delivery.md): what accompanies a version.
- [ADR-0019](ADR-0019-vulnerabilities.md): leaves dependency licence compliance out.
- GitHub: [licensing a repository](https://docs.github.com/repositories/managing-your-repositorys-settings-and-features/customizing-your-repository/licensing-a-repository). [choosealicense.com: no license](https://choosealicense.com/no-permission/). npm: [`license` in package.json](https://docs.npmjs.com/cli/v11/configuring-npm/package-json#license). Python: [PEP 639](https://peps.python.org/pep-0639/), [writing `pyproject.toml`: license](https://packaging.python.org/en/latest/guides/writing-pyproject-toml/#license). [SPDX license list](https://spdx.org/licenses/). Read on 2026-11-15.

**The key.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `license.spdx` | the licence others may use the repository under | an SPDX license expression, or `UNLICENSED` |

**An empty key is not a value.** The value is written in this file and
nowhere else; whoever needs it links here. See ADR-0001 for the check
command.
