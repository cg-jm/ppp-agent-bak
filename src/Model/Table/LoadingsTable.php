<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Loadings Model
 *
 * @property \App\Model\Table\PlayersTable&\Cake\ORM\Association\BelongsTo $Players
 * @property \App\Model\Table\CryptoTransactionsTable&\Cake\ORM\Association\BelongsTo $CryptoTransactions
 * @property \App\Model\Table\CreditsTable&\Cake\ORM\Association\HasMany $Credits
 *
 * @method \App\Model\Entity\Loading newEmptyEntity()
 * @method \App\Model\Entity\Loading newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Loading[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Loading get($primaryKey, $options = [])
 * @method \App\Model\Entity\Loading findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Loading patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Loading[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Loading|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Loading saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Loading[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Loading[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Loading[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Loading[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LoadingsTable extends Table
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

        $this->setTable('loadings');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Players', [
            'foreignKey' => 'player_id'
        ]);
        // $this->belongsTo('CryptoTransactions', [
        //     'foreignKey' => 'crypto_transaction_id',
        // ]);
        $this->hasMany('Credits', [
            'foreignKey' => 'loading_id',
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
            ->decimal('amount')
            ->requirePresence('amount', 'create')
            ->notEmptyString('amount');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->requirePresence('status', 'create')
            ->notEmptyString('status');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->scalar('data')
            ->allowEmptyString('data');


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
        //$rules->add($rules->existsIn(['crypto_transaction_id'], 'CryptoTransactions'), ['errorField' => 'crypto_transaction_id']);

        return $rules;
    }
}
