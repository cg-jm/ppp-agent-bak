<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\MediaServersTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\MediaServersTable Test Case
 */
class MediaServersTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\MediaServersTable
     */
    protected $MediaServers;

    /**
     * Fixtures
     *
     * @var array
     */
    protected $fixtures = [
        'app.MediaServers',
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
        $config = $this->getTableLocator()->exists('MediaServers') ? [] : ['className' => MediaServersTable::class];
        $this->MediaServers = $this->getTableLocator()->get('MediaServers', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->MediaServers);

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
