<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Volunteer $volunteer
 * @var \Cake\Collection\CollectionInterface|string[] $events
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Volunteers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="volunteers form content">
            <!-- Enable file uploads with 'type' => 'file' -->
            <?= $this->Form->create($volunteer, ['type' => 'file']) ?>
            <fieldset>
                <legend><?= __('Add Volunteer') ?></legend>
                <?php
                    echo $this->Form->control('first_name');
                    echo $this->Form->control('last_name');
                    echo $this->Form->control('contact_number');
                    echo $this->Form->control('email');

                    // File upload inputs
                    echo $this->Form->control('documents', [
                        'type' => 'file',
                        'label' => 'Upload Documents (PDF)'
                    ]);
                    echo $this->Form->control('profile_picture', [
                        'type' => 'file',
                        'label' => 'Upload Profile Picture'
                    ]);

                    echo $this->Form->control('skills');
                    echo $this->Form->control('availability');
                    echo $this->Form->control('self_intro');
                    echo $this->Form->control('date_submitted');

                    // // Many-to-many events
                    // echo $this->Form->control('events._ids', [
                    //     'type' => 'select',
                    //     'multiple' => 'checkbox',
                    //     'options' => $events,
                    //     'label' => 'Associated Events'
                    // ]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
