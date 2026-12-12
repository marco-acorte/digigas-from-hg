<div class="hampers form">
    <?php echo $this->Form->create('Hamper');?>
    <fieldset>
        <h2><?php echo __('Modifica paniere di '); echo $this->request->data['Seller']['name']; ?></h2>

        <h3 class="expander"><?php echo __('Imposta il paniere'); ?></h3>
        <div class="accordion">
            <?php
            echo $this->Form->input('id');
            
            echo $this->Form->input('name', array('label' => __('Nome')));
            echo $this->Form->hidden('seller_id');
            
            echo $this->element('admin/datetimeselect', array('field' => 'start_date', 'label' => __('Data di apertura')));
            echo $this->element('admin/datetimeselect', array('field' => 'end_date', 'label' => __('Data di chiusura')));
            echo $this->element('admin/datetimeselect', array('field' => 'checkout_date', 'label' => __('Termine per il pagamento')));
            echo $this->element('admin/datetimeselect', array('field' => 'delivery_date_on', 'label' => __('Data di consegna')));
            echo $this->element('admin/datetimeselect', array('field' => 'delivery_date_off', 'label' => __('Termine massimo per la consegna')));

            echo $this->Form->input('delivery_position', array('type' => 'text', 'label' => __('Luogo di consegna')));
            echo $this->Form->input('notes', array('label' => __('Note')));
			echo $this->Form->input('is_template', array('label' => __('Salva come modello')));
            ?>
        </div>

        <h3 class="expander"><?php echo __('Inserisci i prodotti'); ?></h3>
        <div class="accordion">

            <?php
            //elenco delle categorie
            foreach($productCategories as $category):
            ?>
            <h3 class="expander"><?php echo $category['ProductCategory']['name']; ?></h3>
            <div class="accordion">
                <?php
                //elenco dei prodotti nella categoria
                foreach($category['Product'] as $product):
                ?>
                <div class="product-item">
                    <?php
                    if(in_array($product['id'], $relatedProducts)) {
                        $checked = 'checked';
                    } else {
                        $checked = false;
                    }
                    echo $this->Image->resize('/documents/image/product/'.$product['image'], 120, 120);
                    echo $this->Html->div('input checkbox',
                        $this->Form->checkbox('Product.Product. .', array('value' => $product['id'], 'hiddenField' => false, 'checked' => $checked))
                        .$this->Html->tag('label', $product['name'])
                        .$this->Html->tag('label', $product['code'])
                    )
                    ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>

        </div>
    </fieldset>
    <?php echo $this->Form->end(__('Salva'));?>
</div>
<div class="actions">
    <h3><?php echo __('Actions'); ?></h3>
    <ul>
        <li><?php echo $this->Html->link(__('Torna a panieri'), array('action' => 'index'));?></li>
        <li><?php echo $this->Html->link(__('Torna a modelli di paniere'), array('action' => 'index_templates'));?></li>
    </ul>
</div>


<?php
$this->Layout->blockStart('js_on_load');

echo <<<JS

//selezione prodotti
$('.product-item')
    .hover(
        function(){
            $(this).addClass('hover');
        },
        function(){
            $(this).removeClass('hover');
        })
    .click(function(){
        var checkbox = $(this).find('input[type="checkbox"]');
        var checked = checkbox.attr('checked');
        if(checked) {
            checkbox.attr('checked', '');
            $(this).removeClass('checked');
        } else {
            checkbox.attr('checked', 'checked');
            $(this).addClass('checked');
        }
    })
    .has('input[checked="checked"]').addClass('checked');
JS;

$this->Layout->blockEnd();
?>