<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * CryptoTransaction Entity
 *
 * @property string $id
 * @property \Cake\I18n\FrozenTime $created
 * @property int $player_id
 * @property \Cake\I18n\FrozenTime $transaction_date
 * @property string $txid
 * @property string $explorer_url
 * @property string $merchant_id
 * @property string $type
 * @property string $coin_short_name
 * @property string $wallet_id
 * @property string $wallet_name
 * @property string $address
 * @property string $amount
 * @property string|null $transaction_fees
 * @property string|null $processing_fees
 * @property string|null $total_amount
 * @property string $confirmations
 *
 * @property \App\Model\Entity\Player $player
 * @property \App\Model\Entity\Merchant $merchant
 * @property \App\Model\Entity\Wallet $wallet
 * @property \App\Model\Entity\Loading[] $loadings
 */
class CryptoTransaction extends Entity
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
        'player_id' => true,
        'transaction_date' => true,
        'txid' => true,
        'explorer_url' => true,
        'merchant_id' => true,
        'type' => true,
        'coin_short_name' => true,
        'wallet_id' => true,
        'wallet_name' => true,
        'address' => true,
        'amount' => true,
        'transaction_fees' => true,
        'processing_fees' => true,
        'total_amount' => true,
        'confirmations' => true,
        'player' => true,
        'merchant' => true,
        'wallet' => true,
        'loadings' => true,
    ];
}
