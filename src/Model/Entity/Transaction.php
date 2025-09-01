<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Transaction Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property int $player_id
 * @property string $type
 * @property int|null $event_id
 * @property int|null $bet_id
 * @property int|null $loading_id
 * @property string $amount
 * @property string $previous_credit
 * @property string $current_credit
 *
 * @property \App\Model\Entity\Player $player
 * @property \App\Model\Entity\Event $event
 * @property \App\Model\Entity\Bet $bet
 * @property \App\Model\Entity\Loading $loading
 * @property \App\Model\Entity\Withdrawal $withdrawal
 */
class Transaction extends Entity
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
        'no' => true,
        'player_id' => true,
        'type' => true,
        'event_id' => true,
        'bet_id' => true,
        'loading_id' => true,
        'amount' => true,
        'previous_credit' => true,
        'current_credit' => true,
        'player' => true,
        'event' => true,
        'bet' => true,
        'loading' => true,
        'withdrawal' => true,
    ];
}
