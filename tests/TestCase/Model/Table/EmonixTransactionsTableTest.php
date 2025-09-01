<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\EmonixTransactionsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\EmonixTransactionsTable Test Case
 */
class EmonixTransactionsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\EmonixTransactionsTable
     */
    protected $EmonixTransactions;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.EmonixTransactions',
        'app.Transactions',
        'app.MerchantReferences',
        'app.Players',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('EmonixTransactions') ? [] : ['className' => EmonixTransactionsTable::class];
        $this->EmonixTransactions = $this->getTableLocator()->get('EmonixTransactions', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->EmonixTransactions);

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
