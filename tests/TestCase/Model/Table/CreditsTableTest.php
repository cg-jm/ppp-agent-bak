<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\CreditsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\CreditsTable Test Case
 */
class CreditsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\CreditsTable
     */
    protected $Credits;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.Credits',
        'app.Players',
        'app.Events',
        'app.Bets',
        'app.Loadings',
        'app.Withdrawals',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Credits') ? [] : ['className' => CreditsTable::class];
        $this->Credits = $this->getTableLocator()->get('Credits', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Credits);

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
