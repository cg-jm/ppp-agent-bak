<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\LoyaltyTransactionsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\LoyaltyTransactionsTable Test Case
 */
class LoyaltyTransactionsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\LoyaltyTransactionsTable
     */
    protected $LoyaltyTransactions;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.LoyaltyTransactions',
        'app.Players',
        'app.Events',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('LoyaltyTransactions') ? [] : ['className' => LoyaltyTransactionsTable::class];
        $this->LoyaltyTransactions = $this->getTableLocator()->get('LoyaltyTransactions', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->LoyaltyTransactions);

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
