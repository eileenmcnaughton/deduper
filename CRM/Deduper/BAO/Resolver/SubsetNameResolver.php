<?php

/**
 * Resolve conflicts where one name contains the other, using the preferred contact's value.
 */
class CRM_Deduper_BAO_Resolver_SubsetNameResolver extends CRM_Deduper_BAO_Resolver {

  /**
   * Resolve conflicts where one value contains the other, unless either contains an abort string.
   *
   * @throws \CRM_Core_Exception
   */
  public function resolveConflicts() {
    $fields = (array) $this->getSetting('deduper_subset_name_handling');
    $strings = [];
    foreach (explode(',', (string) $this->getSetting('deduper_subset_name_handling_abort_strings')) as $string) {
      $string = mb_strtolower(trim($string));
      // Skip empty entries (e.g. from a trailing comma), which would match every name.
      if ($string !== '') {
        $strings[] = $string;
      }
    }
    foreach ($fields as $field) {
      if (!$this->isFieldInConflict($field)) {
        continue;
      }

      $toKeepValue = $this->getValueForField($field, TRUE);
      $toRemoveValue = $this->getValueForField($field, FALSE);
      if (!is_string($toRemoveValue) || !is_string($toKeepValue)) {
        continue;
      }
      $toRemoveValue = mb_strtolower($toRemoveValue);
      $toKeepValue = mb_strtolower($toKeepValue);
      foreach ([$toRemoveValue, $toKeepValue] as $name) {
        foreach ($strings as $string) {
          if (str_contains($name, $string)) {
            return;
          }
        }
      }

      if (str_contains($toRemoveValue, $toKeepValue)
        || str_contains($toKeepValue, $toRemoveValue)
      ) {
        $this->setResolvedValue($field, $this->getPreferredContactValue($field));
      }
    }

  }

}
