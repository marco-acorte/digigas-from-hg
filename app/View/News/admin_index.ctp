<div class="news index">
<h2><?php echo __('News');?></h2>
<p>
<?php
echo $this->Paginator->counter(array(
'format' => __('Pagina %page% di %pages%, news da %start% a %end% di %count%')
));
?></p>
<div class="paging">
	<?php echo $this->Paginator->prev('<< '.__('precedente'), array(), null, array('class'=>'disabled'));?>
 | 	<?php echo $this->Paginator->numbers();?>
	<?php echo $this->Paginator->next(__('successiva').' >>', array(), null, array('class'=>'disabled'));?>
</div>
<table cellpadding="0" cellspacing="0">
<tr>
	<th><?php echo $this->Paginator->sort('Titolo', 'title');?></th>
	<th><?php echo $this->Paginator->sort('Categoria', 'newscategory_id');?></th>
	<th><?php echo $this->Paginator->sort('Attiva', 'active');?></th>
	<th><?php echo $this->Paginator->sort('Data di pubblicazione', 'date_on');?></th>
	<th><?php echo $this->Paginator->sort('Data di scadenza', 'date_off');?></th>
	<th class="actions" colspan="2"><?php echo __('Actions');?></th>
</tr>
<?php
$i = 0;
foreach ($news as $news):
	$class = null;
	if ($i++ % 2 == 0) {
		$class = ' class="altrow"';
	}
?>
	<tr<?php echo $class;?>>
		<td>
			<?php echo $news['News']['title']; ?>
		</td>
		<td>
			<?php echo $categories[$news['News']['newscategory_id']]; ?>
		</td>
		<td>
			<?php echo $this->Html->link($news['News']['active']?'si':'no', array('action'=>'toggle_active', $news['News']['id'])); ?>
		</td>
		<td>
			<?php echo date('d F Y', strtotime($news['News']['date_on'])); ?>
		</td>
		<td>
			<?php echo date('d F Y', strtotime($news['News']['date_off'])); ?>
		</td>
		<td class="actions">
			<?php echo $this->Html->link(__('Modifica'), array('action'=>'edit', $news['News']['id'])); ?>
		</td>
		<td class="actions">
			<?php echo $this->Html->link(__('Elimina'), array('action'=>'delete', $news['News']['id']), null, sprintf(__('Sei sicuro di voler eliminare la News # %s?'), $news['News']['id'])); ?>
		</td>
	</tr>
<?php endforeach; ?>
</table>
</div>


<div class="actions">
	<ul>
		<li><?php echo $this->Html->link(__('Nuova news'), array('action'=>'add')); ?></li>
        <li><?php echo $this->Html->link(__('Gestisci le pagine'), array('controller'=>'pages', 'action'=>'index')); ?></li>
		<li><?php echo $this->Html->link(__('Gestisci le categorie'), array('controller'=>'newscategories', 'action'=>'index')); ?></li>
	</ul>
</div>