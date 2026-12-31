---
adr: ADR-0019
slug: vulnerabilities
title: Vulnerabilities
summary: >-
  Scan dependencies for known vulnerabilities, and publish an SBOM with
  each release. Recommended: Grype on CycloneDX, blocking on a critical
  finding with a fix.
status: accepted
revision: 5
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0019
instructions:
  - "Never turn a failing vulnerability scan green by silencing it: no ignore rule, no lower `vulnerabilities.fail_on`, no removed or skipped job. Fix it by updating the dependency. When no fix exists or the vulnerable code is not reachable, propose one ignore rule that names the vulnerability and its reason, in a pull request of its own, and leave it to a person to approve and merge, whatever `review.by` says."
  - "Never describe a vulnerability that is not yet public in an issue, a change, a pull request, a commit message or a release note. It goes to the forge's private channel until its advisory is published: a draft security advisory on GitHub, a confidential issue on GitLab. Sort a finding by what you can name: the lower-trust principal, its input, the control, the boundary crossed and the result. All five make a vulnerability; neither a principal nor a boundary makes a hardening note, which may be public; anything in between, write nothing public and ask a person."
traits:
  vulnerabilities:
    sbom: cyclonedx
    scanner: grype
    fail_on: critical
---

# Vulnerabilities

## Status

Accepted

## Context

[ADR-0018](ADR-0018-dependencies.md) keeps dependencies current. It does
not say whether what you ship **right now** carries a known vulnerability,
nor what happens when it does. Its updates arrive weekly, after a cooldown;
a CVE published this morning against a version you already released does
not wait for them.

While these keys are empty, an agent that meets a red vulnerability scan
does one of two things. It ignores the finding to turn the check green. Or
it stops every change until someone looks. And nobody can say, a month
after a release, which versions of which packages that release contained.

**Two artefacts, one convention.** The **SBOM** (software bill of materials)
is the list of components a release contains, written in a standard format
when the release is built. The **scan** matches a list of components against
a vulnerability database. The SBOM answers "what did we ship?"; the scan
answers "is any of it vulnerable?". Scanning the SBOM of a release answers
the second question about exactly what was shipped, not about what the
working copy holds today.

**A vulnerability is found in code nobody changed.** The database moves
every day; the lockfile does not. A scan that runs only on pull requests
stays green on a repository nobody touches, until someone does.

**A fix can disclose what it fixes.** The issue, the change, the pull
request, the commit messages and the release notes are public. Written
before the advisory, they tell attackers what to exploit in the versions
already installed. Scanner alerts do not leak: the forge shows them only to
people with write access.

**Not concerned:** secrets ([ADR-0015](ADR-0015-secrets.md)), and static
analysis of your own code ([ADR-0024](ADR-0024-code-scanning.md)), except
where rule 8 keeps its findings private. Nor licence compliance, even though
an SBOM lists licences too.

## Decision

**What ontrack-engineering fixes, whatever you rule:**

1. **No blocking scan without `forge.gate: blocking`**
   ([ADR-0011](ADR-0011-forge-and-ci.md)). With `informative` or `none`, a
   `fail_on` other than `none` blocks nothing, and writing it claims a gate
   that does not exist. That combination is forbidden.
2. **The scan runs on every pull request and on a schedule** on the default
   branch, at least weekly. The first catches what a change brings in. The
   second catches what the database learned since. It reads the development
   dependencies too: they run in CI and on contributors' machines. Syft,
   which Grype catalogs with, leaves them out of a lockfile by default.
3. **Only a fixable vulnerability fails the check** (`--only-fixed` for
   Grype). A vulnerability with no fixed version cannot be resolved by a
   change, so blocking on it blocks every change. It is still reported.
4. **An agent never silences a finding to turn a check green.** Not by
   adding an ignore rule, not by lowering `fail_on`, not by removing or
   skipping the job (`continue-on-error`, `|| true`, an `if:` that skips
   it). It fixes by updating the dependency, through ADR-0018's updater
   when one is ruled. When no fixed version exists, or the vulnerable code
   is not reachable, it proposes an ignore rule in a pull request of its
   own. A person approves and merges it, whatever
   [ADR-0022](ADR-0022-review-and-merge.md)'s `review.by` says. Delegating
   merges is not lowering the threshold. And an ignore rule riding in a
   feature pull request is approved with the rest.
