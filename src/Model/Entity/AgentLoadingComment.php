<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AgentLoadingComment Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property int $agent_loading_id
 * @property string $comment
 * @property string $username
 *
 * @property \App\Model\Entity\AgentLoading $agent_loading
 */
class AgentLoadingComment extends Entity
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
        'agent_loading_id' => true,
        'comment' => true,
        'username' => true,
        'agent_loading' => true,
    ];
}
