<div class="hampers index">
    <h2><?php echo __('Panieri');?></h2>
	<?php //echo __('Data attuale') . ': ' . date('D j M Y, H:i'); ?>
    <table cellpadding="0" cellspacing="0">
        <tr>
            <th><?php echo __('Stato'); ?></th>
            <th><?php echo $this->Paginator->sort( __('Produttore'), 'seller_id');?></th>
            <th><?php echo $this->Paginator->sort(__('Nome'), 'name');?></th>
            <th><?php echo $this->Paginator->sort(__('Data di apertura'), 'start_date');?></th>
            <th><?php echo $this->Paginator->sort(__('Data di chiusura'), 'end_date');?></th>
            <th class="actions"><?php echo __('Azioni');?></th>
			<th class="actions"><?php echo __('Esporta');?></th>
        </tr>
        <?php
        $i = 0;
        foreach ($hampers as $hamper):
            $class = null;
            if ($i++ % 2 == 0) {
                $class = ' class="altrow"';
            }
            ?>
        <tr<?php echo $class;?>>
            <td>
                <?php
                $now = strtotime('now');
                if(strtotime($hamper['Hamper']['start_date']) < $now && strtotime($hamper['Hamper']['end_date']) > $now) {
                    //paniere aperto
                    echo $this->Html->image('oxygen/16x16/actions/button_ok.png', array(
                        'alt' => __('Aperto'),
                        'title' => __('Aperto')));
                } else if(strtotime($hamper['Hamper']['end_date']) < $now && strtotime($hamper['Hamper']['delivery_date_off']) > $now) {
                    //paniere in consegna
                    echo $this->Html->image('oxygen/16x16/actions/alarmclock.png', array(
                        'alt' => __('In consegna entro ').digi_date($hamper['Hamper']['delivery_date_off']),
                        'title' => __('In consegna entro ').digi_date($hamper['Hamper']['delivery_date_off'])));
                } else if(strtotime($hamper['Hamper']['end_date']) < $now && date_is_empty($hamper['Hamper']['delivery_date_on'])) {
                    //paniere in consegna,ma la data di consegna non è specificata
                    echo $this->Html->image('oxygen/16x16/actions/alarmclock.png', array(
                        'alt' => __('In attesa di consegna'),
                        'title' => __('In attesa di consegna')));
                } else {
                    //paniere chiuso
                    echo $this->Html->image('oxygen/16x16/actions/button_cancel.png', array(
                        'alt' => __('Chiuso'),
                        'title' => __('Chiuso')));
                }
                ?>
            </td>
            <td>
                    <?php echo $this->Html->link($hamper['Seller']['name'], array('seller' => $hamper['Seller']['id'])); ?>
            </td>
            <td><?php echo $hamper['Hamper']['name']; ?>&nbsp;</td>
            <td><?php echo digi_date($hamper['Hamper']['start_date']); ?>&nbsp;</td>
            <td>
				<?php
				if (!date_is_empty($hamper['Hamper']['end_date'])) {
					echo digi_date($hamper['Hamper']['end_date']);
				} else {
					__('Data non assegnata');
				}
				?>
				&nbsp;</td>
            <td class="actions">
                    <?php echo $this->Html->link(__('Modifica'), array('action' => 'edit', $hamper['Hamper']['id'])); ?>
                    <?php echo $this->Html->link(__('Dettaglio ordini'), array('controller' => 'ordered_products', 'action' => 'index_hamper', $hamper['Hamper']['id'])); ?>
                    <?php echo $this->Html->link(__('Elimina'), array('action' => 'delete', $hamper['Hamper']['id']), null, sprintf(__('Sei sicuro di voler eliminare il Paniere # %s?'), $hamper['Hamper']['id'])); ?>
			</td>
			<td class="actions">
					<?php echo $this->Html->image('oxygen/16x16/mimetypes/pdf.png', array('url' => array('controller' => 'ordered_products', 'action' => 'print_pdf_hamper', $hamper['Hamper']['id']), 'title' => __('PDF'))); ?>
                    <?php echo $this->Html->image('oxygen/16x16/mimetypes/application_vnd.ms_excel.png', array('url' => array('controller' => 'ordered_products', 'action' => 'print_excel_hamper', $hamper['Hamper']['id']), 'title' => __('esporta excel'))); ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <p>
        <?php
        echo $this->Paginator->counter(array(
        'format' => __('Pagina %page% di %pages%, paniere da %start% a %end% di %count%')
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
        <li class="dropdown"><?php echo __('Nuovo paniere'); ?>
            <ul>
                <?php foreach($sellers as $seller): ?>
                <li><?php echo $this->Html->link(__('Per ').$seller['Seller']['name'], array('action' => 'add', $seller['Seller']['id'])); ?></li>
                <?php endforeach; ?>
            </ul>
        </li>
        <li><?php echo $this->Html->link(__('Nuovo paniere da modello'), array('action' => 'index_templates')); ?></li>
        <li class="dropdown"><?php echo __('Visualizza'); ?>
            <ul>
                <li><?php echo $this->Html->link(__('Tutti'), array('action' => 'index')); ?></li>
                <li><?php echo $this->Html->link(__('Solo panieri aperti'), array('actives' => 1)); ?></li>
                <li><?php echo $this->Html->link(__('Solo i modelli'), array('templates' => 1)); ?></li>
            </ul>
        </li>
        <li class="dropdown"><?php echo __('Visualizza per produttore'); ?>
            <ul>
                <li><?php echo $this->Html->link(__('Tutti'), array('action' => 'index')); ?></li>
                <?php foreach($sellers as $seller): ?>
                <li><?php echo $this->Html->link($seller['Seller']['name'], array('seller' => $seller['Seller']['id'])); ?></li>
                <?php endforeach; ?>
            </ul>
        </li>        
    </ul>
</div>