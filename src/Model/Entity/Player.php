<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Entity;

/**
 * Player Entity
 *
 * @property int $id
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $account_no
 * @property string $first_name
 * @property string $last_name
 * @property string $username
 * @property string $password
 * @property \Cake\I18n\FrozenDate|null $birth_date
 * @property string|null $mobile
 * @property string|null $email
 * @property int|null $email_code
 * @property \Cake\I18n\FrozenTime|null $email_code_expiration
 * @property string|null $email_verified
 * @property string $status
 * @property string|null $password_code
 * @property \Cake\I18n\FrozenTime|null $password_code_expire
 * @property string|null $last_login_ip
 * @property \Cake\I18n\FrozenTime|null $last_login
 * @property string|null $long_lat
 * @property string|null $activation_token
 * @property int|null $dial_code
 * @property int|null $country_code
 * @property string|null $city
 * @property string|null $country
 * @property string|null $token
 * @property string|null $crypto_wallet_address
 * @property string|null $wallet_qr_code
 *
 * @property \App\Model\Entity\Credit[] $credits
 * @property \App\Model\Entity\Bet[] $bets
 * @property \App\Model\Entity\CryptoTransaction[] $crypto_transactions
 * @property \App\Model\Entity\Loading[] $loadings
 * @property \App\Model\Entity\OnlinePlayer[] $online_players
 * @property \App\Model\Entity\PlayerSetting[] $player_settings
 */
class Player extends Entity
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
        'account_no' => true,
        'agent_id' => true,
        'first_name' => true,
        'last_name' => true,
        'username' => true,
        'password' => true,
        'birth_date' => true,
        'mobile' => true,
        'email' => true,
        'email_code' => true,
        'email_code_expiration' => true,
        'email_verified' => true,
        'status' => true,
        'credits' => true,
        'password_code' => true,
        'password_code_expire' => true,
        'last_login_ip' => true,
        'last_login' => true,
        'long_lat' => true,
        'activation_token' => true,
        'dial_code' => true,
        'country_code' => true,
        'building' => true,
        'street' => true,
        'city' => true,
        'province' => true,
        'country' => true,
        'alpha_2_code' => true,
        'zip_code' => true,
        'token' => true,
        'crypto_wallet_address' => true,
        'wallet_qr_code' => true,
        'bets' => true,
        'crypto_transactions' => true,
        'loadings' => true,
        'online_players' => true,
        'player_settings' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array
     */
    protected $_hidden = [
        'password',
        'token',
    ];

    protected function _setPassword(string $password) : ?string
    {
        if (strlen($password) > 0) {
            return (new DefaultPasswordHasher())->hash($password);
        }
    }
    
}
