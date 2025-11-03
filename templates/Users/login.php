<?= $this->Form->create() ?>
<fieldset>
    <legend>Login</legend>
    <?= $this->Form->control('email') ?>
    <?= $this->Form->control('password') ?>
</fieldset>
<?= $this->Form->button('Login') ?>
<?= $this->Form->end() ?>
