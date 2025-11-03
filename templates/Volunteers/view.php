<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Volunteer $volunteer
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Volunteer'), ['action' => 'edit', $volunteer->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Volunteer'), ['action' => 'delete', $volunteer->id], ['confirm' => __('Are you sure you want to delete # {0}?', $volunteer->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Volunteers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Volunteer'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="volunteers view content">
            <h3><?= h($volunteer->first_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('First Name') ?></th>
                    <td><?= h($volunteer->first_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Last Name') ?></th>
                    <td><?= h($volunteer->last_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Contact Number') ?></th>
                    <td><?= h($volunteer->contact_number) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($volunteer->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Documents') ?></th>
                    <td><?= h($volunteer->documents) ?></td>
                </tr>
                <tr>
                    <th><?= __('Profile Picture') ?></th>
                    <td><?= h($volunteer->profile_picture) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($volunteer->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Date Submitted') ?></th>
                    <td><?= h($volunteer->date_submitted) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Skills') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($volunteer->skills)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Availability') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($volunteer->availability)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Self Intro') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($volunteer->self_intro)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Events') ?></h4>
                <?php if (!empty($volunteer->events)) : ?>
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
                        <?php foreach ($volunteer->events as $event) : ?>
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
            <div class="related">
                <h4><?= __('Related Users') ?></h4>
                <?php if (!empty($volunteer->users)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Username') ?></th>
                            <th><?= __('Password') ?></th>
                            <th><?= __('Role') ?></th>
                            <th><?= __('Volunteer Id') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($volunteer->users as $user) : ?>
                        <tr>
                            <td><?= h($user->id) ?></td>
                            <td><?= h($user->username) ?></td>
                            <td><?= h($user->password) ?></td>
                            <td><?= h($user->role) ?></td>
                            <td><?= h($user->volunteer_id) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Users', 'action' => 'view', $user->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Users', 'action' => 'edit', $user->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Users', 'action' => 'delete', $user->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $user->id),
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