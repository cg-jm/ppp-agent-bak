<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * TransactionCommission Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property int|null $agent_id
 * @property int|null $player_id
 * @property string $type
 * @property int|null $event_id
 * @property string $amount
 * @property string|null $previous_credit
 * @property string $current_credit
 * @property string $description
 *
 * @property \App\Model\Entity\Agent $agent
 * @property \App\Model\Entity\Player $player
 * @property \App\Model\Entity\Event $event
 */
class TransactionCommission extends Entity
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
        'agent_id' => true,
        'player_id' => true,
        'type' => true,
        'event_id' => true,
        'amount' => true,
        'previous_credit' => true,
        'current_credit' => true,
        'description' => true,
        'agent' => true,
        'player' => true,
        'event' => true,
    ];
}
