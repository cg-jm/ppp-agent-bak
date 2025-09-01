<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\WeeklySettlementsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\WeeklySettlementsTable Test Case
 */
class WeeklySettlementsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\WeeklySettlementsTable
     */
    protected $WeeklySettlements;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.WeeklySettlements',
        'app.Players',
        'app.Agents',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('WeeklySettlements') ? [] : ['className' => WeeklySettlementsTable::class];
        $this->WeeklySettlements = $this->getTableLocator()->get('WeeklySettlements', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->WeeklySettlements);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
