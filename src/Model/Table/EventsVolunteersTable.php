<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * EventsVolunteers Model
 *
 * @property \App\Model\Table\EventsTable&\Cake\ORM\Association\BelongsTo $Events
 * @property \App\Model\Table\VolunteersTable&\Cake\ORM\Association\BelongsTo $Volunteers
 *
 * @method \App\Model\Entity\EventsVolunteer newEmptyEntity()
 * @method \App\Model\Entity\EventsVolunteer newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\EventsVolunteer> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\EventsVolunteer get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\EventsVolunteer findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\EventsVolunteer patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\EventsVolunteer> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\EventsVolunteer|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\EventsVolunteer saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\EventsVolunteer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventsVolunteer>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EventsVolunteer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventsVolunteer> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EventsVolunteer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventsVolunteer>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EventsVolunteer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EventsVolunteer> deleteManyOrFail(iterable $entities, array $options = [])
 */
class EventsVolunteersTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('events_volunteers');
        $this->setDisplayField('role');
        $this->setPrimaryKey('id');

        $this->belongsTo('Events', [
            'foreignKey' => 'event_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Volunteers', [
            'foreignKey' => 'volunteer_id',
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
            ->integer('event_id')
            ->notEmptyString('event_id');

        $validator
            ->integer('volunteer_id')
            ->notEmptyString('volunteer_id');

        $validator
            ->scalar('role')
            ->maxLength('role', 255)
            ->requirePresence('role', 'create')
            ->notEmptyString('role');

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
        $rules->add($rules->existsIn(['volunteer_id'], 'Volunteers'), ['errorField' => 'volunteer_id']);

        return $rules;
    }
}
