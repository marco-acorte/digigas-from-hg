<div class="orderedProducts form">
<?php echo $this->Form->create('OrderedProduct');?>
	<fieldset>
 		<legend><?php printf(__('Admin Add %s'), __('Ordered Product')); ?></legend>
	<?php
		echo $this->Form->input('user_id');
		echo $this->Form->input('seller_id');
		echo $this->Form->input('product_id');
		echo $this->Form->input('hamper_id');
		echo $this->Form->input('quantity');
		echo $this->Form->input('value');
		echo $this->Form->input('paid');
		echo $this->Form->input('retired');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Submit'));?>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(sprintf(__('List %s'), __('Ordered Products')), array('action' => 'index'));?></li>
		<li><?php echo $this->Html->link(sprintf(__('List %s'), __('Users')), array('controller' => 'users', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(sprintf(__('New %s'), __('User')), array('controller' => 'users', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(sprintf(__('List %s'), __('Products')), array('controller' => 'products', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(sprintf(__('New %s'), __('Product')), array('controller' => 'products', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(sprintf(__('List %s'), __('Hampers')), array('controller' => 'hampers', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(sprintf(__('New %s'), __('Hamper')), array('controller' => 'hampers', 'action' => 'add')); ?> </li>
	</ul>
</div>