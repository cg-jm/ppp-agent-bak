<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\LoadingsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\LoadingsTable Test Case
 */
class LoadingsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\LoadingsTable
     */
    protected $Loadings;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.Loadings',
        'app.Players',
        'app.CryptoTransactions',
        'app.Credits',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Loadings') ? [] : ['className' => LoadingsTable::class];
        $this->Loadings = $this->getTableLocator()->get('Loadings', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Loadings);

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
