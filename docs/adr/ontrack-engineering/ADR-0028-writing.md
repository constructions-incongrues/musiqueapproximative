---
adr: ADR-0028
slug: writing
title: Writing
summary: >-
  Agents write the glossary's terms, in short sentences, with the answer
  first. Vale checks the glossary and the sentence length.
status: accepted
revision: 7
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0028
instructions:
  - "Write the glossary's term at `writing.glossary`, never a form from the `avoid <language>` column of the language you write. For a term it lacks, follow `writing.loanwords`, and propose an entry in a pull request."
  - "Put one idea in each sentence, within `writing.sentence_length` words for its language. List three or more parallel items or steps. Keep the reasoning in prose."
traits:
  writing:
    glossary: docs/glossary.md
    loanwords: keep
    sentence_length:
      english: none
      french: 25
    summary:
      adr: 40
      change: 40
      track:
---

# Writing

## Status

Accepted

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

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `writing.glossary` | `docs/glossary.md` | arrive avec cette décision |
| `writing.loanwords` | `keep` | observé : « commit », « pull request » et « release » s'emploient tels quels |
| `writing.sentence_length.english` | `none` | la documentation est en français ([ADR-0002](ADR-0002-localization.md)) |
| `writing.sentence_length.french` | `25` | nouveau : avertit, sans bloquer |
| `writing.summary.adr` | `40` | nouveau |
| `writing.summary.change` | `40` | nouveau ; aucun changement OpenSpec n'est en cours |
| `writing.summary.track` | vide | ce dépôt ne publie pas de conventions |

La recommandation est adoptée, avec deux écarts dans le glossaire de départ : « poussée »
est retiré des formes à éviter, car le dépôt l'emploie partout, et « désastre » est ajouté.

**Règles.**

1. Vale relit les lignes ajoutées par une pull request. Un terme à éviter ou une faute de
   typographie bloque, une phrase longue avertit.
2. Il ne lit que le Markdown. Les pages AsciiDoc seront couvertes après leur conversion
   ([ADR-0008](ADR-0008-documentation.md)).
3. Les conventions importées, les changements archivés et les plans de
   `docs/superpowers/` sont laissés tels quels.
4. Les règles se régénèrent par `mise run glossaire`, jamais à la main.
5. Une proposition de changement s'ouvre sur un `summary:` qui donne la décision d'abord.

## Consequences

### Positive

- Un même mot désigne une même chose, et la typographie française est vérifiée.

### Negative

- Un outil de plus, Vale, à tenir à jour à deux endroits : `mise.toml` et le workflow.
- Une forme à éviter peut être juste dans une phrase : il faut alors la reformuler.

### Neutral

- `CLAUDE.md` et `AGENTS.md`, en anglais, ne sont pas relus.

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
