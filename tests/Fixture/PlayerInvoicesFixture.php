<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PlayerInvoicesFixture
 */
class PlayerInvoicesFixture extends TestFixture
{
    /**
     * Fields
     *
     * @var array
     */
    // phpcs:disable
    public $fields = [
        'id' => ['type' => 'biginteger', 'length' => null, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'created' => ['type' => 'timestamp', 'length' => null, 'precision' => null, 'null' => false, 'default' => 'current_timestamp()', 'comment' => ''],
        'modified' => ['type' => 'timestamp', 'length' => null, 'precision' => null, 'null' => false, 'default' => 'current_timestamp()', 'comment' => ''],
        'player_id' => ['type' => 'biginteger', 'length' => null, 'unsigned' => false, 'null' => false, 'default' => '0', 'comment' => '', 'precision' => null, 'autoIncrement' => null],
        'account_fname' => ['type' => 'string', 'length' => 40, 'null' => false, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        'account_lname' => ['type' => 'string', 'length' => 40, 'null' => false, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        'company_name' => ['type' => 'string', 'length' => 55, 'null' => false, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        'address1' => ['type' => 'string', 'length' => 80, 'null' => false, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        'address2' => ['type' => 'string', 'length' => 80, 'null' => false, 'default' => 'N/A', 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        'city_municipality' => ['type' => 'string', 'length' => 60, 'null' => false, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        'zip' => ['type' => 'string', 'length' => 7, 'null' => false, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        'state_province' => ['type' => 'string', 'length' => 40, 'null' => false, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        'country_code' => ['type' => 'string', 'length' => 2, 'null' => false, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        'email' => ['type' => 'string', 'length' => 100, 'null' => false, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => 'Billed organization’s email address.
This is where the invoice will be sent.
', 'precision' => null],
        'phone' => ['type' => 'string', 'length' => 19, 'null' => true, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => 'Billed organization’s official phone
number. This field can be optional if
mobile number is already present.
', 'precision' => null],
        'mobile' => ['type' => 'string', 'length' => 19, 'null' => false, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => 'Billed organization’s official mobile
number. This field can be optional if
phone number is already present.', 'precision' => null],
        'total_amount' => ['type' => 'decimal', 'length' => 15, 'precision' => 2, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => 'Calculated from the total amount of all
invoice items.
'],
        'tax_rate' => ['type' => 'decimal', 'length' => 15, 'precision' => 2, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => 'VAT percentage imposed on this invoice.'],
        'tax_due' => ['type' => 'decimal', 'length' => 15, 'precision' => 2, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => 'VAT amount imposed on this invoice
derived from VAT percentage.'],
        'total_amount_due' => ['type' => 'decimal', 'length' => 15, 'precision' => 2, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => 'The total amount due of the invoice. This
is the amount the billed organization
should pay from the issuer.
'],
        'due_date' => ['type' => 'date', 'length' => null, 'null' => false, 'default' => null, 'comment' => 'A valid present or future due date of the
invoice. ', 'precision' => null],
        'currency' => ['type' => 'string', 'length' => 3, 'null' => false, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => 'The currency code of the invoice in
accordance to ISO standard.
', 'precision' => null],
        'notes' => ['type' => 'string', 'length' => 500, 'null' => true, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => 'Any comments/remarks of the invoice ', 'precision' => null],
        'timezone' => ['type' => 'string', 'length' => 5, 'null' => false, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => 'Present timezone of the person who will
create the invoice.', 'precision' => null],
        'merchat_reference' => ['type' => 'string', 'length' => 100, 'null' => true, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => 'Any issued merchant reference id for
reference.
', 'precision' => null],
        'item_order' => ['type' => 'integer', 'length' => null, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => 'Defines the sequence of the invoice item
in the list.
', 'precision' => null, 'autoIncrement' => null],
        'item' => ['type' => 'string', 'length' => 250, 'null' => false, 'default' => null, 'collate' => 'utf8mb4_general_ci', 'comment' => 'Item description ', 'precision' => null],
        'quantity' => ['type' => 'integer', 'length' => null, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => 'Defines the number of item. ', 'precision' => null, 'autoIncrement' => null],
        'amount' => ['type' => 'decimal', 'length' => 15, 'precision' => 2, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => 'Defines the price of the item. '],
        'sub_total' => ['type' => 'decimal', 'length' => 15, 'precision' => 2, 'unsigned' => false, 'null' => false, 'default' => null, 'comment' => 'Calculated total of the item based from the
amount and quantity'],
        'status' => ['type' => 'string', 'length' => 50, 'null' => true, 'default' => 'INPROCESS', 'collate' => 'utf8mb4_general_ci', 'comment' => '', 'precision' => null],
        'system_fee' => ['type' => 'decimal', 'length' => 15, 'precision' => 2, 'unsigned' => false, 'null' => true, 'default' => null, 'comment' => ''],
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
                'created' => 1621354660,
                'modified' => 1621354660,
                'player_id' => 1,
                'account_fname' => 'Lorem ipsum dolor sit amet',
                'account_lname' => 'Lorem ipsum dolor sit amet',
                'company_name' => 'Lorem ipsum dolor sit amet',
                'address1' => 'Lorem ipsum dolor sit amet',
                'address2' => 'Lorem ipsum dolor sit amet',
                'city_municipality' => 'Lorem ipsum dolor sit amet',
                'zip' => 'Lorem',
                'state_province' => 'Lorem ipsum dolor sit amet',
                'country_code' => 'Lo',
                'email' => 'Lorem ipsum dolor sit amet',
                'phone' => 'Lorem ipsum dolor',
                'mobile' => 'Lorem ipsum dolor',
                'total_amount' => 1.5,
                'tax_rate' => 1.5,
                'tax_due' => 1.5,
                'total_amount_due' => 1.5,
                'due_date' => '2021-05-18',
                'currency' => 'L',
                'notes' => 'Lorem ipsum dolor sit amet',
                'timezone' => 'Lor',
                'merchat_reference' => 'Lorem ipsum dolor sit amet',
                'item_order' => 1,
                'item' => 'Lorem ipsum dolor sit amet',
                'quantity' => 1,
                'amount' => 1.5,
                'sub_total' => 1.5,
                'status' => 'Lorem ipsum dolor sit amet',
                'system_fee' => 1.5,
            ],
        ];
        parent::init();
    }
}
