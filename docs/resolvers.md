# Resolving conflicts with the deduper

When CiviCRM merges two contacts in safe mode it skips the pair if any field is in
conflict. The deduper adds resolvers that run before that check and resolve conflicts
that aren't real differences (e.g. 'Jose' vs 'José'), so more pairs can merge safely.

Resolvers run for batch merges (the dedupe scheduled job, or batch merge in the core
UI) and for the deduper screen's 'Safe Merge'. In aggressive (force) mode the same
resolvers run first, then anything still in conflict is resolved using your preferred
contact setting (see below).

Settings are under **Administer » Customize Data and Screens » Deduper » Deduper
Conflict Resolution**.

![Resolver settings](images/Settings.png?raw=true "Resolver settings")

## The preferred contact

Several resolvers fall back to 'the preferred contact'. Which contact that is
depends on the *Criteria to determine which contact's data should be preferred?*
setting. You can choose more than one criterion; they are tried in order, then the
*Criteria to fall back on* setting is used. The options are:

- more recently created contact (the default)
- less recently created contact
- more recently modified contact
- less recently modified contact
- contact with the most recent contribution
- contact with the most contributions

## Resolvers

These run in the order listed.

### Skipped custom groups

Custom groups selected under *Custom tables to skip* are left out of the merge
entirely: generally calculated fields like summary fields, which will be
recalculated anyway.

### Greetings

If one contact has a customised email greeting, postal greeting or addressee and the
other has the default, the customised one is kept.

### Yes / no fields

Yes/no fields selected under *Fields to resolve preferring YES* resolve to 'Yes'. By
default these are the privacy and opt-out fields (`do_not_email`, `do_not_phone`,
`do_not_mail`, `do_not_sms`, `do_not_trade`, `is_opt_out`) and emails being on hold.

### Equivalent addresses

Resolves some cases where two addresses are the same but one has more detail:

- one address is just a country and the other is a full address in that country;
- the postal codes match but only one has a postal code suffix (including a suffix
  written into the postal code as `90210-1234`);
- one address is missing some details, such as the street address, and every detail
  it does have matches the other (ignoring case and extra spaces). The fuller
  address is kept. Addresses that differ on any detail, such as the city, are left
  in conflict.

### Uninformative characters

Strips characters that don't distinguish names when comparing first, middle, last and
nick names:

- whitespace characters such as tabs are treated as spaces, and double spaces are
  collapsed;
- `.` `:` `;` `_` `?` `(` `)` `!` `"` are removed;
- `,` `&` `-` `'` and spaces (including the ideographic space) are only ignored if
  that is the only difference. In that case the version *with* the punctuation is kept,
  as it is more likely to be right (e.g. O'Connell vs OConnell, or a hyphenated name).

The lists are currently hard coded.

### Casing

If the same word appears in both names with different capitalisation, the better
capitalised version is kept: the one with the fewest capitals, but at least one.
So 'Smith' wins over 'smith' and 'SMITH'.

### Diacritics

Prefers the version with diacritics, e.g. 'José' over 'Jose'.

### Silly names

A name that is a number or a known placeholder ('first', 'last', 'blah', 'none') does not
block a merge; the real name is kept.

### Equivalent names

You can save names like 'Bob' and 'Robert' as equivalent, from the merge screen or under
**Administer » Customize Data and Screens » Deduper » Deduper Equivalent Names**. One name
can be marked as inferior (e.g. a misspelling, or an anglicised version where you prefer
the original Japanese) or as a nick name of the other. Comparisons ignore case.

![Saving a name pair](images/lukeNamePair.gif?raw=true "Saving a name pair")

How a nick name conflict is resolved depends on the *Resolution for contacts with known
alternative names* setting:

- prefer the nick name, discard the other name;
- prefer the non-nick name, discard the nick name;
- prefer the non-nick name and put the nick name in the nick name field;
- prefer the value from the preferred contact;
- prefer the value from the preferred contact and put any nick name in the nick name field.

An inferior name always gives way to the other name.

### Misplaced names

Resolves names that are in the wrong fields. For example, each of these merges with
'Bob M Smith'. Where there is an extra initial it is added to the middle name.

|First Name|Middle Name|Last Name|
|-----------|-----------|-----------|
|Bob | | M Smith|
|Bob | | M J  Smith|
|Bob M | | Smith|
|Bob M  Smith |||
|  |  |Bob M  Smith |

### Initials

Resolves cases where an initial is in the first or last name field.

### Subset names

For the fields selected under *Fields for which a subset should be merged*, if one value
contains the other (e.g. first names 'Bob M' and 'Bob Matthew') the preferred contact's
value is used.

This is skipped if either value contains any of the *Strings that will cause subset name
handling to not be applied*, which defaults to `jr, jr., junior, sr, sr., senior, ii`, so
that 'Bob' and 'Bob Jr' are not merged.

### Emails, phones and addresses

The *Method to resolve email / phone / address conflicts* settings control what happens
when both contacts have, say, a home email and they differ:

- do not resolve (the default for phones and addresses);
- use the one from the preferred contact;
- keep the one from the preferred contact and move the other to a new location type
  (the default for emails). The *Priority order for locations* setting determines which
  location type it moves to.

### Preferred contact fields

Fields selected under *Fields to take from preferred contact* always take the preferred
contact's value.
