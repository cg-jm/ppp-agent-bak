<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * WeeklySettlements Model
 *
 * @property \App\Model\Table\PlayersTable&\Cake\ORM\Association\BelongsTo $Players
 * @property \App\Model\Table\AgentsTable&\Cake\ORM\Association\BelongsTo $Agents
 *
 * @method \App\Model\Entity\WeeklySettlement newEmptyEntity()
 * @method \App\Model\Entity\WeeklySettlement newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\WeeklySettlement[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\WeeklySettlement get($primaryKey, $options = [])
 * @method \App\Model\Entity\WeeklySettlement findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\WeeklySettlement patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\WeeklySettlement[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\WeeklySettlement|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\WeeklySettlement saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\WeeklySettlement[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\WeeklySettlement[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\WeeklySettlement[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\WeeklySettlement[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class WeeklySettlementsTable extends Table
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

        $this->setTable('weekly_settlements');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Players', [
            'foreignKey' => 'player_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Agents', [
            'foreignKey' => 'agent_id',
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
            ->integer('week_no')
            ->requirePresence('week_no', 'create')
            ->notEmptyString('week_no');

        $validator
            ->integer('week_year')
            ->requirePresence('week_year', 'create')
            ->notEmptyString('week_year');

        $validator
            ->decimal('advance_load_total')
            ->allowEmptyString('advance_load_total');

        $validator
            ->decimal('total_player_wallet')
            ->allowEmptyString('total_player_wallet');

        $validator
            ->decimal('final_advance_load')
            ->allowEmptyString('final_advance_load');

        $validator
            ->decimal('payout_total')
            ->allowEmptyString('payout_total');

        $validator
            ->decimal('payment_to_advance_load')
            ->allowEmptyString('payment_to_advance_load');

        $validator
            ->scalar('notes')
            ->maxLength('notes', 16777215)
            ->allowEmptyString('notes');

        $validator
            ->scalar('status')
            ->notEmptyString('status');

        $validator
            ->dateTime('unsettled_date')
            ->allowEmptyDateTime('unsettled_date');

        $validator
            ->dateTime('settled_date')
            ->allowEmptyDateTime('settled_date');

        $validator
            ->scalar('events')
            ->maxLength('events', 16777215)
            ->allowEmptyString('events');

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
        $rules->add($rules->existsIn(['agent_id'], 'Agents'), ['errorField' => 'agent_id']);

        return $rules;
    }
}
