<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * CommissionRate Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property int|null $upline_id
 * @property int|null $donwline_id
 * @property int|null $upline_rate
 * @property int|null $downline_rate
 *
 * @property \App\Model\Entity\SubAgent $sub_agent
 * @property \App\Model\Entity\Agent $agent
 * @property \App\Model\Entity\MasterAgent $master_agent
 */
class CommissionRate extends Entity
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
        'id' => true,
        'created' => true,
        'modified' => true,
        'upline_id' => true,
        'downline_id' => true,
        'upline_rate' => true,
        'downline_rate' => true,
        'sub_agent' => true,
        'agent' => true,
        'master_agent' => true,
    ];
}
