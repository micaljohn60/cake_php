<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PartnerOrganisation Entity
 *
 * @property int $id
 * @property string $business_name
 * @property string $business_address
 * @property string $contact_full_name
 * @property string $contact_email
 * @property string $contact_phone
 * @property string $industry
 * @property string $help_with
 *
 * @property \App\Model\Entity\Event[] $events
 */
class PartnerOrganisation extends Entity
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
        'business_name' => true,
        'business_address' => true,
        'contact_full_name' => true,
        'contact_email' => true,
        'contact_phone' => true,
        'industry' => true,
        'help_with' => true,
        'events' => true,
    ];
}
