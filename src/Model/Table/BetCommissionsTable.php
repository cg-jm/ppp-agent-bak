<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * BetCommissions Model
 *
 * @property \App\Model\Table\EventsTable&\Cake\ORM\Association\BelongsTo $Events
 * @property \App\Model\Table\ArenasTable&\Cake\ORM\Association\BelongsTo $Arenas
 * @property \App\Model\Table\PlayersTable&\Cake\ORM\Association\BelongsTo $Players
 * @property \App\Model\Table\SubAgentsTable&\Cake\ORM\Association\BelongsTo $SubAgents
 * @property \App\Model\Table\AgentsTable&\Cake\ORM\Association\BelongsTo $Agents
 * @property \App\Model\Table\MasterAgentsTable&\Cake\ORM\Association\BelongsTo $MasterAgents
 *
 * @method \App\Model\Entity\BetCommission newEmptyEntity()
 * @method \App\Model\Entity\BetCommission newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\BetCommission[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\BetCommission get($primaryKey, $options = [])
 * @method \App\Model\Entity\BetCommission findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\BetCommission patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\BetCommission[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\BetCommission|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\BetCommission saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\BetCommission[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\BetCommission[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\BetCommission[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\BetCommission[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class BetCommissionsTable extends Table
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

        $this->setTable('bet_commissions');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Events', [
            'foreignKey' => 'event_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Arenas', [
            'foreignKey' => 'arena_id',
        ]);
        $this->belongsTo('Players', [
            'foreignKey' => 'player_id'
        ]);
        $this->belongsTo('Agents', [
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
            ->allowEmptyString('id', null, 'create');

        $validator
            ->scalar('event_name')
            ->maxLength('event_name', 150)
            ->allowEmptyString('event_name');

        $validator
            ->date('event_date')
            ->allowEmptyDate('event_date');

        $validator
            ->time('event_time')
            ->allowEmptyTime('event_time');

        $validator
            ->scalar('arena_name')
            ->maxLength('arena_name', 100)
            ->allowEmptyString('arena_name');

        $validator
            ->decimal('sub_agent_commission')
            ->allowEmptyString('sub_agent_commission');

        $validator
            ->decimal('agent_commission')
            ->allowEmptyString('agent_commission');

        $validator
            ->decimal('master_agent_commission')
            ->allowEmptyString('master_agent_commission');

        $validator
            ->decimal('total_meron')
            ->allowEmptyString('total_meron');

        $validator
            ->decimal('total_wala')
            ->allowEmptyString('total_wala');

        $validator
            ->decimal('total_bets')
            ->notEmptyString('total_bets');

        $validator
            ->decimal('total_commission')
            ->notEmptyString('total_commission');

        $validator
            ->integer('meron_count')
            ->allowEmptyString('meron_count');

        $validator
            ->integer('wala_count')
            ->allowEmptyString('wala_count');

        $validator
            ->integer('total_bet_count')
            ->notEmptyString('total_bet_count');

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
        $rules->add($rules->existsIn(['event_id'], 'Events'), ['errorField' => 'event_id']);
        $rules->add($rules->existsIn(['arena_id'], 'Arenas'), ['errorField' => 'arena_id']);
        $rules->add($rules->existsIn(['player_id'], 'Players'), ['errorField' => 'player_id']);

        return $rules;
    }
}
