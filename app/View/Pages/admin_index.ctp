<div class="pages index">
    <h2>Struttura del sito</h2>
    
    <table id="tree-table" cellpadding="0" cellspacing="0">
        <tr>
            <th><?php echo __('Menu'); ?></th>
            <th><?php echo __('Titolo'); ?></th>
            <th><?php echo __('Attiva'); ?></th>
            <th><?php echo __('Privata'); ?></th>
            <th class="actions" colspan="5"><?php echo __('Azioni'); ?></th>
        </tr>
        <?php
//L'array $elements = array ('id elemento' => 'profondita')
        $i = 0;
        foreach ($pages as $page):
            if($page['Page']['parent_id'] > 0) {
                $class = 'child-of-node-'.$page['Page']['parent_id'];
            }
            else {
                $class = '';
            }

            if ($i++ % 2 == 0) {
                $class .= ' altrow';
            }

            ?>
        <tr class="<?php echo $class;?>" id="node-<?php echo $page['Page']['id'] ?>">
            <td class="first">
    <?php
    if($page['Page']['menuable'] == '0') echo '<span class="inactive">';
                    echo $page['Page']['menu'];
                    if($page['Page']['menuable'] == '0') echo '</span>';
                    ?>
            </td>
            <td>
    <?php echo $page['Page']['title']; ?>
            </td>
            <td>
    <?php echo $this->Html->link($page['Page']['active']?__('si'):__('no'), array('action'=>'toggle_active', $page['Page']['id'])); ?>
            </td>
            <td>
    <?php echo $page['Page']['private']?__('si'):__('no'); ?>
            </td>
            <td class="actions">
    <?php echo $this->Html->link(__('Sposta in su'), array('action'=>'up', $page['Page']['id'])); ?>
            </td>
            <td class="actions">
    <?php echo $this->Html->link(__('Sposta in giu'), array('action'=>'down', $page['Page']['id'])); ?>
            </td>
            <td class="actions">
    <?php echo $this->Html->link(__('Visualizza'), array('action'=>'view', $page['Page']['slug'], 'admin'=>false)); ?>
            </td>
            <td class="actions">
    <?php echo $this->Html->link(__('Modifica'), array('action'=>'edit', $page['Page']['id'])); ?>
            </td>
            <td class="actions">
    <?php echo $this->Html->link(__('Elimina'), array('action'=>'delete', $page['Page']['id']), null, sprintf(__('Sei sicuro di voler eliminare la Pagina # %s?'), $page['Page']['id'])); ?>
            </td>
        </tr>
<?php endforeach; ?>
    </table>
</div>


<div class="actions">
    <ul>
        <li><?php echo $this->Html->link(__('Nuova pagina'), array('action'=>'add')); ?></li>
        <li><?php echo $this->Html->link(__('Gestisci le news'), array('controller'=>'news')); ?></li>
    </ul>
</div>