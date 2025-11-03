<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\PartnerOrganisation $partnerOrganisation
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Partner Organisation'), ['action' => 'edit', $partnerOrganisation->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Partner Organisation'), ['action' => 'delete', $partnerOrganisation->id], ['confirm' => __('Are you sure you want to delete # {0}?', $partnerOrganisation->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Partner Organisations'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Partner Organisation'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="partnerOrganisations view content">
            <h3><?= h($partnerOrganisation->business_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Business Name') ?></th>
                    <td><?= h($partnerOrganisation->business_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Contact Full Name') ?></th>
                    <td><?= h($partnerOrganisation->contact_full_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Contact Email') ?></th>
                    <td><?= h($partnerOrganisation->contact_email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Contact Phone') ?></th>
                    <td><?= h($partnerOrganisation->contact_phone) ?></td>
                </tr>
                <tr>
                    <th><?= __('Industry') ?></th>
                    <td><?= h($partnerOrganisation->industry) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($partnerOrganisation->id) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Business Address') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($partnerOrganisation->business_address)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Help With') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($partnerOrganisation->help_with)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Events') ?></h4>
                <?php if (!empty($partnerOrganisation->events)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Partner Organisation Id') ?></th>
                            <th><?= __('Location') ?></th>
                            <th><?= __('Host') ?></th>
                            <th><?= __('Event Date') ?></th>
                            <th><?= __('Event Size') ?></th>
                            <th><?= __('Contact Full Name') ?></th>
                            <th><?= __('Contact Email') ?></th>
                            <th><?= __('Description') ?></th>
                            <th><?= __('Required Equipment') ?></th>
                            <th><?= __('Required Skills') ?></th>
                            <th><?= __('Required Crews') ?></th>
                            <th><?= __('Status') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($partnerOrganisation->events as $event) : ?>
                        <tr>
                            <td><?= h($event->id) ?></td>
                            <td><?= h($event->partner_organisation_id) ?></td>
                            <td><?= h($event->location) ?></td>
                            <td><?= h($event->host) ?></td>
                            <td><?= h($event->event_date) ?></td>
                            <td><?= h($event->event_size) ?></td>
                            <td><?= h($event->contact_full_name) ?></td>
                            <td><?= h($event->contact_email) ?></td>
                            <td><?= h($event->description) ?></td>
                            <td><?= h($event->required_equipment) ?></td>
                            <td><?= h($event->required_skills) ?></td>
                            <td><?= h($event->required_crews) ?></td>
                            <td><?= h($event->status) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Events', 'action' => 'view', $event->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Events', 'action' => 'edit', $event->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Events', 'action' => 'delete', $event->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $event->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>