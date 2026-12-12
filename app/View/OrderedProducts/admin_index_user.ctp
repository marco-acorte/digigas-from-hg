
<div class="export-tools">
    <div class="openclose">
		<?php echo $this->Html->image('oxygen/16x16/actions/tool2.png'); ?>
    </div>
    <ul class="toolslist">
        <li><?php
		echo $this->Html->image('oxygen/16x16/actions/mail_generic.png');
		echo $this->Html->link(__('email all\' utente'), array('action' => 'mail_orders_to_user', $user['User']['id'])); ?></li>
    </ul>
</div>

<div class="orderedProducts index">
	<h2>
		<?php echo __('Ordini pendenti per l\'acquirente ');
		echo $user['User']['fullname'];
		?>
    </h2>

	<table cellpadding="0" cellspacing="0">
		<tr>
			<th><?php echo __('Produttore'); ?></th>
			<th><?php echo __('Prodotto'); ?></th>
			<th><?php echo __('Quantità'); ?></th>
			<th><?php echo __('Totale'); ?></th>
            <th><?php echo __('Data di consegna'); ?></th>
			<th class="actions"><?php echo __('Pagato'); ?></th>
			<th class="actions"><?php echo __('Ritirato'); ?></th>
			<th class="actions"><?php echo __('Azioni') ?></th>
		</tr>
		<?php
		$i = 0;
		foreach ($orderedProducts as $orderedProduct):
			$class = null;
			if ($i++ % 2 == 0) {
				$class = ' class="altrow"';
			}
		?>
			<tr<?php echo $class; ?>>
				<td>
				<?php echo $this->Html->link($orderedProduct['Seller']['name'], array('action' => 'index_seller', $orderedProduct['Seller']['id'])); ?>
			</td>
			<td>
				<?php
				echo $this->Html->link($orderedProduct['Product']['name'], array('controller' => 'products', 'action' => 'view', $orderedProduct['Product']['id'], 'admin' => false));

				if(!empty($orderedProduct['Product']['code'])){
					echo ' (' . $orderedProduct['Product']['code'] . ')';
				}

				$details = '';
				if (!empty($orderedProduct['OrderedProduct']['option_1'])) {
					$details .= $orderedProduct['Product']['option_1'] . ': ' . $orderedProduct['OrderedProduct']['option_1'];
				}
				if (!empty($orderedProduct['OrderedProduct']['option_2'])) {
					$details .= ' | ' . $orderedProduct['Product']['option_2'] . ': ' . $orderedProduct['OrderedProduct']['option_2'];
				}
				if (!empty($orderedProduct['OrderedProduct']['note'])) {
					$details .= '<br/>' . $orderedProduct['OrderedProduct']['option_2'];
				}
				if (!empty($details)) {
					echo $this->Html->div('product_details', $details);
				}
				?>
			</td>
			<td>
				<?php echo clean_number($orderedProduct['OrderedProduct']['quantity']); ?>
				&nbsp;
				<?php echo $orderedProduct['Product']['units']; ?>
			</td>
			<td class="value"><?php echo $this->Number->currency($orderedProduct['OrderedProduct']['value'], 'EUR'); ?></td>
			<td>
				<?php
				if (!date_is_empty($orderedProduct['Hamper']['delivery_date_on'])) {
					echo $this->Html->link(date('d/m/Y', strtotime($orderedProduct['Hamper']['delivery_date_on'])), array('action' => 'index_hamper', $orderedProduct['Hamper']['id']), array('title' => __('visualizza gli ordini di questo paniere')));
				} else {
					echo $this->Html->link(__('Data non assegnata'), array('action' => 'index_hamper', $orderedProduct['Hamper']['id']), array('title' => __('visualizza gli ordini di questo paniere')));
				}
				?>
			</td>
			<td class="actions"><?php
				if ($orderedProduct['OrderedProduct']['paid']) {
					echo $this->Html->image('oxygen/16x16/actions/apply.png', array('url' => array('action' => 'set_not_paid', $orderedProduct['OrderedProduct']['id'])));
				} else {
					echo $this->Html->image('oxygen/16x16/actions/mail_mark_important.png', array('url' => array('action' => 'set_paid', $orderedProduct['OrderedProduct']['id'])));
				}
				?></td>
			<td class="actions"><?php
				if ($orderedProduct['OrderedProduct']['retired']) {
					echo $this->Html->image('oxygen/16x16/actions/apply.png', array('url' => array('action' => 'set_not_retired', $orderedProduct['OrderedProduct']['id'])));
				} else {
					echo $this->Html->image('oxygen/16x16/actions/mail_mark_important.png', array('url' => array('action' => 'set_retired', $orderedProduct['OrderedProduct']['id'])));
				}
				?></td>
			<td class="actions">
				<?php echo $this->Html->image('oxygen/16x16/actions/edit.png', array('url' => array('action' => 'edit', $orderedProduct['OrderedProduct']['id']), 'title' => __('modifica'))); ?>
			</td>
		</tr>
		<?php endforeach; ?>
				<tr>
					<td colspan="3"><strong><?php echo __('Totale'); ?></strong></td>
					<td class="value">
						<strong>
					<?php
					
					echo $this->Number->currency($total, 'EUR');
					?>
				</strong>
			</td>
			<td colspan="4">&nbsp;</td>
		</tr>
	</table>

</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
        <li><?php echo $this->Html->link(__('Tutti gli ordini pendenti'), array('action' => 'index')); ?></li>
        <li class="dropdown"><?php echo __('Vedi ordini per acquirente'); ?>
            <ul>
				<?php foreach ($users as $id => $user): ?>
		                <li><?php echo $this->Html->link($user, array('action' => 'index_user', $id)); ?></li>
				<?php endforeach; ?>
		            </ul>
		        </li>
		        <li class="dropdown"><?php echo __('Vedi ordini per produttore'); ?>
		            <ul>
				<?php foreach ($sellers as $id => $seller): ?>
			                <li><?php echo $this->Html->link($seller, array('action' => 'index_seller', $id)); ?></li>
				<?php endforeach; ?>
			            </ul>
			        </li>
					<li class="dropdown"><?php echo __('Vedi ordini per paniere'); ?>
						<ul>
				<?php foreach ($hampers as $id => $hamper): ?>
								<li><?php echo $this->Html->link($hamper, array('action' => 'index_hamper', $id)); ?></li>
				<?php endforeach; ?>
			</ul>
		</li>
	</ul>
</div>