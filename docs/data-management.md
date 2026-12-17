## Data management

Deduper provides some apis to help you keep your data in
a dedupable state.

- Email, phone and address cleaning apis
- Name parsing (the Name.parse api and a `full_name` field for contacts)
- Japanese family names table, search and a task to flip first and last names

## Email, phone and address cleaning apis

The api v4 actions `Email.clean`, `Phone.clean` and `Address.clean` take a list of
contact IDs and make sure each contact has exactly one primary email, phone and
address, and only one of each per location type (for phones, per location type and
phone type).

Duplicates at the same location are merged into one. Where a contact has two different
values for the same location type, the extra one is moved to another location type.
The *Email / Phone / Address location types to keep when cleaning* settings list
location types whose non-primary values should be left alone even if they duplicate
another value.

```php
\Civi\Api4\Email::clean()
  ->setContactIDs([123, 456])
  ->execute();
```

The user needs permission to edit all of the contacts passed in.

These run automatically on both contacts before each merge done in batch, through the
merge api or with the deduper screen's Safe Merge, as duplicate locations make merges
unreliable. The UI permits multiple home emails, for example,
but dedupe (and probably export) don't handle that reliably.

## Name parsing

The api v4 `Name.parse` action splits names into their parts (prefix, first, middle and
last name, nick name, suffix and partner). It handles mostly anglicised names, and pairs
like 'Bob and Sally Smith'. It requires the 'access CiviCRM' permission.

```php
$parts = \Civi\Api4\Name::parse()
  ->setNames(['Mr. Bob M. Smith'])
  ->execute()->first();
```

Text in brackets, e.g. 'Bob (Pete) Smith', is treated as a nick name. Text in curly
braces is removed, as names are copied into the addressee, which CiviCRM renders as
a Smarty template.

The extension also adds a `full_name` field to contacts. You can use it in api v4
Contact create, update and save calls and when importing contacts and contributions.
The name is parsed into its parts, and the full name as given is used as the custom
addressee:

```php
\Civi\Api4\Contact::create()
  ->setValues(['contact_type' => 'Individual', 'full_name' => 'Bob M. Smith'])
  ->execute();
```

## Japanese family names

Japanese names have the family name first and the individual name second.
Although CiviCRM calls the names 'first_name' and 'last_name' it is likely
that you will prefer to have the family name in the 'last_name' and the individual
name in the 'first_name' (If you prefer the reverse then you are still likely
to need to clean this up, but in the opposite direction.)

The deduper extension ships with a table of a few hundred
common family names and their anglicised equivalent.

You can access this table using a v4 api e.g

```php
$familyNames = \Civi\Api4\ContactNamePairFamily::get()
  ->execute();
```

In SearchKit you can find contacts whose first_name is actually a common Japanese
family name (in kanji).

![Find reversed names](images/findReversedNames.png)

There is also a search task to flip the first and last names.

![Flip names](images/searchTaskFlip.png)

If you wish to clean up these names in bulk you can do it from the
command line with a command like this

```bash
echo '{"join":[["ContactNamePairFamily AS contact_name_pair_family","INNER",null,["first_name","=","contact_name_pair_family.name_b"]]],"limit":1000,"chain":{"flip":["Contact","update",{"where":[["id","=","$id"]],"values":{"first_name":"$last_name","last_name":"$first_name"}}]},"checkPermissions":false}' | cv api4 Contact.get --in=json
```
