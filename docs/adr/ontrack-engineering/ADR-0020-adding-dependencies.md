---
adr: ADR-0020
slug: adding-dependencies
title: Adding a dependency
summary: >-
  An agent adds a dependency only from a named source, at least three days
  old unless built by a repository you trust, declared in the pull request.
  Recommended: a person approves it, and install scripts are ignored.
status: accepted
revision: 2
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0020
instructions:
  - "Take a package's name from its documentation or repository, never from memory, and check that the registry page points back to that repository; in Python, install the distribution name, never the import name."
  - "Add a version at least three days old, unless its provenance attestation names a repository listed in `admission.first_party`, and declare each addition in the pull request that brings it: name, version, source, why it is needed, and why the standard library or a few lines do not cover it."
  - "When `admission.approver` is `person`, ask before running any install command, not after; when `admission.install_scripts` is `ignored`, never enable a package's install scripts without naming the exception for approval."
traits:
  admission:
    approver: person
    install_scripts: ignored
    first_party: none
---

# Adding a dependency

## Status

Accepted

## Context

While these keys are empty, an agent that needs a library **installs the
first name that fits**. That name may come from its memory rather than
from the package's documentation. It can be a package that did not exist
until someone guessed an agent would invent it, a typosquat, or an
abandoned project.

**The install runs before anyone reads the diff, and it runs code.** npm
runs a package's lifecycle scripts. A Python installer builds a source
distribution by running its build backend. That code runs with the
session's rights, environment included: the active leak that
[ADR-0015](ADR-0015-secrets.md) says no storage prevents.

**Review comes too late for that.** A pull request shows the manifest
after the install command ran. Review can still refuse the import; it
cannot undo the install.

**Two moments, two keys.** `approver` decides who lets a name in **before
it is installed**. `install_scripts` decides **what runs** when it is,
because asking first is a habit and habits fail.

**The cooldown also delays your own releases.** A repository that installs
a package it publishes itself waits three days for its own code. Lifting
the window by hand, for one command, leaves no trace and no rule. A
provenance attestation ([ADR-0021, build provenance](ADR-0021-build-provenance.md)) proves
which repository built a version. That is what the cooldown waits to
learn about a stranger's release. `first_party` names the repositories
whose builds need no wait.

**Python has a trap npm does not.** The name a module imports is often not
the name of the distribution that provides it: `import yaml` comes from
`PyYAML`, `import sklearn` from `scikit-learn`. An agent that installs
what it imports installs whatever took that name.

**Not concerned:** moving a dependency that is already there. That is
[ADR-0018](ADR-0018-dependencies.md)'s convention.

## Decision

**What ontrack-engineering fixes, whatever you rule:**

1. **The name comes from a source, not from memory**: the package's own
   documentation or repository, and the registry page points back to that
   repository. In Python, the name installed is the distribution name that
   documentation gives, never the import name.
2. **The version added is at least three days old**, the cooldown of
   ADR-0018 rule 2, for the same reason, and written in the configuration.
   **One exception:** a package whose provenance attestation names a
   repository listed in `admission.first_party`. It is named in the
   cooldown's exclusion list. Its dependencies still wait. CI verifies the attestation
   signatures (`npm audit signatures`), and the check reads which
   repository each one names.
3. **Every addition is declared** in the pull request that brings it. The
   pull request gives its name, its version and the source of rule 1. It
   says why it is needed, and why the standard library or a few lines of
   code do not cover it. The cheapest
   dependency to admit is the one not added.
4. **Provenance is reported, not required.** The declaration says whether
   the package carries a provenance attestation. Requiring one would
   exclude most of npm and PyPI today.
5. **The lockfile is committed, and CI installs from it** without
   resolving again, so what was admitted is what runs.

How each rule is written, for the languages
[ADR-0004](ADR-0004-languages.md) recommends:

