<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * BetCommission Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $event_id
 * @property string|null $event_name
 * @property \Cake\I18n\FrozenDate|null $event_date
 * @property \Cake\I18n\FrozenTime|null $event_time
 * @property int|null $arena_id
 * @property string|null $arena_name
 * @property int $player_id
 * @property int|null $sub_agent_id
 * @property int|null $agent_id
 * @property int|null $master_agent_id
 * @property string|null $sub_agent_commission
 * @property string|null $agent_commission
 * @property string|null $master_agent_commission
 * @property string|null $total_meron
 * @property string|null $total_wala
 * @property string $total_bets
 * @property string $total_commission
 * @property int|null $meron_count
 * @property int|null $wala_count
 * @property int $total_bet_count
 *
 * @property \App\Model\Entity\Event $event
 * @property \App\Model\Entity\Arena $arena
 * @property \App\Model\Entity\Player $player
 * @property \App\Model\Entity\SubAgent $sub_agent
 * @property \App\Model\Entity\Agent $agent
 * @property \App\Model\Entity\MasterAgent $master_agent
 */
class BetCommission extends Entity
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
        'event_name' => true,
        'event_date' => true,
        'event_time' => true,
        'arena_id' => true,
        'arena_name' => true,
        'player_id' => true,
        'player_username' => true,
        'sub_agent_id' => true,
        'agent_id' => true,
        'master_agent_id' => true,
        'sub_agent_commission' => true,
        'agent_commission' => true,
        'master_agent_commission' => true,
        'total_meron' => true,
        'total_wala' => true,
        'total_bets' => true,
        'total_commission' => true,
        'meron_count' => true,
        'wala_count' => true,
        'total_bet_count' => true,
        'event' => true,
        'arena' => true,
        'player' => true,
        'agent' => true,
    ];
}
