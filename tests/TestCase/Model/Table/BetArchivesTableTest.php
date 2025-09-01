<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\BetArchivesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\BetArchivesTable Test Case
 */
class BetArchivesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\BetArchivesTable
     */
    protected $BetArchives;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.BetArchives',
        'app.Players',
        'app.Agents',
        'app.Events',
        'app.Fights',
        'app.Bets',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('BetArchives') ? [] : ['className' => BetArchivesTable::class];
        $this->BetArchives = $this->getTableLocator()->get('BetArchives', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->BetArchives);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\BetArchivesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\BetArchivesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