| Rule | npm | pnpm | Python, uv | Python, pip |
| --- | --- | --- | --- | --- |
| 2. cooldown | `min-release-age=3` in `.npmrc` | `minimumReleaseAge: 4320` in `pnpm-workspace.yaml` (minutes) | `exclude-newer = "3 days"` under `[tool.uv]` | `--uploaded-prior-to P3D` (pip 26.1), only with an index that serves upload times |
| 2. first-party exception | `min-release-age-exclude[]=<name>` in `.npmrc` | `minimumReleaseAgeExclude` in `pnpm-workspace.yaml` | `exclude-newer-package = { <name> = false }` under `[tool.uv]` | none |
| 4. provenance | `npm audit signatures` | none found | the PyPI project page; no installer verifies PEP 740 attestations, `pypi-attestations verify pypi` does | as uv |
| 5. lockfile in CI | `package-lock.json`, `npm ci` | `pnpm-lock.yaml`, `pnpm install --frozen-lockfile` | `uv.lock`, `uv sync --locked` | hashed `requirements.txt`, `pip install --require-hashes -r requirements.txt` |

With npm, a `before` date set in the same place wins over
`min-release-age`. `pylock.toml` (PEP 751) is left out of the table: pip
marks its support experimental. Another ecosystem applies the same five
rules with its own switches.

What is yours to decide is who admits, and whether install code runs.

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `admission.approver` | `person` | nouveau : rien ne le disait |
| `admission.install_scripts` | `ignored` | en place avec cette décision, par `.npmrc` ; aucun paquet installé n'en a besoin |
| `admission.first_party` | `none` | les trois jours d'attente valent pour tous les paquets, `@trivoallan/*` compris |

La recommandation est adoptée telle quelle.

**Règles.**

1. Un agent demande **avant** de lancer la commande d'installation, avec ce texte, repris
   ensuite dans la pull request :

   ```text
   Ajouter <nom>@<version>, publié le <date> ? Source : <adresse de la documentation>.
   Pourquoi : <usage>. Non couvert par : <bibliothèque standard, ou les lignes à écrire>.
   Provenance : <attestée | aucune>.
   ```

2. Le nom vient de la documentation du paquet, jamais de la mémoire.
3. La version ajoutée est sortie depuis au moins trois jours.
4. La provenance est signalée, pas exigée.
5. Le fichier de verrouillage est commité, et la CI installe à partir de lui.

Ces règles valent aussi pour Composer et pour les outils de mise
([ADR-0025](ADR-0025-tools.md)). Autoriser le script d'installation d'un paquet se
demande comme un ajout.

## Consequences

### Positive

- Un agent sait qu'il doit demander avant d'installer.
- Un paquet installé par erreur n'exécute rien tant que personne ne l'importe.

### Negative

- Chaque nouveau paquet coûte un aller-retour.
- `ignore-scripts=true` annulerait aussi les exceptions de npm 12 : la ligne est à retirer
  le jour où le dépôt exige npm 12.
- npm ignore l'attente de trois jours avant la version 11.10. Composer n'a pas de réglage
  équivalent dans ce dépôt : la règle 3 s'y vérifie à la main.
- `documentation.yml` installe encore Antora en `@latest`, sans verrou. Cela disparaît avec
  Antora ([ADR-0008](ADR-0008-documentation.md)).

### Neutral

- Les montées de version relèvent de [ADR-0018](ADR-0018-dependencies.md).

## Alternatives Considered

### `approver: agent`

The agent installs on its own when the fixed rules hold. A legitimate
value with `install_scripts: ignored`, where a wrong name runs nothing
until imported. Without it, the first install of a squatted name runs that
name's code.

### Lifting the cooldown by hand for first-party packages

One `--min-release-age=0` on the command line. It leaves nothing in the
repository to review, and it lifts the window for every dependency the
command resolves, not only your own.

### `install_scripts: allowed`

