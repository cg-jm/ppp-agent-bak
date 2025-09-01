<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PlayerLogsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PlayerLogsTable Test Case
 */
class PlayerLogsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PlayerLogsTable
     */
    protected $PlayerLogs;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.PlayerLogs',
        'app.Players',
        'app.Partners',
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
        $config = $this->getTableLocator()->exists('PlayerLogs') ? [] : ['className' => PlayerLogsTable::class];
        $this->PlayerLogs = $this->getTableLocator()->get('PlayerLogs', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->PlayerLogs);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\PlayerLogsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\PlayerLogsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
