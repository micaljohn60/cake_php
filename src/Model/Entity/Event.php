<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Event Entity
 *
 * @property int $id
 * @property int $partner_organisation_id
 * @property string $location
 * @property string $host
 * @property \Cake\I18n\Date $event_date
 * @property int $event_size
 * @property string $contact_full_name
 * @property string $contact_email
 * @property string $description
 * @property string $required_equipment
 * @property string $required_skills
 * @property int $required_crews
 * @property string $status
 *
 * @property \App\Model\Entity\PartnerOrganisation $partner_organisation
 * @property \App\Model\Entity\Volunteer[] $volunteers
 */
class Event extends Entity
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
        'partner_organisation_id' => true,
        'location' => true,
        'host' => true,
        'event_date' => true,
        'event_size' => true,
        'contact_full_name' => true,
        'contact_email' => true,
        'description' => true,
        'required_equipment' => true,
        'required_skills' => true,
        'required_crews' => true,
        'status' => true,
        'partner_organisation' => true,
        'volunteers' => true,
    ];
}
