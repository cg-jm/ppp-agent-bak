<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Fights Model
 *
 * @property \App\Model\Table\EventsTable&\Cake\ORM\Association\BelongsTo $Events
 * @property \App\Model\Table\BetsTable&\Cake\ORM\Association\HasMany $Bets
 *
 * @method \App\Model\Entity\Fight newEmptyEntity()
 * @method \App\Model\Entity\Fight newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Fight[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Fight get($primaryKey, $options = [])
 * @method \App\Model\Entity\Fight findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Fight patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Fight[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Fight|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Fight saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Fight[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Fight[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Fight[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Fight[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FightsTable extends Table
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

        $this->setTable('fights');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Events', [
            'foreignKey' => 'event_id',
        ]);
        $this->hasMany('Bets', [
            'foreignKey' => 'fight_id',
        ]);
    }

    // public static function defaultConnectionName(): string {
    //     return 'dbMain';
    // } 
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
            ->scalar('no')
            ->requirePresence('no', 'create')
            ->notEmptyString('no');

        $validator
            ->scalar('ticket_no')
            ->maxLength('ticket_no', 15)
            ->requirePresence('ticket_no', 'create')
            ->notEmptyString('ticket_no')
            ->add('ticket_no', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('fight_start')
            ->maxLength('fight_start', 20)
            ->allowEmptyString('fight_start');

        $validator
            ->scalar('fight_end')
            ->maxLength('fight_end', 20)
            ->allowEmptyString('fight_end');

        $validator
            ->scalar('winner')
            ->maxLength('winner', 30)
            ->allowEmptyString('winner');

        $validator
            ->decimal('total_meron')
            ->allowEmptyString('total_meron');

        $validator
            ->decimal('total_wala')
            ->allowEmptyString('total_wala');

        $validator
            ->scalar('meron_odds')
            ->maxLength('meron_odds', 20)
            ->allowEmptyString('meron_odds');

        $validator
            ->scalar('wala_odds')
            ->maxLength('wala_odds', 20)
            ->allowEmptyString('wala_odds');

        $validator
            ->scalar('meron_entry_name')
            ->maxLength('meron_entry_name', 50)
            ->allowEmptyString('meron_entry_name');

        $validator
            ->scalar('wala_entry_name')
            ->maxLength('wala_entry_name', 50)
            ->allowEmptyString('wala_entry_name');

        $validator
            ->decimal('total_bet_rake')
            ->allowEmptyString('total_bet_rake');

        $validator
            ->decimal('total_bet_surplus')
            ->allowEmptyString('total_bet_surplus');

        $validator
            ->decimal('total_agent_commission')
            ->allowEmptyString('total_agent_commission');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->requirePresence('status', 'create')
            ->notEmptyString('status');

        $validator
            ->scalar('betting_status')
            ->maxLength('betting_status', 20)
            ->notEmptyString('betting_status');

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
        $rules->add($rules->isUnique(['ticket_no']), ['errorField' => 'ticket_no']);
        $rules->add($rules->existsIn(['event_id'], 'Events'), ['errorField' => 'event_id']);

        return $rules;
    }
}
