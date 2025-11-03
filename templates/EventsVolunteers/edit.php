<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\EventsVolunteer $eventsVolunteer
 * @var string[]|\Cake\Collection\CollectionInterface $events
 * @var string[]|\Cake\Collection\CollectionInterface $volunteers
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $eventsVolunteer->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $eventsVolunteer->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Events Volunteers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="eventsVolunteers form content">
            <?= $this->Form->create($eventsVolunteer) ?>
            <fieldset>
                <legend><?= __('Edit Events Volunteer') ?></legend>
                <?php
                    echo $this->Form->control('event_id', ['options' => $events]);
                    echo $this->Form->control('volunteer_id', ['options' => $volunteers]);
                    echo $this->Form->control('role');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
