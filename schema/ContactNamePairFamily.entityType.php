<?php
use CRM_Deduper_ExtensionUtil as E;

return [
  'name' => 'ContactNamePairFamily',
  'table' => 'civicrm_contact_name_pair_family',
  'class' => 'CRM_Deduper_DAO_ContactNamePairFamily',
  'getInfo' => fn() => [
    'title' => E::ts('Contact Name Pair Family'),
    'title_plural' => E::ts('Contact Name Pair Families'),
    'description' => E::ts('Pairs of family names which are equivalent'),
    'log' => TRUE,
  ],
  // Adds a SearchKit join from Contact.first_name to name_b.
  'links_callback' => [
    ['CRM_Deduper_BAO_ContactNamePairFamily', 'alterLinks'],
  ],
  'getIndices' => fn() => [
    'name_a' => [
      'fields' => [
        'name_a' => TRUE,
      ],
    ],
    'name_b' => [
      'fields' => [
        'name_b' => TRUE,
      ],
    ],
  ],
  'getFields' => fn() => [
    'id' => [
      'title' => E::ts('ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Unique ContactNamePair ID'),
      'primary_key' => TRUE,
      'auto_increment' => TRUE,
    ],
    'name_a' => [
      'title' => E::ts('Name A'),
      'sql_type' => 'varchar(64)',
      'input_type' => 'Text',
      'description' => E::ts('Family name (generally the anglicised options)'),
      'input_attrs' => [
        'size' => '30',
      ],
    ],
    'name_b' => [
      'title' => E::ts('Name B'),
      'sql_type' => 'varchar(64)',
      'input_type' => 'Text',
      'description' => E::ts('Alternate name'),
      'input_attrs' => [
        'size' => '30',
      ],
    ],
    'is_most_common_form' => [
      'title' => E::ts('Most common form?'),
      'sql_type' => 'boolean',
      'input_type' => 'CheckBox',
      'description' => E::ts('Is this the most common way to write this name?'),
      'default' => FALSE,
    ],
    'is_active' => [
      'title' => E::ts('Is active?'),
      'sql_type' => 'boolean',
      'input_type' => 'CheckBox',
      'description' => E::ts('Is this variant active?'),
      'default' => TRUE,
    ],
  ],
];