5. **Every ignore rule names one vulnerability and says why**: in
   `.grype.yaml`, an entry under `ignore:` with `vulnerability:` and
   `reason:`. An ignore by severity, by package alone or without a reason
   is not an answer, it is a switch turned off.
6. **The SBOM is built from what is released**, by the release job, and
   published with it. It is attached to the GitHub release, and for an
   image, attested to its digest. An SBOM regenerated later from the source
   describes the source on that later day, not the release.
7. **The scanner and its actions obey ADR-0011**: pinned by SHA (rule 3),
   explicit `permissions:`, no secret.
8. **A vulnerability that is not yet public stays in the forge's private
   channel** until its advisory is published. That holds whoever found it, a
   scan, a review or a person, in a dependency or in your own code. Nothing public
   describes it: no issue, change, pull request, commit message or release
   note. On GitHub, it goes to a draft security advisory, and its fix to
   that advisory's temporary private fork. On GitLab, it goes to a
   confidential issue, and its fix to a private fork. An agent sorts what it found by
   what it can name: the lower-trust principal, its input, the control,
   the boundary crossed and the result. All five make a vulnerability.
   Neither a principal nor a boundary makes a hardening note, which may be
   public. Anything in between: it writes nothing public and asks a person.
   The channel must exist: a `SECURITY.md` says how to report privately,
   and on GitHub private vulnerability reporting is on.

What is yours to decide is the format, the tool, and the threshold.

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `vulnerabilities.sbom` | `cyclonedx` | arrive avec cette décision, joint à chaque release par `release-please.yml` |
| `vulnerabilities.scanner` | `grype` | arrive avec cette décision : `.github/workflows/failles.yml` |
| `vulnerabilities.fail_on` | `critical` | le contrôle « Failles connues » ne bloquera une fusion qu'une fois exigé par le ruleset `main` |

La recommandation est adoptée, avec un ajout.

**`composer audit` tourne à côté de grype.** Le 2026-12-31, Composer signalait neuf
failles dans `src/composer.lock`, dont six dans getID3 ; grype n'en voyait aucune. Ces
avis sont publiés sur les dépôts des projets, que la base de grype ne reprend pas.
Composer est déjà un outil du projet : rien n'est ajouté.

**Règles.**

1. Le contrôle tourne sur chaque pull request et chaque lundi sur `main`, dépendances de
   développement comprises.
2. grype ne bloque que sur une faille critique déjà corrigée. Composer ne dit pas si un
   correctif existe : il bloque sur toute faille critique.
3. Un agent ne fait jamais taire une alerte pour rendre un contrôle vert : ni exception,
   ni seuil abaissé, ni étape sautée. Il met à jour, ou propose une exception dans une
   pull request à part, qu'une personne fusionne.
4. Une exception nomme une seule faille et dit pourquoi : dans `.grype.yaml`, ou sous
   `config.audit.ignore` de `src/composer.json`.
5. La liste des composants est produite avec la release, à partir de `src/`.
6. Une faille non publique reste dans le canal privé de GitHub jusqu'à son annonce :
   ni ticket, ni pull request, ni message de commit. `SECURITY.md` dit comment signaler.

## Consequences

### Positive

- Une faille publiée après la fusion est vue dans la semaine.
- Qui trouve une faille sait où l'écrire sans la rendre publique.

### Negative

- Deux outils et deux bases à lire.
- Les failles hautes ne bloquent rien : elles se lisent dans le journal du contrôle.
- Les fichiers JavaScript versés dans `src/web/` et les plugins de `src/plugins/` n'ont
  pas de manifeste : aucun des deux outils ne les voit.
- Certains correctifs exigent un PHP plus récent que la production, en 7.4.

### Neutral

- Le signalement privé s'active dans les réglages du dépôt : il ne l'était pas le
  2026-12-31.

## Alternatives Considered

### `grype` with Syft

Recommended. No account, no service, configuration in one file. Its cost:
two tools to pin instead of one, and a vulnerability database downloaded on
every run unless cached (`cache-db`).

### `trivy`

One tool for the SBOM, the scan, images, and infrastructure files. A
legitimate value, especially for a repository that also wants its
Dockerfiles or Terraform checked. Its cost: a wider tool means a wider
action to trust. Rule 3 of ADR-0011 (pin by SHA) applies to it as to any
other.

### GitHub only (Dependabot alerts, `dependency-review-action`)

