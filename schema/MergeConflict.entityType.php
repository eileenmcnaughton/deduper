<?php
use CRM_Deduper_ExtensionUtil as E;

return [
  'name' => 'MergeConflict',
  'table' => 'civicrm_mergeconflict',
  'class' => 'CRM_Deduper_DAO_MergeConflict',
  'getInfo' => fn() => [
    'title' => E::ts('Merge Conflict'),
    'title_plural' => E::ts('Merge Conflicts'),
    'description' => E::ts('Table for tracking and viewing merge conflicts.'),
    'log' => FALSE,
    'add' => '1.0',
  ],
  'getFields' => fn() => [
    'id' => [
      'title' => E::ts('ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Unique MergeConflict ID'),
      'add' => '4.4',
      'primary_key' => TRUE,
      'auto_increment' => TRUE,
    ],
    'contact_1' => [
      'title' => E::ts('Contact 1'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'description' => E::ts('FK to Contact'),
      'add' => '1.0',
    ],
    'contact_2' => [
      'title' => E::ts('Contact 2'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'description' => E::ts('FK to Contact'),
      'add' => '1.0',
    ],
    'group_id' => [
      'title' => E::ts('Group ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'description' => E::ts('FK to Group'),
      'add' => '1.0',
    ],
    'conflicted_field' => [
      'title' => E::ts('Conflicted Field'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'add' => '1.0',
    ],
    'value_1' => [
      'title' => E::ts('Value 1'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'add' => '1.0',
    ],
    'value_2' => [
      'title' => E::ts('Value 2'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'add' => '1.0',
    ],
    'analysis' => [
      'title' => E::ts('Analysis'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'add' => '1.0',
    ],
  ],
];
