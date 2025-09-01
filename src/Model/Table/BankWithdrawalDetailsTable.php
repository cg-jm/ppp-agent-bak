<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * BankWithdrawalDetails Model
 *
 * @property \App\Model\Table\WithdrawalsTable&\Cake\ORM\Association\BelongsTo $Withdrawals
 * @property \App\Model\Table\PlayersTable&\Cake\ORM\Association\BelongsTo $Players
 *
 * @method \App\Model\Entity\BankWithdrawalDetail newEmptyEntity()
 * @method \App\Model\Entity\BankWithdrawalDetail newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\BankWithdrawalDetail[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\BankWithdrawalDetail get($primaryKey, $options = [])
 * @method \App\Model\Entity\BankWithdrawalDetail findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\BankWithdrawalDetail patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\BankWithdrawalDetail[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\BankWithdrawalDetail|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\BankWithdrawalDetail saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\BankWithdrawalDetail[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\BankWithdrawalDetail[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\BankWithdrawalDetail[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\BankWithdrawalDetail[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class BankWithdrawalDetailsTable extends Table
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

        $this->setTable('bank_withdrawal_details');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Withdrawals', [
            'foreignKey' => 'withdrawal_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Players', [
            'foreignKey' => 'player_id',
            'joinType' => 'INNER',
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
            ->allowEmptyString('id', null, 'create');

        $validator
            ->scalar('currency')
            ->maxLength('currency', 5)
            ->notEmptyString('currency');

        $validator
            ->decimal('amount')
            ->notEmptyString('amount');

        $validator
            ->scalar('type')
            ->maxLength('type', 20)
            ->notEmptyString('type');

        $validator
            ->scalar('transaction_reference')
            ->maxLength('transaction_reference', 50)
            ->requirePresence('transaction_reference', 'create')
            ->notEmptyString('transaction_reference');

        $validator
            ->scalar('full_name')
            ->maxLength('full_name', 100)
            ->requirePresence('full_name', 'create')
            ->notEmptyString('full_name');

        $validator
            ->scalar('birthdate')
            ->maxLength('birthdate', 20)
            ->requirePresence('birthdate', 'create')
            ->notEmptyString('birthdate');

        $validator
            ->scalar('receiver_business_name')
            ->maxLength('receiver_business_name', 100)
            ->requirePresence('receiver_business_name', 'create')
            ->notEmptyString('receiver_business_name');

        $validator
            ->scalar('receiver_address')
            ->maxLength('receiver_address', 100)
            ->allowEmptyString('receiver_address');

        $validator
            ->scalar('receiver_city')
            ->maxLength('receiver_city', 50)
            ->requirePresence('receiver_city', 'create')
            ->notEmptyString('receiver_city');

        $validator
            ->scalar('receiver_state')
            ->maxLength('receiver_state', 50)
            ->requirePresence('receiver_state', 'create')
            ->notEmptyString('receiver_state');

        $validator
            ->scalar('receiver_postcode')
            ->maxLength('receiver_postcode', 10)
            ->requirePresence('receiver_postcode', 'create')
            ->notEmptyString('receiver_postcode');

        $validator
            ->scalar('receiver_country')
            ->maxLength('receiver_country', 50)
            ->requirePresence('receiver_country', 'create')
            ->notEmptyString('receiver_country');

        $validator
            ->scalar('receiver_phone')
            ->maxLength('receiver_phone', 20)
            ->requirePresence('receiver_phone', 'create')
            ->notEmptyString('receiver_phone');

        $validator
            ->scalar('receiver_email')
            ->maxLength('receiver_email', 100)
            ->requirePresence('receiver_email', 'create')
            ->notEmptyString('receiver_email');

        $validator
            ->scalar('bank_account_number')
            ->maxLength('bank_account_number', 50)
            ->requirePresence('bank_account_number', 'create')
            ->notEmptyString('bank_account_number');

        $validator
            ->scalar('bank_code')
            ->maxLength('bank_code', 10)
            ->requirePresence('bank_code', 'create')
            ->notEmptyString('bank_code');

        $validator
            ->scalar('bank_name')
            ->maxLength('bank_name', 100)
            ->requirePresence('bank_name', 'create')
            ->notEmptyString('bank_name');

        $validator
            ->scalar('bank_city')
            ->maxLength('bank_city', 50)
            ->requirePresence('bank_city', 'create')
            ->notEmptyString('bank_city');

        $validator
            ->scalar('bank_country')
            ->maxLength('bank_country', 50)
            ->requirePresence('bank_country', 'create')
            ->notEmptyString('bank_country');

        $validator
            ->scalar('reason')
            ->maxLength('reason', 200)
            ->requirePresence('reason', 'create')
            ->notEmptyString('reason');

        $validator
            ->scalar('player_name')
            ->maxLength('player_name', 100)
            ->requirePresence('player_name', 'create')
            ->notEmptyString('player_name');

        $validator
            ->scalar('player_phone')
            ->maxLength('player_phone', 20)
            ->requirePresence('player_phone', 'create')
            ->notEmptyString('player_phone');

        $validator
            ->scalar('player_email')
            ->maxLength('player_email', 100)
            ->requirePresence('player_email', 'create')
            ->notEmptyString('player_email');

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
        $rules->add($rules->existsIn(['withdrawal_id'], 'Withdrawals'), ['errorField' => 'withdrawal_id']);
        $rules->add($rules->existsIn(['player_id'], 'Players'), ['errorField' => 'player_id']);

        return $rules;
    }
}
