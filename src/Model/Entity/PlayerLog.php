<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PlayerLog Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime|null $created
 * @property int|null $player_id
 * @property int|null $partner_id
 * @property int|null $agent_id
 * @property string|null $action
 * @property string|null $details
 * @property string|null $ip
 * @property string|null $environment
 *
 * @property \App\Model\Entity\Player $player
 * @property \App\Model\Entity\Partner $partner
 * @property \App\Model\Entity\Agent $agent
 */
class PlayerLog extends Entity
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
        'partner_id' => true,
        'agent_id' => true,
        'action' => true,
        'details' => true,
        'ip' => true,
        'environment' => true,
        'player' => true,
        'partner' => true,
        'agent' => true,
    ];
}
