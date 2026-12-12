<div class="sellers index">
	<h2><?php echo __('Produttori - profili aziendali');?></h2>
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort(__('Nome'), 'name');?></th>
			<th class="actions"><?php echo __('Azioni');?></th>
	</tr>
	<?php
	$i = 0;
	foreach ($sellers as $seller):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td><?php echo $seller['Seller']['name']; ?>&nbsp;</td>
		<td class="actions">
            <?php echo $this->Html->link(__('Vedi i prodotti'), array('controller' => 'products', 'action' => 'index', 'seller' => $seller['Seller']['id'])); ?>
			<?php echo $this->Html->link(__('Modifica'), array('action' => 'edit', $seller['Seller']['id'])); ?>
			<?php echo $this->Html->link(__('Elimina'), array('action' => 'delete', $seller['Seller']['id']), null, sprintf(__('Sei sicuro di voler eliminare il FOrnitore # %s?'), $seller['Seller']['id'])); ?>
		</td>
	</tr>
<?php endforeach; ?>
	</table>
	<p>
	<?php
	echo $this->Paginator->counter(array(
	'format' => __('Pagina %page% di %pages%, riga da %start% a %end% di %count%')
	));
	?>	</p>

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
		<li><?php echo $this->Html->link(__('Nuovo profilo produttore'), array('action' => 'add')); ?> </li>
        <li><?php echo $this->Html->link(__('Gestisci i prodotti'), array('controller' => 'products', 'action' => 'index')); ?> </li>
        <li><?php echo $this->Html->link(__('Nuovo prodotto'), array('controller' => 'products', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('Gestisci le categorie'), array('controller' => 'product_categories', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Importa prodotti'), array('controller' => 'products', 'action' => 'admin_upload')); ?> </li>
    </ul>
</div>