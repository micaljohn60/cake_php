<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Volunteer Entity
 *
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string $contact_number
 * @property string $email
 * @property string $documents
 * @property string $profile_picture
 * @property string $skills
 * @property string $availability
 * @property string $self_intro
 * @property \Cake\I18n\DateTime $date_submitted
 *
 * @property \App\Model\Entity\User[] $users
 * @property \App\Model\Entity\Event[] $events
 */
class Volunteer extends Entity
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
        'first_name' => true,
        'last_name' => true,
        'contact_number' => true,
        'email' => true,
        'documents' => true,
        'profile_picture' => true,
        'skills' => true,
        'availability' => true,
        'self_intro' => true,
        'date_submitted' => true,
        'users' => true,
        'events' => true,
    ];
}
