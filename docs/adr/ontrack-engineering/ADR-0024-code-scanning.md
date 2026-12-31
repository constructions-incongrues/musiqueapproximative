---
adr: ADR-0024
slug: code-scanning
title: Code scanning
summary: >-
  Scan the code the repository writes for security flaws, on every pull
  request. Recommended: CodeQL, blocking on a high finding.
status: accepted
revision: 3
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0024
instructions:
  - "Never turn a failing code scan green by silencing it: no dismissed alert, no excluded path, no removed query or rule, no lower `code_scanning.fail_on`. Fix the code, tests included. When the finding is a false positive, propose the exclusion with its reason, in a pull request of its own, and leave it to a person to dismiss or merge, whatever `review.by` says."
traits:
  code_scanning:
    tool: semgrep
    fail_on: high
---

# Code scanning

## Status

Accepted

## Context

[ADR-0019](ADR-0019-vulnerabilities.md) scans what the repository depends
on. Nothing reads the code the repository writes. An HTTP route builds SQL
from a parameter, a path comes from user input, a command is assembled with
a string.

While these keys are empty, an agent writing such code does not know
**whether a tool will analyse it**. Facing an alert, it does not know
**whether the alert blocks**, nor whether it may dismiss it or exclude the
file.

**Static analysis reads the code without running it.** CodeQL, GitHub's
engine, supports Python and JavaScript/TypeScript among other languages,
and is free on public repositories. Private repositories need GitHub Code
Security. Semgrep is a rule-based scanner that runs anywhere.

**Narrowing a scan silences it without saying so.** A dismissed alert
stays in the Security tab, with who dismissed it and why. A path in
`paths-ignore`, or a query removed by `query-filters`, leaves nothing to
see: the alert never exists.

**A scan of small code finds little.** Measured on ontrack-engineering itself, a
TypeScript CLI that validates its inputs: CodeQL's 87 default queries
reported one alert, a false positive in a test helper. The convention is
proposed for the repositories where routes, queries and paths do come from
outside.

