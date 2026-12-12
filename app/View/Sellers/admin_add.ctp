<div class="sellers form">
	<?php echo $this->Form->create('Seller'); ?>
    <fieldset>
        <h2><?php echo __('Nuovo profilo di azienda produttrice'); ?></h2>

        <h3 class="expander"><?php echo __('Dati profilo aziendale'); ?></h3>
        <div class="accordion">
			<?php
			echo $this->Form->input('name');
			echo $this->Form->input('business_name');
			echo $this->Form->input('address');
			echo $this->Form->input('phone');
			echo $this->Form->input('mobile');
			echo $this->Form->input('fax');
			echo $this->Form->input('email');
			echo $this->Form->input('website');
			echo $this->Form->input('notes');
			echo $this->Form->input('active', array('label' => __('Attiva il profio aziendale'), 'checked' => 'checked'));
			?>
        </div>

        <h3 class="expander"><?php echo __('Dati privati'); ?></h3>
        <div class="accordion">
            <?php
            echo $this->Form->input('private_notes', array('label' => 'Note private', 'between' => __('Il contenuto di questo campo non verrà pubblicato sul sito')));
			?>
        </div>

        <h3 class="expander"><?php echo __('Referenti per questa azienda'); ?></h3>
        <div class="accordion">
			<?php
			echo $this->Form->input('User', array('multiple' => 'checkbox', 'label' => __('Utenti abilitati a gestire gli ordini')));
			?>
        </div>

    </fieldset>
	<?php echo $this->Form->end(__('Salva')); ?>
		</div>
		<div class="actions">
		    <h3><?php echo __('Actions'); ?></h3>
		    <ul>
		        <li><?php echo $this->Html->link(__('Torna a produttori'), array('action' => 'index')); ?></li>
    </ul>
</div>