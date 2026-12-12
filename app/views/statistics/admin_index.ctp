<div class="statistics index">
	<h2>Statistiche</h2>

	<?php if(count($years) > 1): ?>
	<ul class="submenu">
		<?php foreach($years as $_year): ?>
		<li><?php echo $this->Html->link($_year, array('action' => $this->action, $_year)); ?></li>
		<?php endforeach; ?>
	</ul>
	<?php endif; ?>

	<h3>Spesa totale per produttore nel <?php echo $year; ?></h3>
	<table>
		<tr>
			<th>Produttore</th>
			<th>Spesa</th>
			<th>N° di ordini</th>
		</tr>
	<?php
	$granTotalPrice = 0;
	$granTotalOrders = 0;
	foreach($totalBySellerThisYear as $seller) {
		$return = $this->Html->tag('td', $seller['Seller']['name']);
		$return .= $this->Html->tag('td', $this->Number->currency($seller['0']['total'], 'EUR'));
		$granTotalPrice += $seller['0']['total'];
		$granTotalOrders += $seller['0']['orders'];
		$return .= $this->Html->tag('td', $seller['0']['orders']);
		echo $this->Html->tag('tr', $return);
	}
	$return = $this->Html->tag('td', __('Totale', true));
	$return .= $this->Html->tag('td', $this->Number->currency($granTotalPrice, 'EUR'));
	$return .= $this->Html->tag('td', $granTotalOrders);
	echo $this->Html->tag('tr', $return);
	?>
	</table>

	<?php if(!empty($totalBySellerLastYear)): ?>
	<h3>Spesa totale per produttore nel <?php echo date('Y', strtotime($year . ' -1 year')); ?></h3>
	<table>
		<tr>
			<th>Produttore</th>
			<th>Spesa</th>
			<th>N° di ordini</th>
		</tr>
	<?php
	$granTotalPrice = 0;
	$granTotalOrders = 0;
	foreach($totalBySellerLastYear as $seller) {
		$return = $this->Html->tag('td', $seller['Seller']['name']);
		$return .= $this->Html->tag('td', $this->Number->currency($seller['0']['total'], 'EUR') );
		$granTotalPrice += $seller['0']['total'];
		$granTotalOrders += $seller['0']['orders'];
		$return .= $this->Html->tag('td', $seller['0']['orders']);
		echo $this->Html->tag('tr', $return);
	}
	$return = $this->Html->tag('td', __('Totale', true));
	$return .= $this->Html->tag('td', $this->Number->currency($granTotalPrice, 'EUR'));
	$return .= $this->Html->tag('td', $granTotalOrders);
	echo $this->Html->tag('tr', $return);
	?>
	</table>
	<?php endif; ?>

	<br>

	<h3>Totale mensile per produttore nel <?php echo $year; ?></h3>
	<?php $monthlySellerCalendar = array(); ?>
	<?php foreach($monthlyBySeller as $seller): ?>
	<?php if(!empty($seller['months'])): ?>
	<h4><?php echo $seller['name'] ?></h4>
	<div class="item">
		<?php
		if(!empty($seller['months'])):
			foreach($seller['months'] as $month => $value): 
			$monthlySellerCalendar[$month][$seller['name']] = $value;
			?>

			<div class="item-name"><?php echo __(monthToString($month), true); ?></div>
			<div class="item-value"><?php echo $this->Number->currency($value, 'EUR'); ?> </div>
			
		<?php 
			endforeach;
		else:
			echo $this->Html->div('item-name', '&nbsp;');
			echo $this->Html->div('item-value', __('Nessun acquisto', true));
		endif;
		?>
	</div>
	<?php endif; ?>
	<?php endforeach; ?>
	
	<br>

	<h3>Calendario mensile per produttore nel <?php echo $year; ?></h3>
	<?php ksort($monthlySellerCalendar); ?>
	<?php foreach(($monthlySellerCalendar) as $month => $sellers): ?>
	<h4><?php echo __(monthToString($month), true); ?></h4>
	<div class="item">
		<?php foreach($sellers as $sellerName => $value): ?>
			<div class="item-name"><?php echo $sellerName; ?></div>
			<div class="item-value"><?php echo $this->Number->currency($value, 'EUR'); ?> </div>
		<?php endforeach; ?>
	</div>
	<?php endforeach; ?>

</div>
<div class="actions">
	<ul>
		<li><?php echo $this->Html->link(__('Pannello strumenti', true), array('controller' => 'tools')); ?></li>
		<li><?php echo $this->Html->link(__('Statistiche per utente', true), array('controller' => 'statistics', 'action' => 'admin_monthly_by_user')); ?></li>
	</ul>
</div>