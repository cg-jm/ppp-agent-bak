<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Loading Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $player_id
 * @property string $amount
 * @property string $status
 * @property string $load_type
 * @property string|null $crypto_transaction_id
 * @property string|null $description
 * @property string|null $data
 * @property string $sync_status
 *
 * @property \App\Model\Entity\Player $player
 * @property \App\Model\Entity\CryptoTransaction $crypto_transaction
 * @property \App\Model\Entity\Credit[] $credits
 */
class Loading extends Entity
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
        'no' => true,
        'player_id' => true,
        'agent_id' => true,
        'amount' => true,
        'status' => true,
        'load_type' => true,
        'payment_method' => true,
        'description' => true,
        'data' => true,
        'notes' => true,
        'comment' => true,
        'player' => true,
        'crypto_transaction' => true
    ];
}
