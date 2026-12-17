<?php
use CRM_Deduper_ExtensionUtil as E;

return [
  'name' => 'ContactNamePair',
  'table' => 'civicrm_contact_name_pair',
  'class' => 'CRM_Deduper_DAO_ContactNamePair',
  'getInfo' => fn() => [
    'title' => E::ts('Contact Name Pair'),
    'title_plural' => E::ts('Contact Name Pairs'),
    'description' => E::ts('Pairs of names which are equivalent'),
    'log' => TRUE,
    'icon' => 'fa-random',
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
    'is_name_b_nickname' => [
      'fields' => [
        'is_name_b_nickname' => TRUE,
      ],
    ],
    'is_name_b_inferior' => [
      'fields' => [
        'is_name_b_inferior' => TRUE,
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
      'description' => E::ts('First name (this is the master, if that matters)'),
      'input_attrs' => [
        'size' => '30',
      ],
    ],
    'name_b' => [
      'title' => E::ts('Name B'),
      'sql_type' => 'varchar(64)',
      'input_type' => 'Text',
      'description' => E::ts('Second name (if one name is a nickname or a mis-spelling it will be this one)'),
      'input_attrs' => [
        'size' => '30',
      ],
    ],
    'is_name_b_nickname' => [
      'title' => E::ts('Is Name B a Nickname of Name A?'),
      'sql_type' => 'boolean',
      'input_type' => 'CheckBox',
      'default' => FALSE,
    ],
    'is_name_b_inferior' => [
      'title' => E::ts('Is Name B Inferior to Name A?'),
      'sql_type' => 'boolean',
      'input_type' => 'CheckBox',
      'default' => FALSE,
    ],
  ],
];
