<div class="users view">
    <h2>
        <?php echo __('Benvenuto'); echo $user['User']['fullname']; ?>!
        <?php echo __('Imposta la tua password'); ?>
    </h2>

    <?php echo $this->Form->create('User', array('url' => array('action' => 'password_reset', $user['User']['hash']))); ?>
    <?php echo $this->Form->input('password', array('label' => __('Nuova password'))); ?>
    <?php echo $this->Form->input('password2', array('label' => __('Ripeti la password'), 'type' => 'password')); ?>
    <?php echo $this->Form->end('Invia'); ?>
</div>