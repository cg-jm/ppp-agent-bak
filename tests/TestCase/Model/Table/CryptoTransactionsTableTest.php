<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\CryptoTransactionsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\CryptoTransactionsTable Test Case
 */
class CryptoTransactionsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\CryptoTransactionsTable
     */
    protected $CryptoTransactions;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.CryptoTransactions',
        'app.Players',
        'app.Merchants',
        'app.Wallets',
        'app.Loadings',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('CryptoTransactions') ? [] : ['className' => CryptoTransactionsTable::class];
        $this->CryptoTransactions = $this->getTableLocator()->get('CryptoTransactions', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->CryptoTransactions);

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
