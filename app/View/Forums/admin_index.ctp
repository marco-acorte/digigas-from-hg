<div class="forums index">
	<h2><?php echo __('Gestione Forum');?></h2>

	<p>
	<?php
	echo $this->Paginator->counter(array(
	'format' => __('Pagina %page% di %pages%, forum da %start% a %end% di %count%')
	));
	?>	</p>

	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort('Nome del forum', 'name');?></th>
			<th><?php echo $this->Paginator->sort('Livello di accesso', 'access_level');?></th>
			<th><?php echo $this->Paginator->sort('Attivo', 'active');?></th>
			<th class="actions"><?php echo __('Azioni');?></th>
	</tr>
	<?php
	$i = 0;
	foreach ($forums as $forum):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td><?php echo $forum['Forum']['name']; ?>&nbsp;</td>
		<td><?php echo Configure::read('roles.' . $forum['Forum']['access_level']); ?>&nbsp;</td>
		<td><?php echo $forum['Forum']['active'] ? 'si' : 'no'; ?>&nbsp;</td>
		<td class="actions">
			<?php echo $this->Html->link(__('Vai al forum'), array('action' => 'view', $forum['Forum']['id'], 'admin' => false)); ?>
			<?php echo $this->Html->link(__('Modifica'), array('action' => 'edit', $forum['Forum']['id'])); ?>
			<?php echo $this->Html->link(__('Elimina'), array('action' => 'delete', $forum['Forum']['id']), null, sprintf(__('Sei sicuro di voler eliminare il Forum # %s?'), $forum['Forum']['id'])); ?>
		</td>
	</tr>
<?php endforeach; ?>
	</table>

	<div class="paging">
		<?php echo $this->Paginator->prev('<< '.__('precedente'), array(), null, array('class'=>'disabled'));?>
	 | 	<?php echo $this->Paginator->numbers();?>
 |
		<?php echo $this->Paginator->next(__('successiva').' >>', array(), null, array('class' => 'disabled'));?>
	</div>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Nuovo forum'), array('action' => 'add')); ?></li>
	</ul>
</div>