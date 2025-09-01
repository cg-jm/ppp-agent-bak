<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * BetArchives Model
 *
 * @property \App\Model\Table\PlayersTable&\Cake\ORM\Association\BelongsTo $Players
 * @property \App\Model\Table\AgentsTable&\Cake\ORM\Association\BelongsTo $Agents
 * @property \App\Model\Table\EventsTable&\Cake\ORM\Association\BelongsTo $Events
 * @property \App\Model\Table\FightsTable&\Cake\ORM\Association\BelongsTo $Fights
 * @property \App\Model\Table\BetsTable&\Cake\ORM\Association\BelongsTo $Bets
 *
 * @method \App\Model\Entity\BetArchive newEmptyEntity()
 * @method \App\Model\Entity\BetArchive newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\BetArchive[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\BetArchive get($primaryKey, $options = [])
 * @method \App\Model\Entity\BetArchive findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\BetArchive patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\BetArchive[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\BetArchive|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\BetArchive saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\BetArchive[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\BetArchive[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\BetArchive[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\BetArchive[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class BetArchivesTable extends Table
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

        $this->setTable('bet_archives');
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
        $this->belongsTo('Events', [
            'foreignKey' => 'event_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Fights', [
            'foreignKey' => 'fight_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Bets', [
            'foreignKey' => 'bet_id',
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
            ->scalar('fight_no')
            ->maxLength('fight_no', 20)
            ->notEmptyString('fight_no');

        $validator
            ->scalar('side')
            ->maxLength('side', 255)
            ->requirePresence('side', 'create')
            ->notEmptyString('side');

        $validator
            ->decimal('amount')
            ->requirePresence('amount', 'create')
            ->notEmptyString('amount');

        $validator
            ->decimal('winning')
            ->allowEmptyString('winning');

        $validator
            ->scalar('surplus')
            ->maxLength('surplus', 20)
            ->allowEmptyString('surplus');

        $validator
            ->decimal('pay_out')
            ->allowEmptyString('pay_out');

        $validator
            ->scalar('agent_commission')
            ->maxLength('agent_commission', 20)
            ->allowEmptyString('agent_commission');

        $validator
            ->scalar('commission_surplus')
            ->maxLength('commission_surplus', 50)
            ->allowEmptyString('commission_surplus');

        $validator
            ->scalar('rake')
            ->maxLength('rake', 20)
            ->allowEmptyString('rake');

        $validator
            ->scalar('status')
            ->maxLength('status', 30)
            ->allowEmptyString('status');

        $validator
            ->scalar('declaration')
            ->maxLength('declaration', 30)
            ->allowEmptyString('declaration');

        $validator
            ->scalar('result')
            ->maxLength('result', 20)
            ->allowEmptyString('result');

        $validator
            ->scalar('username')
            ->maxLength('username', 50)
            ->allowEmptyString('username');

        $validator
            ->dateTime('date_migrated')
            ->allowEmptyDateTime('date_migrated');

        $validator
            ->scalar('ticket_number')
            ->maxLength('ticket_number', 20)
            ->allowEmptyString('ticket_number');

        $validator
            ->scalar('wager_number')
            ->maxLength('wager_number', 20)
            ->allowEmptyString('wager_number');

        $validator
            ->allowEmptyString('has_graded');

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
        $rules->add($rules->existsIn(['player_id'], 'Players'), ['errorField' => 'player_id']);
        $rules->add($rules->existsIn(['agent_id'], 'Agents'), ['errorField' => 'agent_id']);
        $rules->add($rules->existsIn(['event_id'], 'Events'), ['errorField' => 'event_id']);
        $rules->add($rules->existsIn(['fight_id'], 'Fights'), ['errorField' => 'fight_id']);
        $rules->add($rules->existsIn(['bet_id'], 'Bets'), ['errorField' => 'bet_id']);

        return $rules;
    }
}
