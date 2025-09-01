<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * WeeklySummary Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $week_no
 * @property int $week_year
 * @property string|null $credit_summary
 * @property string|null $payout_summary
 * @property string $status
 * @property \Cake\I18n\FrozenTime|null $for_reset_date
 * @property \Cake\I18n\FrozenTime|null $inprocess_date
 * @property \Cake\I18n\FrozenTime|null $completed_date
 */
class WeeklySummary extends Entity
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
        'credit_summary' => true,
        'payout_summary' => true,
        'status' => true,
        'for_reset_date' => true,
        'inprocess_date' => true,
        'completed_date' => true,
    ];
}
