<div class="newscategories index">
<h2>Categorie di news</h2>
<p>
<?php
echo $this->Paginator->counter(array(
'format' => __('PPagina %page% di %pages%, riga da %start% a %end% di %count%')
));
?></p>
<div class="paging">
	<?php echo $this->Paginator->prev('<< '.__('precedente'), array(), null, array('class'=>'disabled'));?>
 | 	<?php echo $this->Paginator->numbers();?>
	<?php echo $this->Paginator->next(__('successiva').' >>', array(), null, array('class'=>'disabled'));?>
</div>
<table cellpadding="0" cellspacing="0">
<tr>
	<th>Nome</th>
	<th>Attiva</th>
	<th class="actions" colspan='2'><?php echo __('Actions');?></th>
</tr>
<?php
//L'array $elements = array ('id elemento' => 'profondita')
$elements = Array('0'=>'0');
$i = 0;
foreach ($newscategories as $newscategory):
	$class = null;
	if ($i++ % 2 == 0) {
		$class = ' class="altrow"';
	}
    $elements[$newscategory['Newscategory']['id']] = $elements[$newscategory['Newscategory']['parent_id']]+1;
	$profondita = $elements[$newscategory['Newscategory']['parent_id']]+1;
?>
	<tr<?php echo $class;?>>
		<td>
			<?php
            echo str_repeat('&middot; &nbsp;&nbsp;', $profondita).$newscategory['Newscategory']['name'];
            ?>
		</td>
		<td>
			<?php echo $newscategory['Newscategory']['active']?'si':'no'; ?>
		</td>
		<td class="actions">
            <?php echo $this->Html->link(__('Modifica'), array('action'=>'edit', $newscategory['Newscategory']['id'])); ?>
        </td>
		<td class="actions">
            <?php echo $this->Html->link(__('Elimina'), array('action'=>'delete', $newscategory['Newscategory']['id']), null, sprintf(__('Sei sicuro di voler eliminare la Categoria # %s?'), $newscategory['Newscategory']['id'])); ?>
		</td>
	</tr>
<?php endforeach; ?>
</table>
</div>


<div class="actions">
	<ul>
		<li><?php echo $this->Html->link(__('Nuova categoria'), array('action'=>'add')); ?></li>
		<li><?php echo $this->Html->link(__('Gestisci le news'), array('controller'=> 'news', 'action'=>'index')); ?> </li>
	</ul>
</div>