Every package runs its install code: no exception to maintain, and npm's
behaviour before version 12. A wrong name, or a compromised version past
the cooldown, runs with the session's rights.

### A list of allowed or forbidden packages

ontrack-engineering cannot know your packages, and a denylist names only what is
already known to be bad. Both go stale; the fixed rules do not.

### Requiring provenance

Strong for what it covers, and it covers too little. Most packages on npm
and PyPI carry none, so the rule would be departed from at once.

### npm only, with "the equivalent" for Python

Shorter. The equivalent is where an agent guesses, and the import-name trap
has no npm counterpart to translate from.

### Python: allowing one source distribution by name

uv's `no-build-package` is a deny list, so applying `ignored` with it leaves
every new package unblocked. Pairing `no-build = true` with
`no-binary-package` relies on an interaction uv does not document. Neither
is recommended until a tool documents the exception.

## References

- Original to ontrack-engineering.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [ADR-0004](ADR-0004-languages.md): why npm and Python are the ecosystems tabulated.
- [ADR-0015](ADR-0015-secrets.md): the active leak that install code exploits.
- [ADR-0018](ADR-0018-dependencies.md): updates, and the cooldown this ADR reuses.
- [ADR-0019](ADR-0019-vulnerabilities.md): scanning the dependencies once admitted.
- [ADR-0021, build provenance](ADR-0021-build-provenance.md): the provenance attestation the first-party exception reads.
- npm: [config](https://docs.npmjs.com/cli/v12/using-npm/config), [approve-scripts](https://docs.npmjs.com/cli/v12/commands/npm-approve-scripts), [audit signatures](https://docs.npmjs.com/cli/v11/commands/npm-audit), [`min-release-age-exclude`](https://github.com/npm/cli/blob/latest/workspaces/config/lib/definitions/definitions.js); pnpm: [build settings](https://pnpm.io/settings/build), [dependency resolution](https://pnpm.io/settings/dependency-resolution); uv: [settings](https://docs.astral.sh/uv/reference/settings/), [resolution](https://docs.astral.sh/uv/concepts/resolution/); pip: [install](https://pip.pypa.io/en/stable/cli/pip_install/), [secure installs](https://pip.pypa.io/en/stable/topics/secure-installs/); [pypi-attestations](https://github.com/pypi/pypi-attestations). Read on 2026-11-14; the cooldown exclusions read on 2026-12-12.

**The keys.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `admission.approver` | who lets a new dependency in, **before it is installed** | `person`, `agent` |
| `admission.install_scripts` | whether package code runs at install time, outside named exceptions | `ignored`, `allowed` |
| `admission.first_party` | the repositories whose provenance lifts the cooldown, as `https://github.com/<owner>/<repo>` or `https://github.com/<owner>/*` | a list of repositories, or `none` |

**What the check does.** It refuses an empty or unknown value. For each
name `.npmrc` excludes with `min-release-age-exclude`, it reads the
provenance attestation of every version `package-lock.json` installs under
that name. It fails when one has none, or names a repository missing from
`first_party`. With an exclusion, a workflow must run `npm audit
signatures`.

**What the check does not see.** It reads neither the manifest's
`allowScripts` nor `pnpm-workspace.yaml` or `pyproject.toml`:
`install_scripts: ignored` with `ignore-scripts=true` passes it, and
review catches it.

**An empty key is not a value**: `approver` and `install_scripts` are
required, and `first_party` too once `.npmrc` excludes a package. The value is
written in this file and nowhere else; whoever needs it links here. See
ADR-0001 for the check command.

**Revisions.** What changed in the convention at each revision, and what
a repository that already ruled must rule on again.

- Revision 2: a new key, `admission.first_party`, and an exception to rule 2's cooldown for a package whose provenance names a listed repository. A `check:` line reads `.npmrc`'s exclusions against the attestations. Rule on `admission.first_party`; until you do, the check fails only if `.npmrc` excludes a package.
