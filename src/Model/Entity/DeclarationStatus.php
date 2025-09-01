<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DeclarationStatus Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $event_id
 * @property int $fight_id
 * @property string $side
 * @property string $status
 *
 * @property \App\Model\Entity\Event $event
 * @property \App\Model\Entity\Fight $fight
 */
class DeclarationStatus extends Entity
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
        'event_id' => true,
        'fight_id' => true,
        'side' => true,
        'status' => true,
        'event' => true,
        'fight' => true,
    ];
}
