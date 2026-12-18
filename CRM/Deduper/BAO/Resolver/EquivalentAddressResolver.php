<?php

use CRM_Deduper_ExtensionUtil as E;

/**
 * Class CRM_Deduper_BAO_Resolver_EquivalentAddressResolver
 *
 * Resolve false address conflicts - notable the presence of postal_code_suffix on one and not the other.
 */
class CRM_Deduper_BAO_Resolver_EquivalentAddressResolver extends CRM_Deduper_BAO_Resolver {

  /**
   * Fields that make up the address itself.
   */
  private const ADDRESS_FIELDS = [
    'street_address',
    'supplemental_address_1',
    'supplemental_address_2',
    'supplemental_address_3',
    'city',
    'county_id',
    'state_province_id',
    'postal_code',
    'postal_code_suffix',
    'country_id',
  ];

  /**
   * Fields derived from, or describing, the address.
   *
   * When one address is a subset of the other these follow the fuller address.
   */
  private const DERIVED_FIELDS = [
    'display',
    'geo_code_1',
    'geo_code_2',
    'name',
    'timezone',
  ];

  /**
   * Resolve conflicts if possible.
   *
   * @throws \CRM_Core_Exception
   */
  public function resolveConflicts() {
    foreach ($this->getAllAddressConflicts() as $blockNumber => $conflicts) {
      $mainBlock = $this->getAddressBlock(TRUE, $blockNumber);
      $otherBlock = $this->getAddressBlock(FALSE, $blockNumber);
      if ($this->hasSamePostalCodeButOneSuffixIsEmpty($mainBlock, $otherBlock)) {
        $postalCodeSuffix = $mainBlock['postal_code_suffix'] ?? $otherBlock['postal_code_suffix'];
        $postalCode = str_replace('-' . $postalCodeSuffix, '', $mainBlock['postal_code']);
        $this->setResolvedAddressValue('postal_code_suffix', 'address', $blockNumber, $postalCodeSuffix);
        $this->setResolvedAddressValue('postal_code', 'address', $blockNumber, $postalCode);
      }
      // Check if one address is only a country, and is a subset of the other.
      // This could be the case if only 'display' is in conflict and both have countries.
      // We could extend this to check state+country but as we expand it we might hit some edge cases.
      if (!empty($mainBlock['country_id']) && !empty($otherBlock['country_id']) && array_keys($conflicts) === ['display']) {
        if ($this->isDisplayCountryOnly((int) $mainBlock['country_id'], $mainBlock['display'])) {
          // ditch this address & use the other.
          $this->setResolvedAddressValue('display', 'address', $blockNumber, $otherBlock['display']);
        }
        elseif ($this->isDisplayCountryOnly((int) $otherBlock['country_id'], $otherBlock['display'])) {
          // ditch this address & use the other.
          $this->setResolvedAddressValue('display', 'address', $blockNumber, $mainBlock['display']);
        }
      }
      $this->resolveIfOneAddressIsSubsetOfOther($blockNumber, $mainBlock, $otherBlock);
    }
  }

  /**
   * Keep the fuller address where the other only lacks some of its details.
   *
   * For example an address with no street address, but the same city, postal
   * code and country as the other. Any field filled in on both must match
   * (ignoring case and surrounding whitespace), so addresses that disagree
   * on anything are left in conflict.
   *
   * @param int $blockNumber
   * @param array $mainBlock
   * @param array $otherBlock
   */
  protected function resolveIfOneAddressIsSubsetOfOther(int $blockNumber, array $mainBlock, array $otherBlock): void {
    // Re-read, as the checks above may have resolved some or all of the conflicts.
    $conflicts = $this->getAllAddressConflicts()[$blockNumber] ?? [];
    if (!$conflicts || array_diff(array_keys($conflicts), self::ADDRESS_FIELDS, self::DERIVED_FIELDS)) {
      return;
    }
    if ($this->isAddressSubsetOf($otherBlock, $mainBlock)) {
      $fullerBlock = $mainBlock;
    }
    elseif ($this->isAddressSubsetOf($mainBlock, $otherBlock)) {
      $fullerBlock = $otherBlock;
    }
    else {
      return;
    }
    foreach (array_keys($conflicts) as $fieldName) {
      $this->setResolvedAddressValue($fieldName, 'address', $blockNumber, (string) ($fullerBlock[$fieldName] ?? ''));
    }
  }

