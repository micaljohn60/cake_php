<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\EventsVolunteer> $eventsVolunteers
 */
?>
<div class="eventsVolunteers index content">
    <?= $this->Html->link(__('New Events Volunteer'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Events Volunteers') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('event_id') ?></th>
                    <th><?= $this->Paginator->sort('volunteer_id') ?></th>
                    <th><?= $this->Paginator->sort('role') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($eventsVolunteers as $eventsVolunteer): ?>
                <tr>
                    <td><?= $this->Number->format($eventsVolunteer->id) ?></td>
                    <td><?= $eventsVolunteer->hasValue('event') ? $this->Html->link($eventsVolunteer->event->location, ['controller' => 'Events', 'action' => 'view', $eventsVolunteer->event->id]) : '' ?></td>
                    <td><?= $eventsVolunteer->hasValue('volunteer') ? $this->Html->link($eventsVolunteer->volunteer->first_name, ['controller' => 'Volunteers', 'action' => 'view', $eventsVolunteer->volunteer->id]) : '' ?></td>
                    <td><?= h($eventsVolunteer->role) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $eventsVolunteer->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $eventsVolunteer->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $eventsVolunteer->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $eventsVolunteer->id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>