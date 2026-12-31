---
adr: ADR-0028
slug: writing
title: Writing
summary: >-
  Agents write the glossary's terms, in short sentences, with the answer
  first. Vale checks the glossary and the sentence length.
status: proposed
revision: 7
date:
authors: []
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0028
instructions:
  - "Write the glossary's term at `writing.glossary`, never a form from the `avoid <language>` column of the language you write. For a term it lacks, follow `writing.loanwords`, and propose an entry in a pull request."
  - "Put one idea in each sentence, within `writing.sentence_length` words for its language. List three or more parallel items or steps. Keep the reasoning in prose."
traits:
  writing:
    glossary:
    loanwords:
    sentence_length:
      english:
      french:
    summary:
      adr:
      change:
      track:
---

# Writing

## Status

Proposed

## Context

While these keys are empty, an agent **picks its own words**. In a
repository that writes in French, it translates the terms the team says in
English. A merge request becomes a « requête de fusion », a fork a «
bifurcation », a webhook a « crochet Web ». These are the words of
GitLab's French interface, and agents reproduce them. The reader stops on
each one, and some are ambiguous: GitLab translates both *commit* and
*gate* as « validation ».

Nothing says how long a **sentence** may be. An agent chains clauses with
a colon, then `else` or semicolons: a list in disguise. A reader who reads
English as a second language loses the thread.

[ADR-0002](ADR-0002-localization.md) rules which language each medium is
written in, not which words. A word list is something a tool can check,
where a rule on style is not.

## Decision

**What ontrack-engineering fixes, whatever you rule:**

1. **An agent writes the glossary's term, never a form from the `avoid`
   column of the language it writes in.** That holds in documentation, code
   comments, commit messages and pull requests.
2. **An agent that meets a term the glossary lacks may propose an entry**
   in a pull request. A person accepts it.
