<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Fight Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $event_id
 * @property int $no
 * @property string $ticket_no
 * @property string|null $fight_start
 * @property string|null $fight_end
 * @property string|null $winner
 * @property string|null $total_meron
 * @property string|null $total_wala
 * @property string|null $meron_odds
 * @property string|null $wala_odds
 * @property string|null $meron_entry_name
 * @property string|null $wala_entry_name
 * @property string|null $total_bet_rake
 * @property string|null $total_bet_surplus
 * @property string|null $total_agent_commission
 * @property string $status
 * @property string $betting_status
 *
 * @property \App\Model\Entity\Event $event
 * @property \App\Model\Entity\Bet[] $bets
 */
class Fight extends Entity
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
        'no' => true,
        'ticket_no' => true,
        'fight_start' => true,
        'fight_end' => true,
        'winner' => true,
        'total_meron' => true,
        'total_wala' => true,
        'meron_odds' => true,
        'wala_odds' => true,
        'meron_entry_name' => true,
        'wala_entry_name' => true,
        'total_bet_rake' => true,
        'total_bet_surplus' => true,
        'total_agent_commission' => true,
        'status' => true,
        'betting_status' => true,
        'event' => true,
        'bets' => true,
    ];
}
