<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AgentLoading Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property string $no
 * @property int|null $receiver_id
 * @property int $requestor_id
 * @property string $amount
 * @property string $status
 * @property string|null $agent_level
 * @property string $payment_gateway
 * @property string|null $transaction_reference
 * @property string|null $requestor_username
 * @property string|null $requestor_fullname
 * @property string|null $notes
 * @property \Cake\I18n\FrozenTime|null $date_completed
 * @property int|null $count_notification_id
 * @property string|null $receiver_username
 * @property string|null $receiver_fullname
 *
 * @property \App\Model\Entity\Receiver $receiver
 * @property \App\Model\Entity\Requestor $requestor
 * @property \App\Model\Entity\CountNotification $count_notification
 */
class AgentLoading extends Entity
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
        'no' => true,
        'receiver_id' => true,
        'requestor_id' => true,
        'amount' => true,
        'status' => true,
        'agent_level' => true,
        'payment_method' => true,
        'requestor_username' => true,
        'requestor_fullname' => true,
        'notes' => true,
        'date_completed' => true,
        'count_notification_id' => true,
        'receiver_username' => true,
        'receiver_fullname' => true
    ];
}
