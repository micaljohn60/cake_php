<?= $this->Form->create($user) ?>
<fieldset>
    <legend>Sign Up</legend>
    <?= $this->Form->control('email') ?>
    <?= $this->Form->control('password') ?>
    <?= $this->Form->control('role', ['type' => 'select', 'options' => ['admin' => 'Admin', 'assistant' => 'Assistant', 'volunteer' => 'Volunteer']]) ?>
</fieldset>
<?= $this->Form->button('Register') ?>
<?= $this->Form->end() ?>
