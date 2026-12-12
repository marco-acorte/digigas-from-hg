<div class="actions">
    <h3><?php echo __('Actions'); ?></h3>
    <ul>
        <li><?php echo $this->Html->link('<< '.__('indietro'), $referer); ?> </li>
        <li><?php echo $this->Html->link(__('Continua gli acquisti'), array('controller' => 'hampers', 'action' => 'index')); ?> </li>
        <li><?php echo $this->Html->link(__('Tutti i produttori'), array('action' => 'index')); ?> </li>
    </ul>
</div>

<div class="sellers view">
    <h2>
        <?php echo __('Scheda del produttore');
        echo  ' '.$seller['Seller']['name'];
        ?>
    </h2>
    <dl><?php $i = 0;
        $class = ' class="altrow"';?>

        <dt<?php if ($i % 2 == 0) echo $class;?>><?php echo __('Ragione sociale'); ?></dt>
        <dd<?php if ($i++ % 2 == 0) echo $class;?>>
            <?php echo $seller['Seller']['business_name']; ?>
            &nbsp;
        </dd>
        <dt<?php if ($i % 2 == 0) echo $class;?>><?php echo __('Indirizzo'); ?></dt>
        <dd<?php if ($i++ % 2 == 0) echo $class;?>>
            <?php echo $seller['Seller']['address']; ?>
            &nbsp;
        </dd>
        <dt<?php if ($i % 2 == 0) echo $class;?>><?php echo __('Telefono'); ?></dt>
        <dd<?php if ($i++ % 2 == 0) echo $class;?>>
            <?php echo $seller['Seller']['phone']; ?>
            &nbsp;
        </dd>
        <dt<?php if ($i % 2 == 0) echo $class;?>><?php echo __('Cellulare'); ?></dt>
        <dd<?php if ($i++ % 2 == 0) echo $class;?>>
            <?php echo $seller['Seller']['mobile']; ?>
            &nbsp;
        </dd>
        <dt<?php if ($i % 2 == 0) echo $class;?>><?php echo __('Fax'); ?></dt>
        <dd<?php if ($i++ % 2 == 0) echo $class;?>>
            <?php echo $seller['Seller']['fax']; ?>
            &nbsp;
        </dd>
        <dt<?php if ($i % 2 == 0) echo $class;?>><?php echo __('Email'); ?></dt>
        <dd<?php if ($i++ % 2 == 0) echo $class;?>>
            <?php echo $seller['Seller']['email']; ?>
            &nbsp;
        </dd>
        <dt<?php if ($i % 2 == 0) echo $class;?>><?php echo __('Website'); ?></dt>
        <dd<?php if ($i++ % 2 == 0) echo $class;?>>
            <?php echo $seller['Seller']['website']; ?>
            &nbsp;
        </dd>
    </dl>

    <?php echo $seller['Seller']['notes']; ?>


    <div class="related products">
        <h2><?php echo __('Prodotti');?></h2>
        <?php if (!empty($seller['Product'])):?>

            <?php foreach ($seller['Product'] as $product): ?>
        <div class="product-detail">
            <div class="detail-1">
                        <?php echo $this->Image->resize('/documents/image/product/'.$product['image'], '160', '120');?>
                <div class="name"><?php echo $product['name'];?></div>

                <div class="weight"><?php echo __('Peso: ');
                            echo $product['weight'];?></div>
                <div class="number"><?php echo __('Pezzi per collo: ');
                            echo $product['number'];?></div>
                <div class="value"><?php echo __('Prezzo: ');
                            echo $this->Number->currency($product['value'], 'EUR');?></div>
            </div>
            <div class="detail-2">
                        <?php if(!empty($product['text'])): ?>
                <div class="text"><?php echo $product['text'];?></div>
                        <?php endif; ?>
                <div class="pack"><?php echo __('Confezione: ');
                            echo $product['packing'];?></div>
                <div class="code"><?php echo __('Codice: ');
                            echo $product['code'];?></div>
            </div>
            <div class="clear"></div>
        </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>
