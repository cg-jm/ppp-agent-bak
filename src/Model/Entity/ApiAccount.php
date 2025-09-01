<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ApiAccount Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 * @property string|null $name
 * @property int|null $agent_id
 * @property int|null $app_id
 * @property string|null $key
 * @property string|null $authorization
 * @property string|null $secret
 * @property string|null $return_url
 * @property string|null $status
 *
 * @property \App\Model\Entity\Agent $agent
 * @property \App\Model\Entity\App $app
 */
class ApiAccount extends Entity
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
        'agent_id' => true,
        'app_id' => true,
        'site_name' => true,
        'key' => true,
        'authorization' => true,
        'secret' => true,
        'return_url' => true,
        'status' => true,
        'agent' => true,
        'app' => true,
    ];
}
