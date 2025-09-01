<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ReportFile Entity
 *
 * @property int $id
 * @property string|null $file_name
 * @property string|null $date_from
 * @property string|null $date_to
 * @property string|null $type
 * @property string|null $module
 * @property int|null $event_id
 * @property int|null $agent_id
 * @property int|null $level
 * @property string|null $general_search
 * @property string|null $reference
 *
 * @property \App\Model\Entity\Event $event
 * @property \App\Model\Entity\Agent $agent
 */
class ReportFile extends Entity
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
        'file_name' => true,
        'date_from' => true,
        'date_to' => true,
        'type' => true,
        'module' => true,
        'event_id' => true,
        'agent_id' => true,
        'level' => true,
        'general_search' => true,
        'reference' => true,
        'event' => true,
        'agent' => true,
    ];
}
