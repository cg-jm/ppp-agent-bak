<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Events Model
 *
 * @property \App\Model\Table\ArenasTable&\Cake\ORM\Association\BelongsTo $Arenas
 * @property \App\Model\Table\MediaServersTable&\Cake\ORM\Association\BelongsTo $MediaServers
 * @property \App\Model\Table\BetsTable&\Cake\ORM\Association\HasMany $Bets
 * @property \App\Model\Table\CreditsTable&\Cake\ORM\Association\HasMany $Credits
 * @property \App\Model\Table\FightsTable&\Cake\ORM\Association\HasMany $Fights
 *
 * @method \App\Model\Entity\Event newEmptyEntity()
 * @method \App\Model\Entity\Event newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Event[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Event get($primaryKey, $options = [])
 * @method \App\Model\Entity\Event findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Event patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Event[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Event|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Event saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Event[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Event[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Event[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Event[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class EventsTable extends Table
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

        $this->setTable('events');
        $this->setDisplayField('full');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Arenas', [
            'foreignKey' => 'arena_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('MediaServers', [
            'foreignKey' => 'media_server_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('Bets', [
            'foreignKey' => 'event_id',
        ]);
        $this->hasMany('Credits', [
            'foreignKey' => 'event_id',
        ]);
        $this->hasMany('Fights', [
            'foreignKey' => 'event_id',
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
            ->scalar('name')
            ->maxLength('name', 200)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->date('date')
            ->requirePresence('date', 'create')
            ->notEmptyDate('date');

        $validator
            ->time('time')
            ->requirePresence('time', 'create')
            ->notEmptyTime('time');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->requirePresence('status', 'create')
            ->notEmptyString('status');

        $validator
            ->decimal('minimum_bet')
            ->allowEmptyString('minimum_bet');

        $validator
            ->decimal('minimum_load')
            ->allowEmptyString('minimum_load');

        $validator
            ->scalar('banner_message')
            ->maxLength('banner_message', 4294967295)
            ->allowEmptyString('banner_message');

        $validator
            ->decimal('total_rake')
            ->allowEmptyString('total_rake');

        $validator
            ->decimal('total_surplus')
            ->allowEmptyString('total_surplus');

        $validator
            ->decimal('total_commission')
            ->allowEmptyString('total_commission');

        $validator
            ->decimal('net_rake')
            ->allowEmptyString('net_rake');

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
        $rules->add($rules->existsIn(['arena_id'], 'Arenas'), ['errorField' => 'arena_id']);
        $rules->add($rules->existsIn(['media_server_id'], 'MediaServers'), ['errorField' => 'media_server_id']);

        return $rules;
    }
}
