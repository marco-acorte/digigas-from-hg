<div class="orderedProducts index">
	<h2><?php echo __('Storico dei tuoi ordini');?></h2>
	<table cellpadding="0" cellspacing="0">
	<tr>
            <th><?php echo $this->Paginator->sort(__('Data dell\' ordine'), 'created');?></th>
			<th><?php echo $this->Paginator->sort(__('Produttore'), 'seller_id');?></th>
			<th><?php echo $this->Paginator->sort(__('Prodotto'), 'product_id');?></th>
			<th><?php echo $this->Paginator->sort(__('Quantità'), 'quantity');?></th>
			<th><?php echo $this->Paginator->sort(__('Prezzo totale'), 'value');?></th>
			<th><?php echo $this->Paginator->sort(__('Pagato'), 'paid');?></th>
			<th><?php echo $this->Paginator->sort(__('Ritirato'), 'retired');?></th>
	</tr>
	<?php
	$i = 0;
	foreach ($orderedProducts as $orderedProduct):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
        <td>
            <?php echo digi_date($orderedProduct['OrderedProduct']['created']); ?>
        </td>
		<td>
			<?php echo $this->Html->link($orderedProduct['Seller']['name'], array('controller' => 'sellers', 'action' => 'view', $orderedProduct['Seller']['id']), array('title' => __('Visualizza la scheda dell\'azienda'))); ?>
		</td>
		<td>
			<?php echo $this->Html->link($orderedProduct['Product']['name'], array('controller' => 'products', 'action' => 'view', $orderedProduct['Product']['id'])); ?>
		</td>
		<td><?php echo rtrim($orderedProduct['OrderedProduct']['quantity'], '.0'); ?>&nbsp;</td>
		<td class="value"><?php echo $this->Number->currency($orderedProduct['OrderedProduct']['value'], 'EUR'); ?> </td>
		<td class="actions"><?php
        if($orderedProduct['OrderedProduct']['paid']) {
            echo $this->Html->image('oxygen/16x16/actions/apply.png', array('title' => __('Pagato')));
        } else {
            echo $this->Html->image('oxygen/16x16/actions/mail_mark_important.png', array('title' => __('Non ancora pagato')));
        }
        ?></td>
		<td class="actions"><?php
        if($orderedProduct['OrderedProduct']['retired']) {
            echo $this->Html->image('oxygen/16x16/actions/apply.png', array('title' => __('Ritirato')));
        } else {
            echo $this->Html->image('oxygen/16x16/actions/mail_mark_important.png', array('title' => __('Non ancora ritirato')));
        }
        ?></td>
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
		<li><?php echo $this->Html->link(__('Continua gli acquisti'), array('controller' => 'hampers', 'action' => 'index')); ?></li>
        <li><?php echo $this->Html->link(__('I tuoi ordini attuali'), array('controller' => 'ordered_products', 'action' => 'index')); ?></li>
        <li><?php echo $this->Html->link(__('Quanto hai  speso'), array('controller' => 'money_boxes', 'action' => 'index')); ?></li>
    </ul>
</div>