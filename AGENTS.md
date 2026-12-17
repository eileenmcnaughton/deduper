# Deduper — AI contributor notes

CiviCRM extension. Follows CiviCRM core conventions (Drupal coding standard).

**Before changing any code, read core's AGENTS.md in full** — in a site checkout
it is in the civicrm-core root (e.g. `vendor/civicrm/civicrm-core/AGENTS.md`),
otherwise https://github.com/civicrm/civicrm-core/blob/master/AGENTS.md. Its rules
apply here unless this file says otherwise; the ones that matter most here are
below.

## Docs

User docs are in `docs/` (published at docs.civicrm.org/deduper). A change to
behaviour a site admin or developer can see updates the matching page **in the
same commit**:

| Change | Page |
|---|---|
| Resolver added/changed, resolver setting, merge behaviour | `docs/resolvers.md` |
| Clean apis, Name.parse, `full_name`, family names, search tasks for names | `docs/data-management.md` |
| Deduper screen | `docs/deduper-interface.md` |
| Other apis, menus, search/summary actions, required CiviCRM version | `docs/index.md` |

Internal refactors, test-only changes and bug fixes that make code match the docs
need no docs change.

Keep docs short: say what a feature does and why you'd use it, using the setting's
title as it appears on screen and its default. One short paragraph or a few bullets
per item. No change history, no implementation detail.

When `info.xml` `<compatibility>` changes, update Requirements in `docs/index.md`.

## Code

- Use APIv4 for new code. In tests, create fixtures with `createTestEntity()`.
  Call APIv3 only for actions with no v4 equivalent (`Job.process_batch_merge`,
  this extension's `Merge.*`), using `civicrm_api3()`.
- Use `mb_*` string functions; names are often non-ASCII.
- Use only core's supported surface (APIv4, hooks/events, `@api` functions). Where
  the merge code has to rely on core internals, cover that with a test, as core
  changes them without notice.
- Tests run on CI against core master with phpunit 9. Don't hardcode IDs (location
  types, financial types, countries); use names, e.g. `'location_type_id:name'`.
  Keep `CiviTestListener` in `phpunit.xml.dist`.

## Repositories

Open pull requests and issues on GitHub:
https://github.com/eileenmcnaughton/deduper. Don't open merge requests on the
GitLab copy, https://lab.civicrm.org/extensions/deduper.

The maintainer pushes `master` and tags to both. docs.civicrm.org builds the
docs from GitLab, so doc changes are only published once GitLab is updated.

## Releases

Bump `<version>` and `<releaseDate>` in `info.xml` in a separate "Increment version
to X" commit; tag as `X` (no `v`).
