<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * EventsVolunteer Entity
 *
 * @property int $id
 * @property int $event_id
 * @property int $volunteer_id
 * @property string $role
 *
 * @property \App\Model\Entity\Event $event
 * @property \App\Model\Entity\Volunteer $volunteer
 */
class EventsVolunteer extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'event_id' => true,
        'volunteer_id' => true,
        'role' => true,
        'event' => true,
        'volunteer' => true,
    ];
}
