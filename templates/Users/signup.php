<h1>Register</h1>

<div class="users form content">
    <?= $this->Form->create($user) ?>
    <fieldset>
        <legend><?= __('Create your account') ?></legend>
        <?= $this->Form->control('username', ['label' => 'Username']) ?>
        <?= $this->Form->control('email', ['label' => 'Email']) ?>
        <?= $this->Form->control('password', ['type' => 'password', 'label' => 'Password']) ?>
        <?= $this->Form->control('confirm_password', ['type' => 'password', 'label' => 'Confirm Password']) ?>
    </fieldset>
    <?= $this->Form->button(__('Register')) ?>
    <?= $this->Form->end() ?>
</div>
