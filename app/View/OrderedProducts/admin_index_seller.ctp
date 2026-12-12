
<div class="export-tools">
    <div class="openclose">
		<?php echo $this->Html->image('oxygen/16x16/actions/tool2.png'); ?>
    </div>
    <ul class="toolslist">
        <li><?php
		echo $this->Html->image('oxygen/16x16/actions/mail_generic.png');
		echo $this->Html->link(__('email al fornitore'), array('action' => 'mail_orders_to_seller', $seller['Seller']['id'])); ?></li>
        <li><a href="" onclick = "window.print(); return false;">
				<?php echo $this->Html->image('oxygen/16x16/devices/printer.png'); ?>
				<?php echo __('Stampa'); ?>
            </a></li>
        <li><a href="<?php echo $this->Html->url(array('controller' => 'ordered_products', 'action' => 'print_pdf_seller', $seller['Seller']['id'])); ?>">
				<?php echo $this->Html->image('oxygen/16x16/mimetypes/pdf.png'); ?>
				<?php echo __('Salva in PDF'); ?>
            </a></li>
    </ul>
</div>

<div class="orderedProducts index">
    <h2>
		<?php echo __('Ordini pendenti per ');
				echo $seller['Seller']['name'];
		?>
			</h2>

			<table cellpadding="0" cellspacing="0">
				<tr>
					<th><?php echo __('Prodotto'); ?></th>
					<th><?php echo __('Codice'); ?></th>
					<th><?php echo __('Quantità'); ?></th>
					<th class="value"><?php echo __('Totale'); ?></th>
					<th><?php echo __('Data di consegna'); ?></th>
				</tr>
		<?php foreach ($totals as $product): ?>
					<tr class="total">
						<td class="name">
				<?php
					echo $product['Product']['name'];

					$details = '';
					if (!empty($product['OrderedProduct']['option_1'])) {
						$details .= $product['Product']['option_1'] . ': ' . $product['OrderedProduct']['option_1'];
					}
					if (!empty($product['OrderedProduct']['option_2'])) {
						$details .= ' | ' . $product['Product']['option_2'] . ': ' . $product['OrderedProduct']['option_2'];
					}
					if (!empty($product['OrderedProduct']['note'])) {
						$details .= '<br/>' . $product['OrderedProduct']['option_2'];
					}
					if (!empty($details)) {
						echo $this->Html->div('product_details', $details);
					}
				?>
				</td>
				<td>
				<?php echo $product['Product']['code']; ?>&nbsp;
				</td>
				<td class="quantity">
				<?php echo clean_number($product['0']['quantity']); ?>
					&nbsp;
				<?php echo $product['Product']['units']; ?>
				</td>
				<td class="value"><?php echo $this->Number->currency( $product['0']['total'], 'EUR' ); ?> </td>
				<td class="date">
				<?php
					if (!date_is_empty($product['Hamper']['delivery_date_on'])) {
						echo digi_date($product['Hamper']['delivery_date_on']);
					} else {
						__('Data non assegnata');
					}
				?>
				</td>
			</tr>
		<?php endforeach; ?>
				</table>

				<h2>
		<?php echo __('Totali per consegna');
		?>
				</h2>
				<table cellpadding="0" cellspacing="0">
					<tr>
						<th><?php echo __('Data di consegna'); ?></th>
						<th class="value"><?php echo __('Totale'); ?></th>
					</tr>
		<?php foreach ($totalsByHamper as $id => $data): ?>
						<tr class="total">
							<td class="date">
				<?php
						if (!date_is_empty($data['date'])) {
							echo $this->Html->link(digi_date($data['date']), array('action' => 'index_hamper', $id));
						} else {
							echo $this->Html->link(__('Data non assegnata'), array('action' => 'index_hamper', $id));
						}
				?>
					</td>
					<td class="value"><?php echo $this->Number->currency($data['total'], 'EUR'); ?> </td>
				</tr>
		<?php endforeach; ?>
					</table>

					<h2>
		<?php echo __('Dettaglio');
		?>
					</h2>

					<table cellpadding="0" cellspacing="0">
						<tr>
							<th><?php echo __('Acquirente'); ?></th>
							<th><?php echo __('Prodotto'); ?></th>
							<th><?php echo __('Codice'); ?></th>
							<th><?php echo __('Quantità'); ?></th>
							<th class="value"><?php echo __('Totale'); ?></th>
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
				<?php echo $this->Html->link($orderedProduct['User']['fullname'], array('action' => 'index_user', $orderedProduct['User']['id'])); ?>
						</td>
						<td>
				<?php
							echo $this->Html->link($orderedProduct['Product']['name'], array('controller' => 'products', 'action' => 'view', $orderedProduct['Product']['id'], 'admin' => false));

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
							<?php echo $orderedProduct['Product']['code']; ?>&nbsp;
						</td>
						<td>
				<?php echo clean_number($orderedProduct['OrderedProduct']['quantity']); ?>
							&nbsp;
				<?php echo $orderedProduct['Product']['units']; ?>
						</td>
						<td class="value"><?php echo $this->Number->currency($orderedProduct['OrderedProduct']['value'], 'EUR'); ?></td>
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