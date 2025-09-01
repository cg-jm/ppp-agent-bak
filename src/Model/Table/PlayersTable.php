<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Authentication\PasswordHasher\DefaultPasswordHasher; 
//use Cake\Auth\DefaultPasswordHasher;

/**
 * Players Model
 *
 * @property \App\Model\Table\BetsTable&\Cake\ORM\Association\HasMany $Bets
 * @property \App\Model\Table\CreditsTable&\Cake\ORM\Association\HasMany $Credits
 * @property \App\Model\Table\LoadingsTable&\Cake\ORM\Association\HasMany $Loadings
 *
 * @method \App\Model\Entity\Player newEmptyEntity()
 * @method \App\Model\Entity\Player newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Player[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Player get($primaryKey, $options = [])
 * @method \App\Model\Entity\Player findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Player patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Player[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Player|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Player saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Player[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Player[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Player[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Player[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PlayersTable extends Table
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

        $this->setTable('players');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Bets', [
            'foreignKey' => 'player_id',
        ]);
        $this->hasMany('Transactions', [
            'foreignKey' => 'player_id',
        ]);
        $this->hasMany('Loadings', [
            'foreignKey' => 'player_id',
        ]);

        $this->hasMany('Sessions', [
            'foreignKey' => 'player_id',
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
            ->add('username', 'unique', ['rule' => 'validateUnique', 'provider' => 'table', 'message' => 'Already registered by other player']);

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
            ->notEmptyString('email')
            ->add('email', 'unique', ['rule' => 'validateUnique', 'provider' => 'table', 'message' => 'Already registered by other player']);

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
            ->scalar('city')
            ->maxLength('city', 50)
            ->allowEmptyString('city');

        $validator
            ->scalar('country')
            ->maxLength('country', 50)
            ->allowEmptyString('country');

        $validator
            ->scalar('token')
            ->maxLength('token', 250)
            ->allowEmptyString('token');

        $validator
            ->scalar('crypto_wallet_address')
            ->maxLength('crypto_wallet_address', 250)
            ->allowEmptyString('crypto_wallet_address');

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
        $rules->add($rules->isUnique(['email']), ['errorField' => 'email']);
        return $rules;
    }

    public function checkPassword($currentPassword,$player){
        return (new DefaultPasswordHasher)->check($currentPassword,$player->password);
    }


}
