<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * BetArchive Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime|null $modified
 * @property int $player_id
 * @property int $agent_id
 * @property int $event_id
 * @property int $fight_id
 * @property string $fight_no
 * @property string $side
 * @property string $amount
 * @property string|null $winning
 * @property string|null $surplus
 * @property string|null $pay_out
 * @property string|null $agent_commission
 * @property string|null $commission_surplus
 * @property string|null $rake
 * @property string|null $status
 * @property string|null $declaration
 * @property string|null $result
 * @property string|null $username
 * @property int|null $bet_id
 * @property \Cake\I18n\FrozenTime|null $date_migrated
 * @property string|null $ticket_number
 * @property string|null $wager_number
 * @property int|null $has_graded
 *
 * @property \App\Model\Entity\Player $player
 * @property \App\Model\Entity\Agent $agent
 * @property \App\Model\Entity\Event $event
 * @property \App\Model\Entity\Fight $fight
 * @property \App\Model\Entity\Bet $bet
 */
class BetArchive extends Entity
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
        'player_id' => true,
        'agent_id' => true,
        'event_id' => true,
        'fight_id' => true,
        'fight_no' => true,
        'side' => true,
        'amount' => true,
        'winning' => true,
        'surplus' => true,
        'pay_out' => true,
        'agent_commission' => true,
        'commission_surplus' => true,
        'rake' => true,
        'status' => true,
        'declaration' => true,
        'result' => true,
        'username' => true,
        'bet_id' => true,
        'date_migrated' => true,
        'ticket_number' => true,
        'wager_number' => true,
        'has_graded' => true,
        'player' => true,
        'agent' => true,
        'event' => true,
        'fight' => true,
        'bet' => true,
    ];
}
