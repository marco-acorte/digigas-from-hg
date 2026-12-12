<div class="pages index">
    <h2>Strumenti</h2>
    <ul class="tools-list">
        <li><?php
        echo $this->Html->image('oxygen/32x32/filesystems/network.png');
        echo $this->Html->link(__('Pagine del sito web'), array('controller' => 'pages')); ?>
			<ul>
				<li><?php echo $this->Html->link(__('Nuova pagina'), array('controller' => 'pages', 'action' => 'add')); ?></li>
			</ul>
		</li>
        <li><?php
        echo $this->Html->image('oxygen/32x32/filesystems/document_multiple.png');
        echo $this->Html->link(__('News'), array('controller' => 'news')); ?>
			<ul>
				<li><?php echo $this->Html->link(__('Nuova news'), array('controller' => 'news', 'action' => 'add')); ?></li>
			</ul>
		</li>
		<li><?php
        echo $this->Html->image('oxygen/32x32/filesystems/mail_message.png');
        echo $this->Html->link(__('Newsletter'), array('controller' => 'newsletter_messages')); ?>
			<ul>
				<li><?php echo $this->Html->link(__('Nuovo messaggio'), array('controller' => 'newsletter_messages', 'action' => 'add')); ?></li>
			</ul>
		</li>
        <li><?php
        echo $this->Html->image('oxygen/32x32/actions/kontact_notes.png');
        echo $this->Html->link(__('Commenti'), array('controller' => 'comments')); ?></li>
        <li><?php
        echo $this->Html->image('oxygen/32x32/actions/user_group_new.png');
        echo $this->Html->link(__('Forum'), array('controller' => 'forums')); ?></li>
        <li><?php
        echo $this->Html->image('oxygen/32x32/filesystems/folder.png');
        echo $this->Html->link(__('Filemanager'), array('controller' => 'filemanager')); ?></li>
		<li><?php
        echo $this->Html->image('oxygen/32x32/actions/rss.png');
        echo $this->Html->link(__('Rss dei siti amici'), array('controller' => 'rss_sources')); ?></li>
		<li><?php
        echo $this->Html->image('oxygen/32x32/actions/datashowchart.png');
        echo $this->Html->link(__('Statistiche'), array('controller' => 'statistics')); ?></li>
		<li><?php
        echo $this->Html->image('oxygen/32x32/actions/configure.png');
        echo $this->Html->link(__('Configurazione generale'), array('controller' => 'configurator')); ?></li>
    </ul>
</div>