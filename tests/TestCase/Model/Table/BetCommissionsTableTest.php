<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\BetCommissionsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\BetCommissionsTable Test Case
 */
class BetCommissionsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\BetCommissionsTable
     */
    protected $BetCommissions;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.BetCommissions',
        'app.Events',
        'app.Arenas',
        'app.Players',
        'app.SubAgents',
        'app.Agents',
        'app.MasterAgents',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('BetCommissions') ? [] : ['className' => BetCommissionsTable::class];
        $this->BetCommissions = $this->getTableLocator()->get('BetCommissions', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->BetCommissions);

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
