<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AgentVoucher Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 * @property string|null $jti
 * @property string|null $transaction_id
 * @property string|null $merchant_reference_id
 * @property int|null $player_id
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $email
 * @property string|null $mobile
 * @property string|null $line_1
 * @property string|null $line_2
 * @property string|null $city
 * @property string|null $zip
 * @property string|null $province
 * @property string|null $country
 * @property string|null $amount
 * @property string|null $system_fee
 * @property string|null $currency
 * @property string|null $option
 * @property string|null $description
 * @property string|null $status_code
 * @property string|null $message
 * @property string|null $is_new
 * @property string|null $timestamp
 * @property string|null $data
 *
 * @property \App\Model\Entity\Transaction[] $transactions
 * @property \App\Model\Entity\MerchantReference $merchant_reference
 * @property \App\Model\Entity\Player $player
 * @property \App\Model\Entity\AgentLoading[] $agent_loadings
 */
class AgentVoucher extends Entity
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
        'jti' => true,
        'transaction_id' => true,
        'merchant_reference_id' => true,
        'player_id' => true,
        'first_name' => true,
        'last_name' => true,
        'email' => true,
        'mobile' => true,
        'line_1' => true,
        'line_2' => true,
        'city' => true,
        'zip' => true,
        'province' => true,
        'country' => true,
        'amount' => true,
        'system_fee' => true,
        'currency' => true,
        'option' => true,
        'description' => true,
        'status_code' => true,
        'message' => true,
        'is_new' => true,
        'timestamp' => true,
        'data' => true,
        'transactions' => true,
        'merchant_reference' => true,
        'player' => true,
        'agent_loadings' => true,
    ];
}
