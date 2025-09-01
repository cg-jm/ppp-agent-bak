<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ApiAccounts Model
 *
 * @property \App\Model\Table\AgentsTable&\Cake\ORM\Association\BelongsTo $Agents
 * @property \App\Model\Table\AppsTable&\Cake\ORM\Association\BelongsTo $Apps
 *
 * @method \App\Model\Entity\ApiAccount newEmptyEntity()
 * @method \App\Model\Entity\ApiAccount newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\ApiAccount[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ApiAccount get($primaryKey, $options = [])
 * @method \App\Model\Entity\ApiAccount findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\ApiAccount patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ApiAccount[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ApiAccount|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ApiAccount saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ApiAccount[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\ApiAccount[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\ApiAccount[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\ApiAccount[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ApiAccountsTable extends Table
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

        $this->setTable('api_accounts');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Agents', [
            'foreignKey' => 'agent_id',
        ]);
        $this->belongsTo('Apps', [
            'foreignKey' => 'app_id',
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
            ->scalar('name')
            ->maxLength('name', 50)
            ->allowEmptyString('name');

        $validator
            ->scalar('key')
            ->maxLength('key', 200)
            ->allowEmptyString('key');

        $validator
            ->scalar('authorization')
            ->maxLength('authorization', 200)
            ->allowEmptyString('authorization');

        $validator
            ->scalar('secret')
            ->maxLength('secret', 200)
            ->allowEmptyString('secret');

        $validator
            ->scalar('return_url')
            ->maxLength('return_url', 300)
            ->allowEmptyString('return_url');

        $validator
            ->scalar('status')
            ->maxLength('status', 8)
            ->allowEmptyString('status');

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
        $rules->add($rules->existsIn(['agent_id'], 'Agents'), ['errorField' => 'agent_id']);
        $rules->add($rules->existsIn(['app_id'], 'Apps'), ['errorField' => 'app_id']);

        return $rules;
    }
}
