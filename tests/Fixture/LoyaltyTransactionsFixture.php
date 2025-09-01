<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * LoyaltyTransactionsFixture
 */
class LoyaltyTransactionsFixture extends TestFixture
{
    /**
     * Fields
     *
     * @var array
     */
    // phpcs:disable
    public $fields = [
        'id' => ['type' => 'biginteger', 'length' => null, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'autoIncrement' => true, 'precision' => null],
        'created' => ['type' => 'timestamp', 'length' => null, 'precision' => null, 'null' => false, 'default' => 'current_timestamp()', 'comment' => ''],
        'player_id' => ['type' => 'integer', 'length' => null, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'event_id' => ['type' => 'integer', 'length' => null, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'points' => ['type' => 'string', 'length' => 21, 'null' => false, 'default' => '0.00', 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        'previous_points' => ['type' => 'string', 'length' => 21, 'null' => false, 'default' => '0', 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        'current_points' => ['type' => 'string', 'length' => 21, 'null' => false, 'default' => '0.00', 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        'type' => ['type' => 'string', 'length' => 20, 'null' => false, 'default' => '0', 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        'description' => ['type' => 'string', 'length' => 250, 'null' => false, 'default' => '0', 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id'], 'length' => []],
        ],
        '_options' => [
            'engine' => 'InnoDB',
            'collation' => 'utf8mb4_general_ci'
        ],
    ];
    // phpcs:enable
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'created' => 1634024516,
                'player_id' => 1,
                'event_id' => 1,
                'points' => 'Lorem ipsum dolor s',
                'previous_points' => 'Lorem ipsum dolor s',
                'current_points' => 'Lorem ipsum dolor s',
                'type' => 'Lorem ipsum dolor ',
                'description' => 'Lorem ipsum dolor sit amet',
            ],
        ];
        parent::init();
    }
}
