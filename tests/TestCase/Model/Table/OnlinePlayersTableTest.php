<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\OnlinePlayersTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\OnlinePlayersTable Test Case
 */
class OnlinePlayersTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\OnlinePlayersTable
     */
    protected $OnlinePlayers;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.OnlinePlayers',
        'app.Events',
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
        $config = $this->getTableLocator()->exists('OnlinePlayers') ? [] : ['className' => OnlinePlayersTable::class];
        $this->OnlinePlayers = $this->getTableLocator()->get('OnlinePlayers', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->OnlinePlayers);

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
