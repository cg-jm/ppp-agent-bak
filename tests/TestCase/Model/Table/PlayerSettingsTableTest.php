<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PlayerSettingsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PlayerSettingsTable Test Case
 */
class PlayerSettingsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PlayerSettingsTable
     */
    protected $PlayerSettings;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.PlayerSettings',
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
        $config = $this->getTableLocator()->exists('PlayerSettings') ? [] : ['className' => PlayerSettingsTable::class];
        $this->PlayerSettings = $this->getTableLocator()->get('PlayerSettings', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->PlayerSettings);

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
