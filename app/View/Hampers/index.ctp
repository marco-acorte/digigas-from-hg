<div class="hampers index">
	<h2><?php echo __('Panieri aperti'); ?></h2>

    <div class="filters">
        <h3><?php echo __('Ordina per'); ?></h3>
		<span><?php echo $this->Paginator->sort(__('Ordine alfabetico'), 'name'); ?></span>
		<span><?php echo $this->Paginator->sort(__('Produttore'), 'seller_id'); ?></span>
		<span><?php echo $this->Paginator->sort(__('Data di chiusura'), 'end_date'); ?></span>
		<span><?php echo $this->Paginator->sort(__('Data di consegna'), 'delivery_date_on'); ?></span>
		<div class="clear"></div>
	</div>

    <div id="hampers">
		<?php
		foreach ($hampers as $hamper):
		?>
			<div class="hamper">
				<div class="name">
				<?php
				if (!empty($hamper['Hamper']['name'])) {
					echo $this->Html->link($hamper['Hamper']['name'], array('action' => 'view', $hamper['Hamper']['id']));
				}
				?>
			</div>
			<div class="seller">
				<?php echo __('Prodotto da ');
				echo $this->Html->link($hamper['Seller']['name'], array('controller' => 'sellers', 'action' => 'view', $hamper['Seller']['id']));
				?>
			</div>
			<div class="enddate">
				<?php echo __('Puoi effettuare l\'ordine fino a ');
				echo digi_date($hamper['Hamper']['end_date']);
				?>
			</div>
			<div class="delivery">
				<?php
				if (!empty($hamper['Hamper']['delivery_position'])) {
					__('In consegna presso ');
					echo $hamper['Hamper']['delivery_position'];
					echo ' ';
				}

				if (!date_is_empty($hamper['Hamper']['delivery_date_on'])) {
					if (date("d,m,Y", strtotime($hamper['Hamper']['delivery_date_on'])) == date("d,m,Y", strtotime($hamper['Hamper']['delivery_date_off']))) {
						echo date_it("D d M Y", strtotime($hamper['Hamper']['delivery_date_on']));
						__(' dalle ');
						echo date("H:i", strtotime($hamper['Hamper']['delivery_date_on']));
						__(' alle ');
						echo date("H:i", strtotime($hamper['Hamper']['delivery_date_off']));
					} else {
						__(' da ');
						echo digi_date($hamper['Hamper']['delivery_date_on']);
						__(' a ');
						echo digi_date($hamper['Hamper']['delivery_date_off']);
					}
				}
				?>
			</div>
			<div class="options">
<?php echo $this->Html->link(__('Visualizza e ordina'), array('action' => 'view', $hamper['Hamper']['id'])); ?>
			</div>
		</div>
<?php endforeach; ?>
	</div>

	<div class="paging">
<?php echo $this->Paginator->prev('<< ' . __('precedente'), array(), null, array('class' => 'disabled')); ?>
						| 	<?php echo $this->Paginator->numbers(); ?>
						|   <?php echo $this->Paginator->next(__('successiva') . ' >>', array(), null, array('class' => 'disabled')); ?>
			</div>

	<br/><br/>
<?php echo $this->element('forum/last_messages'); ?>

		</div>

		<div class="actions">
<?php echo $this->element('user_order', array('userOrder' => $userOrder)); ?>
			<ul>
				<li><?php echo $this->Html->link(__('Vai alla tua pagina ordini'), array('controller' => 'ordered_products', 'action' => 'index')); ?></li>
					<li><?php echo $this->Html->link(__('Mandami un promemoria'), array('controller' => 'ordered_products', 'action' => 'send_me_orders_email')); ?></li>
			    </ul>
</div>
