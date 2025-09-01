<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\CommissionRatesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\CommissionRatesTable Test Case
 */
class CommissionRatesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\CommissionRatesTable
     */
    protected $CommissionRates;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.CommissionRates',
        'app.Uplines',
        'app.Downlines',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('CommissionRates') ? [] : ['className' => CommissionRatesTable::class];
        $this->CommissionRates = $this->getTableLocator()->get('CommissionRates', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->CommissionRates);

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
