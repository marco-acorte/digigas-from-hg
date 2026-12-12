<div class="newsletterMessages form">
    <?php echo $this->Form->create('NewsletterMessage');?>
    <fieldset>
        <h2><?php echo __('Invia un messaggio newsletter'); ?></h2>
        <h3 class="expander"><?php echo __('Componi email'); ?></h3>
        <div class="accordion">
        <?php
        echo $this->Form->input('usergroup_id', array('empty' => true,'label' => __('Invia a questo gruppo di destinatari')));
        echo $this->Form->input('title', array('label' => __('Titolo')));
        echo $this->Form->input('text', array('label' => __('Testo')));
        ?>
        </div>

        <h3 class="expander"><?php echo __('Altro'); ?></h3>
        <div class="accordion">
        <?php
        echo $this->Form->input('reply_to', array('label' => __('Indirizzo a cui rispondere')));
        ?>
        </div>
    </fieldset>
    <?php echo $this->Form->end(__('Invia'));?>
</div>
<div class="actions">
    <h3><?php echo __('Actions'); ?></h3>
    <ul>
        <li><?php echo $this->Html->link(__('<< indietro'), array('action' => 'index'));?></li>
      </ul>
</div>