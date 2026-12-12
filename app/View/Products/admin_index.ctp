<div class="products index">
	<h2>
    <?php echo __('Archivio prodotti');
    if(isset($categoryName)) {
        echo ' '.__('nella categoria').' '.$categoryName;
    }
    if(isset($sellerName)) {
        echo ' '.__('del produttore').' '.$sellerName;
    }
    ?>
    </h2>
    
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort(__('Categoria'), 'product_category_id');?></th>
			<th><?php echo $this->Paginator->sort(__('Codice'), 'code');?></th>
			<th><?php echo $this->Paginator->sort(__('Nome'), 'name');?></th>
                        <th><?php echo $this->Paginator->sort(__('Prezzo'), 'value');?></th>
			<th><?php echo $this->Paginator->sort(__('Produttore'), 'seller_id');?></th>
			<th class="actions"><?php echo __('Azioni');?></th>
	</tr>
	<?php
	$i = 0;
	foreach ($products as $product):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td>
			<?php echo $this->Html->link($product['ProductCategory']['name'], array('category' => $product['ProductCategory']['id']), array('title' => __('Visualizza solo questa categoria di prodotti'))); ?>
		</td>		
		<td><?php echo $product['Product']['code']; ?>&nbsp;</td>
		<td><?php echo $product['Product']['name']; ?>&nbsp;</td>
                <td class="value"><?php echo $this->Number->currency($product['Product']['value'], 'EUR' ); ?> </td>
        <td>
			<?php echo $this->Html->link($product['Seller']['name'], array('seller' => $product['Seller']['id']), array('title' => __('Visualizza solo prodotti di questo produttore'))); ?>
		</td>
		<td class="actions">
			<?php echo $this->Html->link(__('Modifica'), array('action' => 'edit', $product['Product']['id'])); ?>
			<?php echo $this->Html->link(__('Elimina'), array('action' => 'delete', $product['Product']['id']), null, sprintf(__('Sei sicuro di voler eliminare il Prodotto # %s?'), $product['Product']['id'])); ?>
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
        <li><?php 
		if(isset($this->request->params['named']['seller'])) {
			echo $this->Html->link(__('Nuovo prodotto'), array('action' => 'add', 'seller' => $this->request->params['named']['seller']));
		} else {
			echo $this->Html->link(__('Nuovo prodotto'), array('action' => 'add'));
		}
		?></li>
		<li><?php echo $this->Html->link(__('Gestisci i produttori'), array('controller' => 'sellers', 'action' => 'index')); ?> </li>
        <li class="dropdown">
            <?php echo __('Visualizza per produttore'); ?>
            <ul>
                <li><?php echo $this->Html->link('Tutti i produttori', array('action' => 'index')) ?></li>
                <?php
                foreach($sellers as $id => $seller) {
                    echo $this->Html->tag('li',
                        $this->Html->link($seller,
                            array('seller' => $id)));
                }
                ?>
            </ul>
        </li>
		<li class="dropdown">
            <?php echo __('Visualizza per categoria'); ?>
            <ul>
                <li><?php echo $this->Html->link('Tutte le categorie', array('action' => 'index')) ?></li>
                <?php
                foreach($productCategories as $id => $productCategory) {
                    echo $this->Html->tag('li',
                        $this->Html->link($productCategory,
                            array('category' => $id)));
                }
                ?>
            </ul>
        </li>
        <li><?php echo $this->Html->link(__('Gestisci le categorie'), array('controller' => 'product_categories', 'action' => 'index')); ?> </li>
	</ul>
</div>