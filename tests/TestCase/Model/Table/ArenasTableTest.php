<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ArenasTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ArenasTable Test Case
 */
class ArenasTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ArenasTable
     */
    protected $Arenas;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.Arenas',
        'app.Events',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Arenas') ? [] : ['className' => ArenasTable::class];
        $this->Arenas = $this->getTableLocator()->get('Arenas', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Arenas);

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
}
