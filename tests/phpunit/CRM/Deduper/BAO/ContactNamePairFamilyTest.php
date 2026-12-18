<?php

use Civi\Schema\EntityRepository;
use Civi\Test;
use Civi\Test\CiviEnvBuilder;
use Civi\Test\HeadlessInterface;
use PHPUnit\Framework\TestCase;

/**
 * Tests for the ContactNamePairFamily entity declaration.
 *
 * @group headless
 */
class CRM_Deduper_BAO_ContactNamePairFamilyTest extends TestCase implements HeadlessInterface {

  /**
   * Setup used when HeadlessInterface is implemented.
   *
   * @return \Civi\Test\CiviEnvBuilder
   *
   * @throws \CRM_Extension_Exception_ParseException
   */
  public function setUpHeadless(): CiviEnvBuilder {
    return Test::headless()
      ->installMe(__DIR__)
      ->apply();
  }

  /**
   * Every declared entity type should have a name.
   *
   * A nameless entry breaks anything that iterates all entities, e.g.
   * `cv flush` fails with 'Unknown entity 0'.
   *
   * @see https://github.com/eileenmcnaughton/deduper/issues/80
   */
  public function testEntityTypesAllHaveNames(): void {
    $entityTypes = EntityRepository::getEntities();
    $this->assertArrayNotHasKey(0, $entityTypes);
    $this->assertArrayNotHasKey('', $entityTypes);
    $this->assertArrayHasKey('ContactNamePairFamily', $entityTypes);
  }

  /**
   * The links_callback should add a search-only reference to Contact.first_name.
   */
  public function testReferenceToContactFirstName(): void {
    $found = FALSE;
    foreach (CRM_Deduper_DAO_ContactNamePairFamily::getReferenceColumns() as $reference) {
      if ($reference instanceof CRM_Core_Reference_SearchOnly
        && $reference->getReferenceKey() === 'name_b'
        && $reference->getTargetTable() === 'civicrm_contact'
        && $reference->getTargetKey() === 'first_name'
      ) {
        $found = TRUE;
      }
    }
    $this->assertTrue($found, 'Expected a search-only reference from name_b to civicrm_contact.first_name');
  }

}
