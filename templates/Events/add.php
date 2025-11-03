<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Event $event
 * @var \Cake\Collection\CollectionInterface|string[] $partnerOrganisations
 * @var \Cake\Collection\CollectionInterface|string[] $volunteers
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Events'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="events form content">
            <?= $this->Form->create($event) ?>
            <fieldset>
                <legend><?= __('Add Event') ?></legend>
                <?php
                    echo $this->Form->control('partner_organisation_id', ['options' => $partnerOrganisations]);
                    echo $this->Form->control('location');
                    echo $this->Form->control('host');
                    echo $this->Form->control('event_date');
                    echo $this->Form->control('event_size');
                    echo $this->Form->control('contact_full_name');
                    echo $this->Form->control('contact_email');
                    echo $this->Form->control('description');
                    echo $this->Form->control('required_equipment');
                    echo $this->Form->control('required_skills');
                    echo $this->Form->control('required_crews');
                    echo $this->Form->control('status');
                    echo $this->Form->control('volunteers._ids', ['options' => $volunteers]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
