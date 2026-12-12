<div class="news form">
<h2>Modifica news</h2>
<?php echo $this->Form->create('News', array('enctype'=>'multipart/form-data'));?>
	<fieldset>
	<h3 class="expander">Contenuto</h3>
	<div class="accordion">
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('newscategory_id', array('label'=>'Categoria'));
		echo $this->Form->input('title', array('label'=>'Titolo'));
		echo $this->Form->input('summary', array('label'=>'Abstract'));
		echo $this->Form->input('text', array('label'=>'Testo'));
	?>
	</div>

<h3 class="expander">Altro</h3>	
<div class="accordion">
<?php
		echo $this->Form->input('active', array('label'=>'Attiva', 'checked'=>'checked'));
		
		echo $this->Form->input('date_on', array('type'=>'text', 'class'=>'calendar', 'label'=>'Data di pubblicazione'));
		echo $this->Form->input('date_off', array('type'=>'text', 'class'=>'calendar', 'label'=>'Data di scadenza'));
?>
</div>

	</fieldset>
<?php
echo $this->Form->submit('Salva e continua', array('name'=>'action_edit'));
echo $this->Form->end('Salva');
?>
</div>

<div class="actions">
	<ul>
		<li><?php echo $this->Html->link(__('Torna alle news'), array('action'=>'index'));?></li>
	</ul>
</div>
