<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PlayerInvoice Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $player_id
 * @property string $account_fname
 * @property string $account_lname
 * @property string $company_name
 * @property string $address1
 * @property string $address2
 * @property string $city_municipality
 * @property string $zip
 * @property string $state_province
 * @property string $country_code
 * @property string $email
 * @property string|null $phone
 * @property string $mobile
 * @property string $total_amount
 * @property string|null $tax_rate
 * @property string|null $tax_due
 * @property string $total_amount_due
 * @property \Cake\I18n\FrozenDate $due_date
 * @property string $currency
 * @property string|null $notes
 * @property string $timezone
 * @property string|null $merchat_reference
 * @property int $item_order
 * @property string $item
 * @property int $quantity
 * @property string $amount
 * @property string $sub_total
 * @property string|null $status
 * @property string|null $system_fee
 *
 * @property \App\Model\Entity\Player $player
 */
class PlayerInvoice extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array
     */
    protected $_accessible = [
        'id' => true,
        'created' => true,
        'modified' => true,
        'player_id' => true,
        'account_fname' => true,
        'account_lname' => true,
        'company_name' => true,
        'address1' => true,
        'address2' => true,
        'city_municipality' => true,
        'zip' => true,
        'state_province' => true,
        'country_code' => true,
        'email' => true,
        'phone' => true,
        'mobile' => true,
        'total_amount' => true,
        'tax_rate' => true,
        'tax_due' => true,
        'total_amount_due' => true,
        'due_date' => true,
        'currency' => true,
        'notes' => true,
        'timezone' => true,
        'merchat_reference' => true,
        'item_order' => true,
        'item' => true,
        'quantity' => true,
        'amount' => true,
        'sub_total' => true,
        'status' => true,
        'system_fee' => true,
        'player' => true,
    ];
}
