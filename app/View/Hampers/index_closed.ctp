<div class="hampers index">
	<h2><?php echo __('Nessun paniere disponibile');?></h2>
    <?php echo __('Spiacente, in questo momento non c\'è nessun paniere disponibile.'); ?>

	<br/><br/>
	<?php echo $this->element('forum/last_messages'); ?>
</div>

<div class="actions">
    <?php echo $this->element('user_order', array('userOrder' => $userOrder)); ?>
    <ul>
        <li><?php echo $this->Html->link(__('Vai alla tua pagina ordini'), array('controller' => 'ordered_products', 'action' => 'index')); ?></li>
        <li><?php echo $this->Html->link(__('Mandami un promemoria'), array('controller' => 'ordered_products', 'action' => 'send_me_orders_email')); ?></li>
    </ul>	
</div>