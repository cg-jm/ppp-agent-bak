<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * WeeklySettlement Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $week_no
 * @property int $week_year
 * @property int $player_id
 * @property int $agent_id
 * @property string|null $advance_load_total
 * @property string|null $total_player_wallet
 * @property string|null $final_advance_load
 * @property string|null $payout_total
 * @property string|null $payment_to_advance_load
 * @property string|null $notes
 * @property string $status
 * @property \Cake\I18n\FrozenTime|null $unsettled_date
 * @property \Cake\I18n\FrozenTime|null $settled_date
 * @property string|null $events
 *
 * @property \App\Model\Entity\Player $player
 * @property \App\Model\Entity\Agent $agent
 */
class WeeklySettlement extends Entity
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
        'week_no' => true,
        'week_year' => true,
        'player_id' => true,
        'agent_id' => true,
        'advance_load_total' => true,
        'total_player_wallet' => true,
        'final_advance_load' => true,
        'payout_total' => true,
        'payment_to_advance_load' => true,
        'notes' => true,
        'status' => true,
        'unsettled_date' => true,
        'settled_date' => true,
        'events' => true,
        'player' => true,
        'agent' => true,
    ];
}
