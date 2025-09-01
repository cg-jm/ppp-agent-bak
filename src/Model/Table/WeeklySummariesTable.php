<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * WeeklySummaries Model
 *
 * @method \App\Model\Entity\WeeklySummary newEmptyEntity()
 * @method \App\Model\Entity\WeeklySummary newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\WeeklySummary[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\WeeklySummary get($primaryKey, $options = [])
 * @method \App\Model\Entity\WeeklySummary findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\WeeklySummary patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\WeeklySummary[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\WeeklySummary|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\WeeklySummary saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\WeeklySummary[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\WeeklySummary[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\WeeklySummary[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\WeeklySummary[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class WeeklySummariesTable extends Table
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

        $this->setTable('weekly_summaries');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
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
            ->decimal('credit_summary')
            ->allowEmptyString('credit_summary');

        $validator
            ->decimal('payout_summary')
            ->allowEmptyString('payout_summary');

        $validator
            ->scalar('status')
            ->notEmptyString('status');

        $validator
            ->dateTime('for_reset_date')
            ->allowEmptyDateTime('for_reset_date');

        $validator
            ->dateTime('inprocess_date')
            ->allowEmptyDateTime('inprocess_date');

        $validator
            ->dateTime('completed_date')
            ->allowEmptyDateTime('completed_date');

        return $validator;
    }
}
