<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Bet Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $player_id
 * @property int $event_id
 * @property int $fight_id
 * @property string $side
 * @property string $amount
 * @property string|null $winning
 * @property string|null $surplus
 * @property string|null $pay_out
 * @property string|null $rake
 * @property string|null $status
 * @property string|null $declaration
 * @property string|null $result
 *
 * @property \App\Model\Entity\Player $player
 * @property \App\Model\Entity\Event $event
 * @property \App\Model\Entity\Fight $fight
 * @property \App\Model\Entity\Credit[] $credits
 */
class MainBet extends Entity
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
        'event_id' => true,
        'fight_id' => true,
        'fight_no' => true,
        'side' => true,
        'amount' => true,
        'winning' => true,
        'surplus' => true,
        'pay_out' => true,
        'rake' => true,
        'status' => true,
        'agent_id' => true,
        'username' => true,
        'full_name' => true,
        'declaration' => true,
        'result' => true,
        'player' => true,
        'event' => true,
        'fight' => true,
        'credits' => true,
    ];
}
