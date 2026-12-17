# Deduper extension
## Overview

Provides tools for deduping

  - resolvers to make intelligent decisions about deduping

  - apis for code cleanup

  - alternate UI for more rapid deduping

## Features

### Deduper interface

- Deduper screen - this is the screen that allows you to search for duplicates using nuanced criteria. You can dedupe from this screen.
  This can be found under the contacts menu.
  ![Deduper Screen](images/Deduper.png?raw=true "Deduper screen")
- Hitting the 'safe merge' button will merge if all conflicts are resolved or show you the conflicts, giving you the option to edit or merge.
  (note that in this example a resolver is configured to use the address of the most recent contact so that does not show as a conflict)
  ![Conflicts when merging](images/conflict_on_merge.png "Conflicts when merging")


### Resolvers

CiviCRM offers the ability to do safe merges and force merges. These
are invoked when you run the dedupe batch script or when you choose
batch merge in the inbuilt UI or when you use the deduper UI.

If CiviCRM determines the fields are in conflict then the deduper may
be able to resolve that conflict so that they merge in a sensible way.

For example if one version of the contact has the first name
'Jose' and the other has 'José' then the deduper will resolve that
conflict by choosing 'José'.

In force mode the safe-mode resolvers will be applied first and
then it will resolve any unresolved differences using your
configured resolution method (e.g prefer details from most recent donor).

More information about resolvers is in [resolvers](resolvers.md)

### Data management

As clean data is an important part of deduping the deduper extension
provides some data hygiene apis to do things like ensure
contacts don't have multiple primary email addresses and to
parse out (mostly Anglicised) names into parts and to find
Japanese names where the family name is in the first name.

More information about data management is in [data-management](data-management.md)

## Other tools

- **Find duplicates for a contact** - the contact summary's actions menu has a 'Find
  matches using Rule : ...' item for each dedupe rule for that contact type. This is
  a good place for a wide 'fishing net' rule using fields like state and city, which
  are too slow to use when deduping a whole group but fine for one contact. For example,
  you might compare a John Smith with every contact with the same first and last name
  and at least one address field in common.
- **Find duplicates for these contacts** - a search task that opens the dedupe screen for
  the selected contacts (up to the first 100), using the default unsupervised rule for
  their contact type.
- **Non-duplicate relationship** - if *Relationship type for non-duplicates* is set, the
  deduper screen offers to create that relationship when you mark a pair as not
  duplicates.
- **Merge.redo api** (api v3) - undeletes a contact that was deleted by a merge and merges
  it again. This is useful if contributions or other records were added to the deleted
  contact after the merge.
- **Merge conflict analysis** - the MergeConflict api (v3) and the MergeConflict report
  analyse the conflicts that are currently stopping merges, to look for patterns.

## Requirements

* CiviCRM 6.16 or later and PHP 8.2 or later. Older releases of deduper support older CiviCRM versions.
