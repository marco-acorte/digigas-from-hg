<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<?php echo $this->Html->charset(); ?>
	<title>
		<?php echo $title_for_layout; ?>
		-
		<?php echo Configure::read('GAS.name'); ?>
	</title>
	<?php
		echo $this->Html->meta('icon');
		echo $this->Html->meta('rss',
			array('controller' => 'news', 'action' => 'rss'),
			array('title' => Configure::read('GAS.name')));

		echo $this->Html->css('cake.generic');
        echo $this->Html->css('cake.admin');
        echo $this->Html->css('digigas.print', null, array('media' => 'print'));
        echo $this->Html->css('cake.website');
        echo $this->Html->css('jquery.lightbox');
        echo $this->Html->css('digigas/jquery.treeTable');
        echo $this->Html->css('jquery-ui-1.8.6.custom');

		echo $this->Html->css('digigas.mobile');
		
		echo $this->DynamicCss->render();
	?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    	<div id="container">
		<div id="header">
			<h1><?php echo $this->element('logo'); ?></h1>
		</div>
        <div id="tools">
            <?php echo $this->element('login_link'); ?>
        </div>
        <div id="navigation">
            <?php
            echo $this->Menu->render(array('levels' => 1));
            ?>
        </div>
		<div id="content">

            <?php 
            if(isset($pageSlug)) {
                echo $this->Html->div('navigation', 
                    $this->Menu->render(array(
                        'startPage' => $pageSlug,
                        'startDepth' => 1
                        )));
            }
            ?>

			<?php echo $this->Session->flash(); ?>
			<?php echo $content_for_layout; ?>

            <div class="clear"></div>
		</div>
		<div id="footer">
			<?php echo $this->element('footer'); ?>
		</div>
	</div>

    <?php

        echo $this->Html->script('jquery-1.4.4.min');
        echo $this->Html->script('jquery.ifixpng');
        echo $this->Html->script('jquery-ui-1.8.6.custom.min');
        echo $this->Html->script('ckeditor/ckeditor');
        echo $this->Html->script('ckeditor/adapters/jquery');
        echo $this->Html->script('jquery.lightbox');
        echo $this->Html->script('jquery.treeTable.min');
        echo $this->Html->script('jquery.asmselect');
        
		echo $scripts_for_layout;

        $this->Layout->output(isset($js_for_layout) ? $js_for_layout : null);

    ?>

    <script type="text/javascript">
    //<![CDATA[
        $(function(){

            //png fix
            $.ifixpng('<?php echo $this->request->webroot; ?>img/blank.gif');
            $('img[src$=.png]').ifixpng();

            //CKEditor
            var CKconfig = {
                    filebrowserBrowseUrl : '<?php echo $this->Html->url('/admin/filemanager/ckselect/uploads') ?>',
                    filebrowserImageBrowseUrl : '<?php echo $this->Html->url('/admin/filemanager/ckselect/image') ?>',
                    filebrowserWindowWidth : '100%',
                    filebrowserWindowHeight : '100%',
                    toolbar : 'Basic'
                };
            $('textarea[class!=plaintext]').ckeditor(CKconfig);

            //calendar
            $('input.calendar').datepicker({
                showOn: "button",
                dateFormat: "yy-mm-dd"
            });

            //tree table
            $('#tree-table').treeTable({
                clickableNodeNames: true,
                expandable: true,
                initialState: "expanded"
                });

            // multiple select
            //$("select[multiple]").asmSelect({highlight: true, animate: true});

            //accordion
            $('.expander:eq(0)').addClass('open');
            $('div.accordion:eq(0)').addClass('open');
            $('div.accordion:gt(0)').hide();
            $('.expander').click(function(){
                $(this).toggleClass('open').next('div.accordion').toggleClass('open').slideToggle();
            })

            //active menu item
            <?php
            if(isset($activemenu_for_layout)) {
                echo '$(".'.$activemenu_for_layout.'").find("a").addClass("active");';
            }
            ?>

            $('#flashMessage').delay('1500').slideUp('slow');

            <?php
            $this->Layout->output(isset($js_on_load_for_layout) ? $js_on_load_for_layout : null);
            ?>
        });
    //]]>
    </script>
	<?php echo $this->element('google_analytics'); ?>
	<?php echo $this->element('sql_dump'); ?>
</body>
</html>

