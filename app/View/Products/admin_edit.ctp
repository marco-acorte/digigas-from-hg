<div class="products form">
<?php echo $this->Form->create('Product', array('type' => 'file'));?>
	<fieldset>
 		<h2><?php echo __('Modifica scheda prodotto'); ?></h2>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('product_category_id', array('label' => __('Appartiene alla categoria')));
		echo $this->Form->input('seller_id', array('label' => __('Produttore')));
		echo $this->Form->input('name', array('label' => __('Nome del prodotto')));
		echo $this->Form->input('code', array('label' => __('Codice prodotto')));
        echo $this->Form->input('text', array('label' => __('Descrizione')));
		echo $this->Form->input('packing', array('label' => __('Descrizione dell\'imballaggio')));

        if(!empty($this->request->data['Product']['image'])) {
            echo '<div class="input">';
            echo $this->Html->tag('label', __('Immagine attuale'));
            echo $this->Image->resize('/documents/image/product/'.$this->request->data['Product']['image'], 120, 120);
            echo '</div>';
        }
		echo $this->Form->input('image', array('type' => 'file', 'label' => __('Carica una nuova immagine')));
		echo $this->Form->input('weight', array('label' => __('Peso (specifica unità di misura)')));
		echo $this->Form->input('units', array('label' => __('Unità di misura per l\'acquisto'), 'options' => Configure::read('Product.units')));
        echo $this->Form->input('number', array('label' => __('Unità minima di prodotto (se non sai come usarlo, lascia il valore 1)')));
		echo $this->Form->input('value', array('label' => __('Prezzo &euro; per unità')));
                echo $this->Form->input('items_in_a_box', array('label' => __('Pezzi per collo')));
                echo $this->Form->input('option_1', array('label' => __('Opzioni 1: etichetta')));
        echo $this->Form->input('option_list_1', array('label' => __("Opzioni 1: elenco opzioni (separate da ';')")));
        echo $this->Form->input('option_2', array('label' => __('Opzioni 2: etichetta')));
        echo $this->Form->input('option_list_2', array('label' => __("Opzioni 2: elenco opzioni (separate da ';')")));
        echo $this->Form->input('show_note', array('label' => __('Visualizza un campo di testo per le note')));

	?>
	</fieldset>
<?php echo $this->Form->end(__('Salva'));?>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
        <li><?php echo $this->Html->link(__('Torna a prodotti'), array('action' => 'index', 'seller' => $this->request->data['Product']['seller_id']));?></li>
    </ul>
</div>
