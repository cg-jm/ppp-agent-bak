<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ApiAccountsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ApiAccountsTable Test Case
 */
class ApiAccountsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ApiAccountsTable
     */
    protected $ApiAccounts;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.ApiAccounts',
        'app.Agents',
        'app.Apps',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('ApiAccounts') ? [] : ['className' => ApiAccountsTable::class];
        $this->ApiAccounts = $this->getTableLocator()->get('ApiAccounts', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->ApiAccounts);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\ApiAccountsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\ApiAccountsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
