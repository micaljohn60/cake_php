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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $partnerOrganisation->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $partnerOrganisation->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Partner Organisations'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="partnerOrganisations form content">
            <?= $this->Form->create($partnerOrganisation) ?>
            <fieldset>
                <legend><?= __('Edit Partner Organisation') ?></legend>
                <?php
                    echo $this->Form->control('business_name');
                    echo $this->Form->control('business_address');
                    echo $this->Form->control('contact_full_name');
                    echo $this->Form->control('contact_email');
                    echo $this->Form->control('contact_phone');
                    echo $this->Form->control('industry');
                    echo $this->Form->control('help_with');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
