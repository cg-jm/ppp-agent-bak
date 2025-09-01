<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Currency Entity
 *
 * @property string|null $country
 * @property string|null $currency
 * @property string|null $code
 * @property int|null $minor_unit
 * @property string|null $symbol
 */
class Currency extends Entity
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
        'country' => true,
        'currency' => true,
        'code' => true,
        'minor_unit' => true,
        'symbol' => true,
        'usd_base' => true
    ];


    protected function _getFull()
    {
        return $this->country.' - '.$this->currency . ' : ' . $this->code;
    }
}
