<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Event Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property string $name
 * @property \Cake\I18n\FrozenDate $date
 * @property \Cake\I18n\FrozenTime $time
 * @property string $status
 * @property int $arena_id
 * @property int $media_server_id
 * @property string|null $minimum_bet
 * @property string|null $minimum_load
 * @property string|null $banner_message
 * @property string|null $total_rake
 * @property string|null $total_surplus
 * @property string|null $total_commission
 * @property string|null $net_rake
 *
 * @property \App\Model\Entity\Arena $arena
 * @property \App\Model\Entity\MediaServer $media_server
 * @property \App\Model\Entity\Bet[] $bets
 * @property \App\Model\Entity\Credit[] $credits
 * @property \App\Model\Entity\Fight[] $fights
 * @property \App\Model\Entity\OnlinePlayer[] $online_players
 */
class LocalEvent extends Entity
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
        'name' => true,
        'date' => true,
        'time' => true,
        'status' => true,
        'arena_id' => true,
        'media_server_id' => true,
        'minimum_bet' => true,
        'minimum_load' => true,
        'banner_message' => true,
        'total_rake' => true,
        'total_surplus' => true,
        'total_commission' => true,
        'total_loyalty_points' => true,
        'net_rake' => true,
        'arena' => true,
        'media_server' => true,
        'bets' => true,
        'credits' => true,
        'fights' => true,
        'online_players' => true,
        'is_fight_migrated' => true,
        'is_bet_migrated' => true,
        'no_fights' => true
    ];

    protected function _getFull()
    {
        return $this->name.' - '.$this->date;
    }
}