  /**
   * Is every filled-in address field in the first block the same in the second, which has more?
   *
   * @param array $block
   * @param array $fullerBlock
   *
   * @return bool
   */
  protected function isAddressSubsetOf(array $block, array $fullerBlock): bool {
    $filledFieldCount = $fullerFilledFieldCount = 0;
    foreach (self::ADDRESS_FIELDS as $fieldName) {
      $value = $this->normaliseAddressValue($block[$fieldName] ?? NULL);
      $fullerValue = $this->normaliseAddressValue($fullerBlock[$fieldName] ?? NULL);
      if ($value !== '' && $value !== $fullerValue) {
        return FALSE;
      }
      $filledFieldCount += (int) ($value !== '');
      $fullerFilledFieldCount += (int) ($fullerValue !== '');
    }
    return $fullerFilledFieldCount > $filledFieldCount;
  }

  /**
   * Get an address value in a form that can be compared.
   *
   * @param mixed $value
   *
   * @return string
   */
  private function normaliseAddressValue($value): string {
    return mb_strtolower(mb_trim((string) $value));
  }

  /**
   * Is the display field just the country?
   *
   * If display is 'Mexico' (with or without trailing whitespace) and the country id
   * matches Mexico this will return true. Core's display used to end in a newline
   * but newer versions trim it.
   *
   * @param int $countryID
   * @param string $display
   *
   * @return bool
   * @throws \CRM_Core_Exception
   */
  public function isDisplayCountryOnly(int $countryID, $display): bool {
    static $countries = [];
    if (empty($countries)) {
      $countries = civicrm_api3('Address', 'getoptions', ['field' => 'country_id'])['values'];
    }
    $country = $countries[$countryID] ?? NULL;
    return $country !== NULL && mb_trim((string) $display) === $country;
  }

  /**
   * Is this a cases where both addresses have the same (non-empty) postal code but only one has a suffix.
   *
   * Potentially the suffix might be appended to the main field so we break up postal_code
   * around any '-' and compare any part after the '-' to the postal code suffix, if any.
   *
   * @param array $mainBlock
   * @param array $otherBlock
   *
   * @return bool
   */
  protected function hasSamePostalCodeButOneSuffixIsEmpty(array $mainBlock, array $otherBlock): bool {
    $mainPostalCode = explode('-', $mainBlock['postal_code'] ?? '');
    $otherPostalCode = explode('-', $otherBlock['postal_code'] ?? '');
    $mainPostalCodeSuffix = $mainBlock['postal_code_suffix'] ?? '';
    $otherPostalCodeSuffix = $otherBlock['postal_code_suffix'] ?? '';

    // Return early if we don't potentially have 2 matching postal codes
    // where only one has a suffix
    if (
      !$mainPostalCode[0]
      || !$otherPostalCode[0]
      || $mainPostalCode[0] !== $otherPostalCode[0]
      // neither have a suffix
      || (!$mainPostalCodeSuffix && !$otherPostalCodeSuffix)
      // Both have a suffix
      || ($mainPostalCodeSuffix && $otherPostalCodeSuffix)
    ) {
      return FALSE;
    }
    $otherPostalCodeSuffixInLine = $otherPostalCode[1] ?? '';
    if ($mainPostalCodeSuffix && $otherPostalCodeSuffixInLine && $mainPostalCodeSuffix !== $otherPostalCodeSuffixInLine) {
      // The suffix extracted from the other postal_code exists and differs from the main
      // postal code suffix, no match.
      return FALSE;
    }

    $mainPostalCodeSuffixInLine = $mainPostalCode[1] ?? '';
    if ($otherPostalCodeSuffix && $mainPostalCodeSuffixInLine && $otherPostalCodeSuffix !== $mainPostalCodeSuffixInLine) {
      // The suffix extracted from the main postal_code exists and differs from the other
      // postal code suffix, no match.
      return FALSE;
    }

    if ($otherPostalCodeSuffix && !empty($mainPostalCode[1]) && $otherPostalCodeSuffix !== $otherPostalCode[1]) {
      return FALSE;
    }
    return TRUE;
  }

}
