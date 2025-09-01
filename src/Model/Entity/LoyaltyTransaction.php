<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * LoyaltyTransaction Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property int $player_id
 * @property int $event_id
 * @property string $points
 * @property string $previous_points
 * @property string $current_points
 * @property string $type
 * @property string $description
 *
 * @property \App\Model\Entity\Player $player
 * @property \App\Model\Entity\Event $event
 */
class LoyaltyTransaction extends Entity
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
        'event_id' => true,
        'points' => true,
        'previous_points' => true,
        'current_points' => true,
        'type' => true,
        'description' => true,
        'player' => true
    ];
}
