<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PlayerInvoices Model
 *
 * @property \App\Model\Table\PlayersTable&\Cake\ORM\Association\BelongsTo $Players
 *
 * @method \App\Model\Entity\PlayerInvoice newEmptyEntity()
 * @method \App\Model\Entity\PlayerInvoice newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\PlayerInvoice[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PlayerInvoice get($primaryKey, $options = [])
 * @method \App\Model\Entity\PlayerInvoice findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\PlayerInvoice patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\PlayerInvoice[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\PlayerInvoice|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\PlayerInvoice saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\PlayerInvoice[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\PlayerInvoice[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\PlayerInvoice[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\PlayerInvoice[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PlayerInvoicesTable extends Table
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

        $this->setTable('player_invoices');

        $this->addBehavior('Timestamp');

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
            ->scalar('account_fname')
            ->maxLength('account_fname', 40)
            ->requirePresence('account_fname', 'create')
            ->notEmptyString('account_fname');

        $validator
            ->scalar('account_lname')
            ->maxLength('account_lname', 40)
            ->requirePresence('account_lname', 'create')
            ->notEmptyString('account_lname');

        $validator
            ->scalar('company_name')
            ->maxLength('company_name', 55)
            ->requirePresence('company_name', 'create')
            ->notEmptyString('company_name');

        $validator
            ->scalar('address1')
            ->maxLength('address1', 80)
            ->requirePresence('address1', 'create')
            ->notEmptyString('address1');

        $validator
            ->scalar('address2')
            ->maxLength('address2', 80)
            ->notEmptyString('address2');

        $validator
            ->scalar('city_municipality')
            ->maxLength('city_municipality', 60)
            ->requirePresence('city_municipality', 'create')
            ->notEmptyString('city_municipality');

        $validator
            ->scalar('zip')
            ->maxLength('zip', 7)
            ->requirePresence('zip', 'create')
            ->notEmptyString('zip');

        $validator
            ->scalar('state_province')
            ->maxLength('state_province', 40)
            ->requirePresence('state_province', 'create')
            ->notEmptyString('state_province');

        $validator
            ->scalar('country_code')
            ->maxLength('country_code', 2)
            ->requirePresence('country_code', 'create')
            ->notEmptyString('country_code');

        $validator
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email');

        $validator
            ->scalar('phone')
            ->maxLength('phone', 19)
            ->allowEmptyString('phone');

        $validator
            ->scalar('mobile')
            ->maxLength('mobile', 19)
            ->requirePresence('mobile', 'create')
            ->notEmptyString('mobile');

        $validator
            ->decimal('total_amount')
            ->requirePresence('total_amount', 'create')
            ->notEmptyString('total_amount');

        $validator
            ->decimal('tax_rate')
            ->allowEmptyString('tax_rate');

        $validator
            ->decimal('tax_due')
            ->allowEmptyString('tax_due');

        $validator
            ->decimal('total_amount_due')
            ->requirePresence('total_amount_due', 'create')
            ->notEmptyString('total_amount_due');

        $validator
            ->date('due_date')
            ->requirePresence('due_date', 'create')
            ->notEmptyDate('due_date');

        $validator
            ->scalar('currency')
            ->maxLength('currency', 3)
            ->requirePresence('currency', 'create')
            ->notEmptyString('currency');

        $validator
            ->scalar('notes')
            ->maxLength('notes', 500)
            ->allowEmptyString('notes');

        $validator
            ->scalar('timezone')
            ->maxLength('timezone', 5)
            ->requirePresence('timezone', 'create')
            ->notEmptyString('timezone');

        $validator
            ->scalar('merchat_reference')
            ->maxLength('merchat_reference', 100)
            ->allowEmptyString('merchat_reference');

        $validator
            ->integer('item_order')
            ->requirePresence('item_order', 'create')
            ->notEmptyString('item_order');

        $validator
            ->scalar('item')
            ->maxLength('item', 250)
            ->requirePresence('item', 'create')
            ->notEmptyString('item');

        $validator
            ->integer('quantity')
            ->requirePresence('quantity', 'create')
            ->notEmptyString('quantity');

        $validator
            ->decimal('amount')
            ->requirePresence('amount', 'create')
            ->notEmptyString('amount');

        $validator
            ->decimal('sub_total')
            ->requirePresence('sub_total', 'create')
            ->notEmptyString('sub_total');

        $validator
            ->scalar('status')
            ->maxLength('status', 50)
            ->allowEmptyString('status');

        $validator
            ->decimal('system_fee')
            ->allowEmptyString('system_fee');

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
        $rules->add($rules->existsIn(['player_id'], 'Players'), ['errorField' => 'player_id']);

        return $rules;
    }
}
