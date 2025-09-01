<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Withdrawal Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime|null $modified
 * @property string $no
 * @property int|null $player_id
 * @property int|null $bank_id
 * @property int $payment_method_id
 * @property string $amount
 * @property string|null $contact_no
 * @property string|null $receiver_name
 * @property string|null $account_no
 * @property string|null $notes
 * @property string $status
 * @property \Cake\I18n\FrozenDate|null $date_completed
 * @property int $count_notification_id
 * @property string|null $final_amount
 * @property int|null $approver_id
 *
 * @property \App\Model\Entity\Player $player
 * @property \App\Model\Entity\Bank $bank
 * @property \App\Model\Entity\PaymentMethod $payment_method
 * @property \App\Model\Entity\CountNotification $count_notification
 * @property \App\Model\Entity\Approver $approver
 * @property \App\Model\Entity\Transaction[] $transactions
 */
class Withdrawal extends Entity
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
        'player_id' => true,
        'amount' => true,
        'notes' => true,
        'status' => true,
        'date_completed' => true,
        'count_notification_id' => true,
        'approver_id' => true,
        'player' => true,
        'count_notification' => true,
    ];
}
