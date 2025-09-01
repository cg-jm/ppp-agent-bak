<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\DeclarationStatusTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\DeclarationStatusTable Test Case
 */
class DeclarationStatusTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\DeclarationStatusTable
     */
    protected $DeclarationStatus;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.DeclarationStatus',
        'app.Events',
        'app.Fights',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('DeclarationStatus') ? [] : ['className' => DeclarationStatusTable::class];
        $this->DeclarationStatus = $this->getTableLocator()->get('DeclarationStatus', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->DeclarationStatus);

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