**Not concerned:** the workflows themselves
([ADR-0011](ADR-0011-forge-and-ci.md)'s `forge.audit`), secrets
([ADR-0015](ADR-0015-secrets.md)), dependencies (ADR-0019).

## Decision

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `code_scanning.tool` | `semgrep` | arrive avec cette décision : `.github/workflows/analyse-code.yml` |
| `code_scanning.fail_on` | `high` | le contrôle échoue sur le niveau `ERROR` de Semgrep ; il ne bloquera une fusion qu'une fois exigé par le ruleset `main` |

**Écart avec la recommandation :** `codeql` est la valeur recommandée, pour Python et
TypeScript. Il ne lit pas le PHP, langage principal de ce dépôt
([ADR-0004](ADR-0004-languages.md)). Semgrep le lit. Le seuil est celui recommandé.

CodeQL reste actif par les réglages du dépôt, pour le JavaScript et la CI, et le ruleset
exige déjà ses résultats.

**Règles.**

1. L'analyse tourne sur chaque pull request et chaque poussée sur `main`, avec l'image de
   Semgrep épinglée par empreinte.
2. Les résultats vont dans l'onglet Security de GitHub, avertissements compris.
3. Tout le code versé dans le dépôt est analysé, tests et `src/plugins/` compris.
4. Restreindre l'analyse revient à une personne : écarter une alerte, exclure un chemin
   ou une règle, abaisser le seuil, sauter l'étape. Un agent corrige le code, ou propose
   l'exclusion avec sa raison dans une pull request à part.

## Consequences

### Positive

- Le PHP du site est analysé, ce qu'aucun outil ne faisait.
- Le 2026-12-31, l'analyse de `src/` ne relevait aucune erreur grave et un avertissement,
  dans `src/web/router.php`, qui ne sert qu'en développement.

### Negative

- Les règles `p/php` sont lues sur le serveur de Semgrep à chaque passage : elles peuvent
  changer sans qu'une pull request le montre, et l'analyse échoue s'il ne répond pas.
- Dependabot ne suit pas l'image : sa version se change à la main.
- Zéro erreur ne veut pas dire zéro faille : Semgrep ne connaît ni Symfony 1 ni
  Doctrine 1.

### Neutral

- Deux outils d'analyse cohabitent, chacun pour ses langages.

## Alternatives Considered

### Default setup

One click in the repository's settings, and GitHub picks the languages,
the queries and their version. Nothing in the repository records it, the
check cannot see it, and the version moves without a pull request. It is
fine to try, as ontrack-engineering did, before writing the workflow.

### `fail_on: critical`

ADR-0019's threshold. Fewer blocked merges, and high findings that only
report. It suits code whose fix the agent cannot make, which is not the
case for a repository's own code.

### `semgrep` as the default

It runs anywhere, with no plan condition, and its rules are easy to read
and write. Its results do not carry the severity GitHub's merge protection
reads, so blocking goes through each workflow's flags instead of one
ruleset.

### The exit code everywhere, no SARIF

Simpler: the job fails or passes. Alerts then live in CI logs, and a
finding is silenced by changing a flag instead of dismissing an alert with
its reason.

### Excluding tests by default

Less noise, as with ontrack-engineering's false positive. It needs a list of test
paths per language that ontrack-engineering would guess for every repository, and
it is an exclusion nobody decided.

### A key in ADR-0019

ADR-0019 asks what a release contains. This convention is about the code the
repository writes. One ADR for both would be the catch-all the supply-chain
ADRs were split to avoid.

## References

- Original to ontrack-engineering.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [ADR-0011](ADR-0011-forge-and-ci.md): the gate, the pinning rule, and `forge.audit` for workflows.
- [ADR-0019](ADR-0019-vulnerabilities.md): the dependency scan, its SARIF upload and its rule 4.
- [ADR-0022](ADR-0022-review-and-merge.md): who reviews and merges.
- GitHub:
  - [about code scanning with CodeQL](https://docs.github.com/en/code-security/code-scanning/introduction-to-code-scanning/about-code-scanning-with-codeql);
  - [customizing advanced setup](https://docs.github.com/en/code-security/code-scanning/creating-an-advanced-setup-for-code-scanning/customizing-your-advanced-setup-for-code-scanning);
  - [uploading a SARIF file](https://docs.github.com/en/code-security/code-scanning/integrating-with-code-scanning/uploading-a-sarif-file-to-github);
  - [SARIF support](https://docs.github.com/en/code-security/code-scanning/integrating-with-code-scanning/sarif-support-for-code-scanning);
  - [merge protection](https://docs.github.com/en/code-security/concepts/code-scanning/merge-protection);
  - [GitHub Advanced Security](https://docs.github.com/en/get-started/learning-about-github/about-github-advanced-security);
  - `github/codeql-action`'s [`init` inputs](https://github.com/github/codeql-action/blob/main/init/action.yml) (`tools: linked`).
- Semgrep: [CLI reference](https://docs.semgrep.dev/cli-reference), [rule syntax](https://docs.semgrep.dev/writing-rules/rule-syntax), [JSON and SARIF fields](https://docs.semgrep.dev/semgrep-appsec-platform/json-and-sarif).
- Read on 2026-11-15.

**The keys.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `code_scanning.tool` | what analyses the repository's own code | `codeql`, another SARIF-writing tool, or `none` |
| `code_scanning.fail_on` | the lowest severity that blocks a merge | `critical`, `high`, `medium`, `low`, `none` |

**An empty key is not a value.** The value is written in this file and
nowhere else; whoever needs it links here. See ADR-0001 for the check
command.

**Revisions.** What changed in the convention at each revision, and what
a repository that already ruled must rule on again.

- Revision 2: rule 5 leaves narrowing the scan to a person whatever ADR-0022's `review.by` says, in a pull request of its own. It names a lower `fail_on`, `continue-on-error`, `|| true` and a skipping `if:` as silencing. The keys are unchanged: nothing to rule on again.
- Revision 3: with `codeql`, the check reads in GitHub Actions that a ruleset requires CodeQL's code scanning results at the threshold `fail_on` names. The keys are unchanged: nothing to rule on again. Give the ADR-0024 step `GH_TOKEN`, and align the ruleset if the check fails.
