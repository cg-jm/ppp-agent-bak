<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Authentication\PasswordHasher\DefaultPasswordHasher; 

/**
 * Agents Model
 *
 * @property \App\Model\Table\ReferralsTable&\Cake\ORM\Association\BelongsTo $Referrals
 * @property \App\Model\Table\PlayersTable&\Cake\ORM\Association\HasMany $Players
 *
 * @method \App\Model\Entity\Agent newEmptyEntity()
 * @method \App\Model\Entity\Agent newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Agent[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Agent get($primaryKey, $options = [])
 * @method \App\Model\Entity\Agent findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Agent patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Agent[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Agent|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Agent saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Agent[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Agent[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Agent[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Agent[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class AgentsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('agents');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Players', [
            'foreignKey' => 'agent_id',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', null, 'create');

        $validator
            ->integer('account_no')
            ->requirePresence('account_no', 'create')
            ->notEmptyString('account_no');

        $validator
            ->integer('level')
            ->requirePresence('level', 'create')
            ->notEmptyString('level');

        $validator
            ->scalar('first_name')
            ->maxLength('first_name', 50)
            ->requirePresence('first_name', 'create')
            ->notEmptyString('first_name');

        $validator
            ->scalar('last_name')
            ->maxLength('last_name', 50)
            ->requirePresence('last_name', 'create')
            ->notEmptyString('last_name');

        $validator
            ->scalar('username')
            ->maxLength('username', 50)
            ->requirePresence('username', 'create')
            ->notEmptyString('username')
            ->add('username', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('password')
            ->maxLength('password', 250)
            ->requirePresence('password', 'create')
            ->notEmptyString('password');

        $validator
            ->date('birth_date')
            ->allowEmptyDate('birth_date');

        $validator
            ->scalar('mobile')
            ->maxLength('mobile', 20)
            ->allowEmptyString('mobile');

        $validator
            ->email('email')
            ->allowEmptyString('email');

        $validator
            ->integer('email_code')
            ->allowEmptyString('email_code');

        $validator
            ->dateTime('email_code_expiration')
            ->allowEmptyDateTime('email_code_expiration');

        $validator
            ->scalar('email_verified')
            ->maxLength('email_verified', 3)
            ->allowEmptyString('email_verified');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status');

        $validator
            ->decimal('credits')
            ->allowEmptyString('credits');

        $validator
            ->scalar('password_code')
            ->maxLength('password_code', 100)
            ->allowEmptyString('password_code');

        $validator
            ->dateTime('password_code_expire')
            ->allowEmptyDateTime('password_code_expire');

        $validator
            ->scalar('last_login_ip')
            ->maxLength('last_login_ip', 45)
            ->allowEmptyString('last_login_ip');

        $validator
            ->dateTime('last_login')
            ->allowEmptyDateTime('last_login');

        $validator
            ->scalar('long_lat')
            ->maxLength('long_lat', 100)
            ->allowEmptyString('long_lat');

        $validator
            ->scalar('activation_token')
            ->maxLength('activation_token', 250)
            ->allowEmptyString('activation_token');

        $validator
            ->integer('dial_code')
            ->allowEmptyString('dial_code');

        $validator
            ->integer('country_code')
            ->allowEmptyString('country_code');

        $validator
            ->scalar('building')
            ->maxLength('building', 50)
            ->allowEmptyString('building');

        $validator
            ->scalar('street')
            ->maxLength('street', 100)
            ->allowEmptyString('street');

        $validator
            ->scalar('city')
            ->maxLength('city', 50)
            ->allowEmptyString('city');

        $validator
            ->scalar('province')
            ->maxLength('province', 50)
            ->allowEmptyString('province');

        $validator
            ->scalar('country')
            ->maxLength('country', 50)
            ->allowEmptyString('country');

        $validator
            ->scalar('alpha_2_code')
            ->maxLength('alpha_2_code', 2)
            ->allowEmptyString('alpha_2_code');

        $validator
            ->scalar('zip_code')
            ->maxLength('zip_code', 50)
            ->allowEmptyString('zip_code');

        $validator
            ->scalar('token')
            ->maxLength('token', 250)
            ->allowEmptyString('token');

        $validator
            ->scalar('crypto_wallet_address')
            ->maxLength('crypto_wallet_address', 250)
            ->allowEmptyString('crypto_wallet_address');

        $validator
            ->dateTime('crypto_wallet_expiration')
            ->allowEmptyDateTime('crypto_wallet_expiration');

        $validator
            ->scalar('wallet_qr_code')
            ->allowEmptyString('wallet_qr_code');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['username']), ['errorField' => 'username']);

        return $rules;
    }

    public function checkPassword($currentPassword,$player){
        return (new DefaultPasswordHasher)->check($currentPassword,$player->password);
    }

}
