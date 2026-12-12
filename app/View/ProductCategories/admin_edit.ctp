<div class="productCategories form">
<?php echo $this->Form->create('ProductCategory');?>
	<fieldset>
 		<h2><?php echo __('Modifica categoria di prodotti'); ?></h2>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('parent_id', array('label' => __('&Egrave; sottocategoria di'), 'empty' => true));
		echo $this->Form->input('name', array('label' => __('Nome')));
		echo $this->Form->input('text', array('label' => __('Descrizione')));
	?>
	</fieldset>
<?php echo $this->Form->end(__('Salva'));?>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
        <li><?php echo $this->Html->link(__('Torna a categorie'), array('action' => 'index'));?></li>
	</ul>
</div>