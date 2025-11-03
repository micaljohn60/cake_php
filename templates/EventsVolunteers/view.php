<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\EventsVolunteer $eventsVolunteer
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Events Volunteer'), ['action' => 'edit', $eventsVolunteer->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Events Volunteer'), ['action' => 'delete', $eventsVolunteer->id], ['confirm' => __('Are you sure you want to delete # {0}?', $eventsVolunteer->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Events Volunteers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Events Volunteer'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="eventsVolunteers view content">
            <h3><?= h($eventsVolunteer->role) ?></h3>
            <table>
                <tr>
                    <th><?= __('Event') ?></th>
                    <td><?= $eventsVolunteer->hasValue('event') ? $this->Html->link($eventsVolunteer->event->location, ['controller' => 'Events', 'action' => 'view', $eventsVolunteer->event->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Volunteer') ?></th>
                    <td><?= $eventsVolunteer->hasValue('volunteer') ? $this->Html->link($eventsVolunteer->volunteer->first_name, ['controller' => 'Volunteers', 'action' => 'view', $eventsVolunteer->volunteer->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Role') ?></th>
                    <td><?= h($eventsVolunteer->role) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($eventsVolunteer->id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>