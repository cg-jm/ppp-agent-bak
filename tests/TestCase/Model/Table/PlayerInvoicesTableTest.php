<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PlayerInvoicesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PlayerInvoicesTable Test Case
 */
class PlayerInvoicesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PlayerInvoicesTable
     */
    protected $PlayerInvoices;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.PlayerInvoices',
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
        $config = $this->getTableLocator()->exists('PlayerInvoices') ? [] : ['className' => PlayerInvoicesTable::class];
        $this->PlayerInvoices = $this->getTableLocator()->get('PlayerInvoices', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->PlayerInvoices);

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
