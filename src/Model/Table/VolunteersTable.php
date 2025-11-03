<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Volunteers Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\HasMany $Users
 * @property \App\Model\Table\EventsTable&\Cake\ORM\Association\BelongsToMany $Events
 *
 * @method \App\Model\Entity\Volunteer newEmptyEntity()
 * @method \App\Model\Entity\Volunteer newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Volunteer> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Volunteer get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Volunteer findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Volunteer patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Volunteer> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Volunteer|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Volunteer saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Volunteer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Volunteer>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Volunteer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Volunteer> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Volunteer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Volunteer>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Volunteer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Volunteer> deleteManyOrFail(iterable $entities, array $options = [])
 */
class VolunteersTable extends Table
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

        $this->setTable('volunteers');
        $this->setDisplayField('first_name');
        $this->setPrimaryKey('id');

        $this->hasMany('Users', [
            'foreignKey' => 'volunteer_id',
        ]);
        $this->belongsToMany('Events', [
            'foreignKey' => 'volunteer_id',
            'targetForeignKey' => 'event_id',
            'joinTable' => 'events_volunteers',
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
            ->scalar('first_name')
            ->maxLength('first_name', 255)
            ->requirePresence('first_name', 'create')
            ->notEmptyString('first_name');

        $validator
            ->scalar('last_name')
            ->maxLength('last_name', 255)
            ->requirePresence('last_name', 'create')
            ->notEmptyString('last_name');

        $validator
            ->scalar('contact_number')
            ->maxLength('contact_number', 255)
            ->requirePresence('contact_number', 'create')
            ->notEmptyString('contact_number');

        $validator
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email');

        $validator
            ->scalar('documents')
            ->maxLength('documents', 255)
            ->requirePresence('documents', 'create')
            ->notEmptyString('documents');

        $validator
            ->scalar('profile_picture')
            ->maxLength('profile_picture', 255)
            ->requirePresence('profile_picture', 'create')
            ->notEmptyString('profile_picture');

        $validator
            ->scalar('skills')
            ->requirePresence('skills', 'create')
            ->notEmptyString('skills');

        $validator
            ->scalar('availability')
            ->requirePresence('availability', 'create')
            ->notEmptyString('availability');

        $validator
            ->scalar('self_intro')
            ->requirePresence('self_intro', 'create')
            ->notEmptyString('self_intro');

        $validator
            ->dateTime('date_submitted')
            ->requirePresence('date_submitted', 'create')
            ->notEmptyDateTime('date_submitted');

        return $validator;
    }
}
