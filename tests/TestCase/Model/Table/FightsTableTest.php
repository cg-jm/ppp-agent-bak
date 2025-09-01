<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\FightsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\FightsTable Test Case
 */
class FightsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\FightsTable
     */
    protected $Fights;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.Fights',
        'app.Events',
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
        $config = $this->getTableLocator()->exists('Fights') ? [] : ['className' => FightsTable::class];
        $this->Fights = $this->getTableLocator()->get('Fights', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Fights);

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
