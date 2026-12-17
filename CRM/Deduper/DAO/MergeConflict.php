<?php

/**
 * DAOs provide an OOP-style facade for reading and writing database records.
 *
 * DAOs are a primary source for metadata in older versions of CiviCRM (<5.74)
 * and are required for some subsystems (such as APIv3).
 *
 * This stub provides compatibility. It is not intended to be modified in a
 * substantive way. Property annotations may be added, but are not required.
 * @property string $id
 * @property string $contact_1
 * @property string $contact_2
 * @property string $group_id
 * @property string $conflicted_field
 * @property string $value_1
 * @property string $value_2
 * @property string $analysis
 */
class CRM_Deduper_DAO_MergeConflict extends CRM_Deduper_DAO_Base {

  /**
   * Required by older versions of CiviCRM (<5.74).
   * @var string
   */
  public static $_tableName = 'civicrm_mergeconflict';

}
