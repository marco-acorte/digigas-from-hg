<div class="orderedProducts form">

	<h2><?php echo __('Modifica ordine'); ?>
		(<?php echo $this->request->data['Product']['name'] . ' ' . __('di') . ' ' . $this->request->data['User']['fullname'] . ' ' . __('in consegna entro') . ' ' . digi_date($this->request->data['Hamper']['delivery_date_off']) ?>)</h2>

	<?php echo $this->Form->create('OrderedProduct'); ?>
	<fieldset>
        <dl>
            <dt class="altrow"><?php echo __('Utente'); ?></dt>
            <dd class="altrow">
				<?php echo $this->request->data['User']['fullname']; ?>
                &nbsp;
            </dd>

            <dt><?php echo __('Paniere'); ?></dt>
            <dd>
				<?php echo $this->request->data['Hamper']['name']; ?>
                &nbsp;
            </dd>

            <dt class="altrow"><?php echo __('Termine consegna'); ?></dt>
            <dd class="altrow">
				<?php echo digi_date($this->request->data['Hamper']['delivery_date_off']); ?>
                &nbsp;
            </dd>

            <dt><?php echo __('Produttore'); ?></dt>
            <dd>
				<?php echo $this->request->data['Seller']['name']; ?>
                &nbsp;
            </dd>

            <dt class="altrow"><?php echo __('Prodotto'); ?></dt>
            <dd class="altrow">
				<?php echo $this->request->data['Product']['name']; ?>
                &nbsp;
            </dd>           

        </dl>
		<?php
				echo $this->Form->hidden('Referer.', array('value' => $referer));
				echo $this->Form->input('id');
				echo $this->Form->input('quantity', array('label' => __('Quantità') . ' ' . $this->request->data['Product']['units']));

				if ($this->request->data['Product']['option_list_1']) {
					$options = array();
					foreach (explode(';', $this->request->data['Product']['option_list_1']) as $opt) {
						$options[$opt] = $opt;
					}

					echo $this->Form->input('option_1', array('label' => $this->request->data['Product']['option_1'], 'options' => $options, 'type' => 'select'));
				}

				if ($this->request->data['Product']['option_list_2']) {
					$options = array();
					foreach (explode(';', $this->request->data['Product']['option_list_2']) as $opt) {
						$options[$opt] = $opt;
					}
					echo $this->Form->input('option_2', array('type' => 'select', 'options' => $options, 'label' => $this->request->data['Product']['option_2']));
				}

				echo $this->Form->input('value', array('label' => __('Costo totale')));
                                echo $this->Form->checkbox('do_not_recalculate', array('label' => __('Forza valore')));
				echo $this->Form->input('paid', array('label' => __('Pagato')));
				echo $this->Form->input('retired', array('label' => __('Ritirato')));

				if ($this->request->data['Product']['show_note']) {
					echo $this->Form->input('note', array('label' => __('Note')));
				}
		?>
			</fieldset>
	<?php echo $this->Form->end(__('Salva')); ?>
			</div>
			<div class="actions">
				<h3><?php echo __('Azioni'); ?></h3>
				<ul>
					<li><?php echo $this->Html->link(__('<< indietro'), $referer); ?></li>
			        <li><?php echo $this->Html->link(__('Elimina questo ordine'), array('action' => 'delete', $this->Form->value('OrderedProduct.id')), null, __('Sei sicuro di eliminare l\'ordine?')); ?></li>
    </ul>
</div>