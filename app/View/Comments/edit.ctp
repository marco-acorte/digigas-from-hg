<div class="comments form">
<?php echo $this->Form->create('Comment');?>
	<fieldset>
 		<h2><?php echo __('Modifica commento') ?></h2>
	<?php
		echo $this->Form->input('id');
		if(!empty($this->request->data['Comment']['title'])) {
			echo $this->Form->input('title', array('label' => 'Titolo'));
		}
		echo $this->Form->input('text', array('label' => 'Testo'));
	?>
	</fieldset>
<?php echo $this->Form->end(__('Salva'));?>
</div>
<div class="actions">
	<h3><?php echo __('Azioni'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('<< indietro'), $referer);?></li>
	</ul>
</div>