<div class="actions">
	<ul>
		<li><?php echo $this->Html->link(__('indietro'), array('action'=>'index'));?></li>
        <li><?php echo $this->Html->link(__('elimina'), array('action'=>'delete', $this->Form->value('Newscategory.id')), null, sprintf(__('Sei sicuro di voler eliminare la Categoria # %s?'), $this->Form->value('Newscategory.id'))); ?></li>
	</ul>
</div>

<div class="newscategories form">
    <h2>Modifica la categoria <?php echo $this->request->data['Newscategory']['name'] ?></h2>
<?php echo $this->Form->create('Newscategory');?>
	<fieldset>
 		
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('parent_id', array('label'=>'Seleziona la categoria di livello superiore', 'type'=>'select', 'options'=>$categories, 'empty'=>true));
		
		echo $this->Form->input('name', array('label'=>'Nome'));
		echo $this->Form->input('active', array('label'=>'Attiva'));
	?>
	</fieldset>
<?php echo $this->Form->end('Salva');?>
</div>

