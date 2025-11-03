<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Event $event
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Event'), ['action' => 'edit', $event->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Event'), ['action' => 'delete', $event->id], ['confirm' => __('Are you sure you want to delete # {0}?', $event->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Events'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Event'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="events view content">
            <h3><?= h($event->location) ?></h3>
            <table>
                <tr>
                    <th><?= __('Partner Organisation') ?></th>
                    <td><?= $event->hasValue('partner_organisation') ? $this->Html->link($event->partner_organisation->business_name, ['controller' => 'PartnerOrganisations', 'action' => 'view', $event->partner_organisation->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Location') ?></th>
                    <td><?= h($event->location) ?></td>
                </tr>
                <tr>
                    <th><?= __('Host') ?></th>
                    <td><?= h($event->host) ?></td>
                </tr>
                <tr>
                    <th><?= __('Contact Full Name') ?></th>
                    <td><?= h($event->contact_full_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Contact Email') ?></th>
                    <td><?= h($event->contact_email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($event->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($event->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Event Size') ?></th>
                    <td><?= $this->Number->format($event->event_size) ?></td>
                </tr>
                <tr>
                    <th><?= __('Required Crews') ?></th>
                    <td><?= $this->Number->format($event->required_crews) ?></td>
                </tr>
                <tr>
                    <th><?= __('Event Date') ?></th>
                    <td><?= h($event->event_date) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Description') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($event->description)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Required Equipment') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($event->required_equipment)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Required Skills') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($event->required_skills)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Volunteers') ?></h4>
                <?php if (!empty($event->volunteers)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('First Name') ?></th>
                            <th><?= __('Last Name') ?></th>
                            <th><?= __('Contact Number') ?></th>
                            <th><?= __('Email') ?></th>
                            <th><?= __('Documents') ?></th>
                            <th><?= __('Profile Picture') ?></th>
                            <th><?= __('Skills') ?></th>
                            <th><?= __('Availability') ?></th>
                            <th><?= __('Self Intro') ?></th>
                            <th><?= __('Date Submitted') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($event->volunteers as $volunteer) : ?>
                        <tr>
                            <td><?= h($volunteer->id) ?></td>
                            <td><?= h($volunteer->first_name) ?></td>
                            <td><?= h($volunteer->last_name) ?></td>
                            <td><?= h($volunteer->contact_number) ?></td>
                            <td><?= h($volunteer->email) ?></td>
                            <td><?= h($volunteer->documents) ?></td>
                            <td><?= h($volunteer->profile_picture) ?></td>
                            <td><?= h($volunteer->skills) ?></td>
                            <td><?= h($volunteer->availability) ?></td>
                            <td><?= h($volunteer->self_intro) ?></td>
                            <td><?= h($volunteer->date_submitted) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Volunteers', 'action' => 'view', $volunteer->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Volunteers', 'action' => 'edit', $volunteer->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Volunteers', 'action' => 'delete', $volunteer->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $volunteer->id),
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