<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * OnlinePlayer Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property int $event_id
 * @property int $player_id
 * @property string|null $username
 * @property string|null $full_name
 *
 * @property \App\Model\Entity\Event $event
 * @property \App\Model\Entity\Player $player
 */
class OnlinePlayer extends Entity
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
        'event_id' => true,
        'player_id' => true,
        'username' => true,
        'full_name' => true,
        'event' => true,
        'player' => true,
    ];
}