3. **[Vale](https://vale.sh/) checks the glossary in CI, and blocks.** Its
   rules are generated from the glossary, one style per language, never
   written by hand. For a language whose typography the generator knows,
   the style checks it too.
4. **One idea per sentence.** Three or more parallel items, or a sequence
   of steps, make a list. The reasoning stays in prose: a list of bullets
   loses the "because".
5. **The answer comes first.** An ADR and a change proposal open on a
   `summary:` in their frontmatter, for whoever rules. Its first sentence
   states the decision, or the change. A second, optional, gives the main
   reason. The military calls it BLUF, "bottom line up front".

**The glossary** is one Markdown table, with these columns:

- one per language the repository writes in, named as ADR-0002 names it
  (`english`, `french`);
- for each language that has forms to avoid, an `avoid <language>` column
  (`avoid french`). It holds comma-separated forms, each replaced by the
  row's value in that language;
- an optional `definition` column.

A term kept in
English holds the same value in every language column. A row may hold a
phrase: a calque, avoided in one language, with its replacement. The
glossary is a reference page: a definition says in one sentence what the
term is. Why an entry was chosen goes in the pull request that adds it.

**With arc42** ([ADR-0010](ADR-0010-architecture-documentation.md)),
`12-glossary.md` holds a link to this glossary and no entry of its own:
the repository keeps one glossary.

**What ontrack-engineering recommends, and why.**

| Key | Recommended value | Reason |
| --- | --- | --- |
| `writing.glossary` | `docs/glossary.md` | beside the documentation ([ADR-0008](ADR-0008-documentation.md)), the same path with or without arc42 |
| `writing.loanwords` | `keep` | the team already says the English term; a translation the team never uses is a second name to learn. The cost: a reader who does not know the term finds no French one, so the `definition` column explains it |
| `writing.sentence_length.english` | `25` | the limit of GOV.UK's style guide. Vale's Microsoft style warns at 30 |
| `writing.sentence_length.french` | `25` | the limit of *Rédiger… simplement*, the joint guide of the French and Québec governments |
| `writing.summary.adr` | `40` | each of your own ADRs (`docs/adr/local/`): two sentences within the sentence length |
| `writing.summary.change` | `40` | each `proposal.md` of a change in progress: whoever approves the change reads it first |
| `writing.summary.track` | empty: the value of `adr` | each ADR of a track, in a repository that publishes one |

**How long a document may be** is [ADR-0029, reading load](ADR-0029-reading-load.md)'s
since revision 7: its budgets, its layers and its density rules.

**Sentence length.** One key per language the repository writes in,
named as ADR-0002 names it; `none` for a language it does not write. A
word is counted as in ADR-0029's budgets: « l'agent » is one word. A list
item, a heading and a table cell each count as a sentence. Code spans do
not count. The rule warns. A later revision blocks,
once the thresholds are calibrated on real repositories. Lists are not
checked: only the instruction carries them.

**The summary** is a YAML string, folded to fit the frontmatter:

```yaml
summary: >-
  Agents write the glossary's term, and Vale blocks a form to avoid in CI.
  A word list is checkable where a style rule is not.
```

A ruled ADR is frozen (ADR-0001 rule 4): it may keep no summary. A
proposed one must have one. Presence and length are checked without
judgement, so the check blocks. No instruction carries the rule: an agent
that forgets the summary learns it from the check.

**A starting glossary.** Copy it to `writing.glossary`, then add and remove
rows. The forge terms' `avoid french` forms come from GitLab's French
interface; the calques are flagged by LanguageTool or Grammalecte (see
References), each with a French replacement. Single common
words (« porte », « contrôle », « validation ») are left out: they are right
in too many sentences for a blocking check. Add them if your texts allow.
Vale matches each form literally, so an inflected form is one more form.

| english | french | avoid french | definition |
| --- | --- | --- | --- |
| commit | commit | | a recorded change in the history |
| epic | epic | épopée, épopées | a group of issues that share a goal |
| fork | fork | bifurcation, bifurcations | a copy of a repository under another owner |
| gate | gate | contrôle d'approbation, contrôles d'approbation, contrôle de déploiement | a required check a change passes before it goes further |
| merge request | merge request | requête de fusion, requêtes de fusion, demande de fusion, demandes de fusion | GitLab's pull request |
| push | push | poussée, poussées | sending commits to a remote |
| snippet | snippet | extrait de code, extraits de code | a piece of code shared on its own |
| webhook | webhook | crochet Web, crochets Web | a call the forge makes when an event happens |
| address an issue | résoudre un problème | adresser un problème | |
| make sense | avoir du sens | faire du sens | |
| put the emphasis on | mettre l'accent sur | mettre l'emphase sur, mettre l’emphase sur | |
| focus on | se concentrer sur | mettre le focus sur | |
| assume that | présumer que | assumer que | |
| capitalize on | tirer parti de | capitaliser sur | |
| be in charge of | être chargé de | être en charge de, est en charge de, sont en charge de | |
| update | mettre à jour | mettre à date, mis à date | |
| to date | jusqu'à présent | jusqu'à date, jusqu’à date | |
| align with | aligner sur | aligner avec, aligné avec | |
| legacy code | code hérité | code legacy | |

For more entries, the [CNCF glossary](https://glossary.cncf.io/) and the
[Kubernetes glossary](https://kubernetes.io/docs/reference/glossary/) exist
in English and French. The English page gives the term. The French page's
title is a candidate for `avoid`.

**French typography** is the only one the generator knows: guillemets « »
rather than straight or English quotes, and a space before `;`, `:`, `!`
and `?`. Any space counts, no-break or not. `.vale.ini` names the style of
the documentation language ADR-0002 rules; a repository that writes in two
languages gives each its own section.

**Two optional hooks** give feedback before CI, with Vale pinned by mise
([ADR-0025](ADR-0025-tools.md)). `git commit --no-verify` skips a hook, so
CI stays the gate, and the check does not look for them. `pre-commit`
lints the staged Markdown files, as they are on disk:

```sh
files=$(git diff --cached --name-only --diff-filter=ACM -- '*.md')
[ -z "$files" ] || vale $files
```

`commit-msg` is the only place a commit message meets Vale. It drops git's
comment lines, and the Conventional Commits prefix (`fix(adr): `), whose
colon French typography would flag. It uses the style of the commit language
ADR-0002 rules. `.vale/commit.ini` names it (`StylesPath = styles`, then
`[*]` and `BasedOnStyles = GlossaryFrench`):

```sh
grep -v '^#' "$1" | sed -E '1s/^[a-z]+(\([^)]*\))?!?: //' | vale --config=.vale/commit.ini --ext=.md
```

**Not checked:** pull request bodies, and the style of sentences beyond
their length and the listed calques. For style, the suggested skills below help; no rule is
reliable enough to block a pull request.

Everything below disappears when you rule, from this sentence up to the
Consequences heading, which stays. To rule, follow the steps in
[ADR-0001](ADR-0001-record-architecture-decisions.md).

**Wire Vale**, in the same pull request:

1. Generate the styles, and again after every change to the glossary:
   `npx --no-install ontrack-engineering-glossary docs/glossary.md`. It
   writes `.vale/styles/Glossary<Language>/` for each language column that
   has something to check (`GlossaryFrench/Avoid.yml` and `Typography.yml`;
   `GlossaryEnglish/Avoid.yml` only with an `avoid english` column); commit
   them. A language with nothing to check needs no style in `.vale.ini`. It
   deletes nothing: remove a style yourself when its column goes.
2. Commit a `.vale.ini` naming the documentation language's style:

   ```ini
   StylesPath = .vale/styles
   # warning, not error: the sentence rules warn.
   MinAlertLevel = warning

   [*.{md,mdx}]
   BasedOnStyles = GlossaryFrench

   # The glossary lists the forms to avoid: Avoid would flag every one.
   [docs/glossary.md]
   GlossaryFrench.Avoid = NO

   # The files a sentence rule covers; ADR-0029's sections are a good start.
   [docs/adr/local/*.md]
   SentenceLength.French = YES
   ```

   Enable the sentence rule of each language you rule as a number, in the
   sections of the files written in it.
   Commit `.vale/styles/SentenceLength/French.yml`, and `English.yml`, for
   each language you rule as a number: the check prints them too.

   With `docs/en/` and `docs/fr/`, one section each:
   `[docs/en/**.md]` with `GlossaryEnglish`, `[docs/fr/**.md]` with
   `GlossaryFrench`. If the typography rule is too noisy for your texts,
   add `GlossaryFrench.Typography = NO` under the section.

3. Run Vale in a workflow. The action passes on errors unless told
   otherwise; pin it by commit SHA (ADR-0011) and pin Vale's `version`:

   ```yaml
   - uses: vale-cli/vale-action@<sha> # v3
     with:
       fail_on_error: true
       version: <x.y.z>
   ```

   A pipeline that runs `vale` itself pins it like any tool outside the
   package manager ([ADR-0025](ADR-0025-tools.md)).

**The `check:` line stays.** Once this ADR is `accepted`, `ontrack check`
runs it from your repository's root. With `writing.glossary` set to a path,
it fails when:

- the glossary is not tracked, holds no table, or has no language column;
- the glossary has a plain `avoid` column, or an `avoid <language>` column
  with no `<language>` column;
- the glossary lists a form twice under one `avoid <language>`, or a form
  another row uses in that language;
- the glossary lists forms on a row whose cell in that language is empty;
- a style the generator writes is not tracked or differs from what it
  writes, or a file under `.vale/styles/Glossary*/` is one it does not
  write;
- `.vale.ini` is not tracked, or does not name the style of the
  documentation language ADR-0002 rules (`documentation`, else `default`);
- the glossary has no column for that language. Without that ruling,
  `.vale.ini` must name one of the generated styles;
- no workflow runs Vale so that it fails: the action with
  `fail_on_error: true`, `vale` itself, or a task whose command is `vale`
  (`mise run`, `npm run`, [ADR-0031, task runner](ADR-0031-task-runner.md)). On GitLab
  ([ADR-0011](ADR-0011-forge-and-ci.md) `forge.vendor: gitlab`), it looks
  for `vale` in `.gitlab-ci.yml`.

With `writing.sentence_length`, for each language ruled as a number, it
fails when `.vale/styles/SentenceLength/<Language>.yml` is missing or does
not match the threshold, or when no `.vale.ini` section enables it. It
prints what to write. Which files the rule covers is yours to choose.

With `writing.summary`, for `adr`, `change` and `track` ruled as a
number, it fails on a file in scope with no `summary:`, or one over
budget. It prints what to write. A local ADR needs one only while it is
`proposed`. `change` covers `openspec/changes/*/proposal.md`, the archive
left out, and only when ADR-0016 rules `changes.framework: openspec`.
`track` left empty takes the value of `adr`.

It does not run Vale on your prose, CI does. `writing.loanwords` is not
checked.

## Consequences

### Positive

- An agent knows which word to write, and a wrong one fails the pull
  request instead of reaching a reader.
- The team's vocabulary is written down once, and a newcomer reads it.

### Negative

- The glossary is one more file to keep up, and the rule has to be
  generated again after each edit.
- An `avoid` form that is right in some sentence blocks it: rephrase, or
  narrow the form.

### Neutral

- Left to the agent and the reviewer: pull request bodies, and commit
  messages without the optional hook. So is sentence style beyond length
  and the listed calques.

## Alternatives Considered

### The Vale rule as the glossary

No generator: the team edits the substitution file. It holds no
definition and no language column, and it is YAML a newcomer does not read
as a glossary.

### A check on sentence style

Readability scores and lists of banned phrases exist. None is reliable
enough to block a pull request without blocking good sentences too. Left
to skills. Sentence length is the exception: reliable enough to warn.

### A Y-statement, or the first paragraph of Decision, as the summary

A Y-statement (Zdun et al.) holds the context, the decision, the quality
gained and the cost in one sentence. It is complete, but long, against the
sentence length. The first paragraph of Decision needs no new field, but a
check has to guess where it ends. A field is read by a tool too: `ontrack
plan` may show it.

### Translate every term (`loanwords: translate`)

One language throughout, which some organisations require of their
documentation. The translations are words the team does not say, and a
translated term can name two things (« validation »). A legitimate value
where a language policy applies.

### Keys added to ADR-0002

ADR-0002 rules languages, by medium. A new revision there would ask every
repository to rule again, for a list most English-only repositories do not
need.

## References

- Original to ontrack-engineering.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [ADR-0002](ADR-0002-localization.md): the languages, which name the glossary's columns.
- [ADR-0008](ADR-0008-documentation.md): the documentation, and its prose style.
- [ADR-0010](ADR-0010-architecture-documentation.md): arc42's section 12.
- Vale: [substitution rules](https://docs.vale.sh/checks/substitution), [`.vale.ini`](https://docs.vale.sh/topics/.vale.ini), [vale-action](https://github.com/vale-cli/vale-action).
- [GitLab's French translation](https://gitlab.com/gitlab-org/gitlab/-/blob/master/locale/fr/gitlab.po), source of the starting forge terms' `avoid french` forms.
- [LanguageTool's French style rules](https://github.com/languagetool-org/languagetool/blob/master/languagetool-language-modules/fr/src/main/resources/org/languagetool/rules/fr/style.xml), category `CAT_CALQUES` (rules `ADRESSER_UN_PROBLEME`, `FAIRE_DU_SENS`, `METTRE_L_EMPHASE_SUR`, `METTRE_LE_FOCUS_SUR`, `ASSUMER_QUE`, `CAPITALISER_SUR`, `ETRE_EN_CHARGE`, `METTRE_A_DATE`, `JUSQUA_DATE`, `ALIGNER_AVEC`), and [Grammalecte](https://grammalecte.net/) (`code legacy`): sources of the starting calques. Cited, not copied.
- [BLUF](https://en.wikipedia.org/wiki/BLUF_(communication)), and Minto's Pyramid Principle: the conclusion first, the arguments after.
- [GOV.UK, "Sentence length: why 25 words is our limit"](https://insidegovuk.blog.gov.uk/2014/08/04/sentence-length-why-25-words-is-our-limit/), and [*Rédiger… simplement*](https://publications.europa.eu/resource/cellar/725b7eb0-d92e-11e5-8fea-01aa75ed71a1.0020.03/DOC_1) (France–Québec, 2006), section 4.3: sources of the 25-word thresholds. Vale's [`occurrence` rule](https://docs.vale.sh/checks/occurrence) counts them.
- Read on 2026-12-02; the sentence-length sources on 2026-12-11.
- Suggested skills: `write-for-humans` from `docs-hygiene@melodic-software`; `tighten-your-output` and `mind-your-maxims` from `discipline@melodic-software`, for sentence style.

**The keys.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `writing.glossary` | where the glossary lives | a relative path, or `none` |
| `writing.loanwords` | what an agent does with an English term the glossary lacks | `keep` or `translate` |
| `writing.sentence_length` | the most words in a sentence, under one key per language (`english`, `french`) | a positive whole number, or `none` |
| `writing.summary` | the most words in a `summary:`, under `adr`, `change` and `track` | a positive whole number, or `none`; `track` may be empty, which means the value of `adr` |

**`rejected` means the repository keeps no glossary** and no rule on
sentences, and lets agents pick their words. Every key is required: an empty key is not a value, except `summary.track`, which takes the value of `adr`. The value
is written in this file and nowhere else; whoever needs it links here. See
ADR-0001 for the check command.

**Revisions.** What changed in the convention at each revision, and what
a repository that already ruled must rule on again.

- Revision 2: a new key, `writing.reading_time` (`adr`, `change`, `docs`, `pull_request`; recommended 2, 2, 2 and 1 minutes), with a Vale rule that warns. Rule on `writing.reading_time`; nothing else to rule on again.
- Revision 3: the reading-time rule is a Vale `script` rule that counts the words of tables, as this ADR says it should. The `metric` rule of revision 2 counted none. The keys are unchanged: nothing to rule on again; replace `.vale/styles/ReadingTime/*.yml` with what the check prints. Pages heavy with tables may now warn.
- Revision 4: a new key, `writing.reading_time.track`, for a repository that publishes a track: each of its ADRs, counting only `## Context` and `## Decision`. Empty, it takes the value of `adr`. Nothing to rule on again; in a track repository, commit the `Track.yml` rule and the `.vale.ini` section `ontrack check` prints, or rule `track: none`.
- Revision 5: a new key, `writing.sentence_length`, with one threshold per language. The recommended value is 25 words, in English and in French. A Vale `occurrence` rule warns past it. A fourth fixed rule: one idea per sentence, and a list for three or more parallel items. The two glossary instructions merge into one; their meaning is unchanged. Rule on `writing.sentence_length`. Until you do, the check skips it. Then commit the rule and the `.vale.ini` lines `ontrack check` prints.
- Revision 6: a new key, `writing.summary`, under `adr`, `change` and `track`, recommended 40 words, and a fifth fixed rule. An ADR or a change proposal opens on a `summary:` in its frontmatter that states the decision first. The check blocks on a missing or oversized summary. A ruled local ADR may keep none. Rule on `writing.summary`; until you do, the check skips it.
- Revision 7: the reading budgets move to [ADR-0029, reading load](ADR-0029-reading-load.md), with their instruction and their layers. `writing.reading_time` goes. Rule ADR-0029, giving `reading.budget` the values you gave `writing.reading_time`; the Vale rules and `.vale.ini` sections stay. Until you do, the check still verifies a `writing.reading_time` your ruling holds.
