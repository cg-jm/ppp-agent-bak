<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\BankWithdrawalDetailsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\BankWithdrawalDetailsTable Test Case
 */
class BankWithdrawalDetailsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\BankWithdrawalDetailsTable
     */
    protected $BankWithdrawalDetails;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.BankWithdrawalDetails',
        'app.Withdrawals',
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
        $config = $this->getTableLocator()->exists('BankWithdrawalDetails') ? [] : ['className' => BankWithdrawalDetailsTable::class];
        $this->BankWithdrawalDetails = $this->getTableLocator()->get('BankWithdrawalDetails', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->BankWithdrawalDetails);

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