Nothing to install: the dependency graph exports an SPDX SBOM, alerts
report vulnerable dependencies, and `actions/dependency-review-action` can
fail a pull request that adds one. Its limits: it sees manifests the
dependency graph understands, not an image's operating-system packages. The
SBOM it exports describes the default branch today, not a release.
Write `github` as the scanner if that is enough for you.

### `fail_on: high`

Stricter. Each high finding with a fix stops the merges until the update
lands. On a repository without automerge
([ADR-0018](ADR-0018-dependencies.md)), that is often enough to have the
gate turned off.

### `fail_on: none`

The scan reports and blocks nothing. Honest when `forge.gate` is not
`blocking`, and the required value then (rule 1).

### `sbom: spdx`

The ISO standard (ISO/IEC 5962), and the format GitHub exports. Equally
readable by Grype. Preferred where a customer or regulator asks for SPDX.

### No SBOM (`sbom: none`)

The scan still runs on the working copy. What a past release contained is
then reconstructed from its tag, if the lockfile was complete.

## References

- Original to ontrack-engineering.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [ADR-0011](ADR-0011-forge-and-ci.md): `forge.gate`, the `scan` stage, and the rules every workflow obeys.
- [ADR-0012](ADR-0012-delivery.md): the release job that builds and publishes the SBOM.
- [ADR-0018](ADR-0018-dependencies.md): the updates that fix what the scan finds.
- [Grype](https://github.com/anchore/grype) and its [CLI](https://oss.anchore.com/docs/reference/grype/cli/) and [configuration](https://oss.anchore.com/docs/reference/grype/configuration/) references, [Syft](https://github.com/anchore/syft), [anchore/scan-action](https://github.com/anchore/scan-action), [anchore/sbom-action](https://github.com/anchore/sbom-action), [actions/attest](https://github.com/actions/attest); GitHub documentation, [exporting an SBOM for a repository](https://docs.github.com/en/code-security/supply-chain-security/understanding-your-software-supply-chain/exporting-a-software-bill-of-materials-for-your-repository), read on 2026-11-14.

**The keys.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `vulnerabilities.sbom` | the format of the SBOM each release publishes | `cyclonedx`, `spdx`, `none` |
| `vulnerabilities.scanner` | what matches components against a vulnerability database | a tool name such as `grype`, `trivy` or `github`, or `none` |
| `vulnerabilities.fail_on` | the lowest severity of a fixable vulnerability that fails the required check | `critical`, `high`, `medium`, `low`, `none` |

**`scanner: none` means nothing scans**, and then `fail_on` is `none` too.
**`sbom` follows releases**: a repository whose `delivery.release_tool`
(ADR-0012) is `none` writes `sbom: none`.

**What the check does not see.** The schema refuses an empty key and an
unknown `sbom` or `fail_on`. The check reads the workflows for rule 2
only. It does not read ADR-0011: `fail_on: critical` with
`forge.gate: informative` passes it, and review catches it. Nor does it
read `--only-fixed` (rule 3). An empty key is not a value: all three are required. The
value is written in this file and nowhere else; whoever needs it links
here. See ADR-0001 for the check command.

**Revisions.** What changed in the convention at each revision, and what
a repository that already ruled must rule on again.

- Revision 2: rule 4 leaves an ignore rule to a person whatever ADR-0022's `review.by` says, in a pull request of its own. It names `continue-on-error`, `|| true` and a skipping `if:` as silencing. The keys are unchanged: nothing to rule on again.
- Revision 3: rule 2 scans the development dependencies. The pipeline example has Syft write the SBOM with them, since Grype alone leaves them out of a lockfile. The keys are unchanged: nothing to rule on again; a pipeline copied from revision 2 scans only the runtime dependencies.
- Revision 4: rule 8 keeps a vulnerability that is not yet public in the forge's private channel. It sorts a finding by the five things an agent can name, and asks for a `SECURITY.md` and private reporting. The keys are unchanged: nothing to rule on again; add a `SECURITY.md` and turn on private reporting if you have neither.
- Revision 5: with `grype`, the check reads that a workflow runs Grype on pull requests and on a schedule. It also reads that it scans the development dependencies (rule 2). The keys are unchanged: nothing to rule on again; add the `check:` line, and set `SYFT_JAVASCRIPT_INCLUDE_DEV_DEPENDENCIES` if the check fails.
