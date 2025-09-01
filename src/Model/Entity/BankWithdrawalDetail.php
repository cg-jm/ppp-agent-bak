<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * BankWithdrawalDetail Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $withdrawal_id
 * @property string $currency
 * @property string $amount
 * @property string $type
 * @property string $transaction_reference
 * @property string $full_name
 * @property string $birthdate
 * @property string $receiver_business_name
 * @property string|null $receiver_address
 * @property string $receiver_city
 * @property string $receiver_state
 * @property string $receiver_postcode
 * @property string $receiver_country
 * @property string $receiver_phone
 * @property string $receiver_email
 * @property string $bank_account_number
 * @property string $bank_code
 * @property string $bank_name
 * @property string $bank_city
 * @property string $bank_country
 * @property string $reason
 * @property int $player_id
 * @property string $player_name
 * @property string $player_phone
 * @property string $player_email
 *
 * @property \App\Model\Entity\Withdrawal $withdrawal
 * @property \App\Model\Entity\Player $player
 */
class BankWithdrawalDetail extends Entity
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
        'created' => true,
        'modified' => true,
        'withdrawal_id' => true,
        'agent_withdrawal_id' => true,
        'currency' => true,
        'amount' => true,
        'type' => true,
        'transaction_reference' => true,
        'full_name' => true,
        'birthdate' => true,
        'receiver_business_name' => true,
        'receiver_address' => true,
        'receiver_city' => true,
        'receiver_state' => true,
        'receiver_postcode' => true,
        'receiver_country' => true,
        'receiver_phone' => true,
        'receiver_email' => true,
        'bank_account_number' => true,
        'bank_code' => true,
        'bank_name' => true,
        'bank_city' => true,
        'bank_country' => true,
        'reason' => true,
        'player_id' => true,
        'agent_id' => true,
        'player_name' => true,
        'player_phone' => true,
        'player_email' => true,
        'withdrawal' => true,
        'player' => true,
    ];
}
