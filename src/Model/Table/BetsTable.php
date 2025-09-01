<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Bets Model
 *
 * @property \App\Model\Table\PlayersTable&\Cake\ORM\Association\BelongsTo $Players
 * @property \App\Model\Table\EventsTable&\Cake\ORM\Association\BelongsTo $Events
 * @property \App\Model\Table\FightsTable&\Cake\ORM\Association\BelongsTo $Fights
 * @property \App\Model\Table\CreditsTable&\Cake\ORM\Association\HasMany $Credits
 *
 * @method \App\Model\Entity\Bet newEmptyEntity()
 * @method \App\Model\Entity\Bet newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Bet[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Bet get($primaryKey, $options = [])
 * @method \App\Model\Entity\Bet findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Bet patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Bet[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Bet|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Bet saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Bet[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Bet[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Bet[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Bet[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class BetsTable extends Table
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

        $this->setTable('bets');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Players', [
            'foreignKey' => 'player_id'
        ]);
        $this->belongsTo('Events', [
            'foreignKey' => 'event_id'
        ]);
        $this->belongsTo('Fights', [
            'foreignKey' => 'fight_id'
        ]);
        $this->hasMany('Credits', [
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
            ->scalar('side')
            ->maxLength('side', 20)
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
            ->decimal('rake')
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
        $rules->add($rules->existsIn(['event_id'], 'Events'), ['errorField' => 'event_id']);
        $rules->add($rules->existsIn(['fight_id'], 'Fights'), ['errorField' => 'fight_id']);

        return $rules;
    }

    public function findTotalSideBets(Query $query, array $options)
    {
        $eventId = $options[0];
        $fightId = $options[1];
        $side    = $options[2];
        $query->select([
                        'total' => $query->func()->sum('amount')
                    ])
                    ->where(['OR' => [
                                        ['event_id' => $eventId, 'fight_id' => $fightId, 'side' => $side, 'status IS' => NULL, 'result IS' => NULL],
                                        ['event_id' => $eventId, 'fight_id' => $fightId, 'side' => $side, 'status IS NOT' => 'CANCELLED BET', 'status IS NOT' => 'SWITCH ENTRY', 'result IS' => NULL]
                                    ]
                    ]);
        return $query;
    }

    public function findTotalPlayerBets(Query $query, array $options)
    {
        $eventId    = $options[0];
        $fightId    = $options[1];
        $side       = $options[2];
        $playerId   = $options[3];
        $query->select([
                        'total' => $query->func()->sum('amount')
                    ])
                    ->where(['OR' => [
                                        ['event_id' => $eventId, 'fight_id' => $fightId, 'side' => $side, 'player_id' => $playerId, 'status IS' => NULL, 'result IS' => NULL],
                                        ['event_id' => $eventId, 'fight_id' => $fightId, 'side' => $side, 'player_id' => $playerId, 'status IS NOT' => 'CANCELLED BET', 'status IS NOT' => 'SWITCH ENTRY',  'result IS' => NULL]
                                    ]
                    ]);
        return $query;
    }

    public function findTotalPlayerFinBets(Query $query, array $options)
    {
        $eventId    = $options[0];
        $side       = $options[1];
        $playerId   = $options[2];
        $query->select([
                        'total' => $query->func()->sum('amount')
                    ])
                    ->where(['event_id' => $eventId, 'side' => $side, 'player_id' => $playerId, 'result IN' => ['LOSE', 'WIN'] ]);
        return $query;
    }

    public function findCountPlayerFinBets(Query $query, array $options)
    {
        $eventId    = $options[0];
        $side       = $options[1];
        $playerId   = $options[2];
        $query->select([
                        'count' => $query->func()->count('*')
                    ])
                    ->where(['event_id' => $eventId, 'side' => $side, 'player_id' => $playerId, 'status IS NOT' => 'CANCELLED FIGHT', 'result IS NOT' => 'SWITCH ENTRY',  'result IS NOT' => NULL]);
        return $query;
    }


    
}
