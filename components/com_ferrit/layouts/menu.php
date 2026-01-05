<?php
defined('_JEXEC') or die();

$view = JFactory::getApplication()->input->getCmd('view');
$img_url =  JUri::root(TRUE).'/components/com_ferrit/assets/img/';
?>
<style>
.ferrit a.brand,
.ferrit li {line-height: 21px;}
.ferrit a.brand img{width: 48px;}
</style>
<div class="navbar ferrit">
	<div class="navbar-inner">
		<a class="brand" href="<?php echo JRoute::_('index.php?option=com_ferrit&view=dashboard')?>"><img src="<?php echo $img_url; ?>dashboard.png" align="absmiddle"/> <strong>FERRit!</strong></a>
		<ul class="nav center">
		<li class="<?php echo($view == 'mygraphs' ? 'active' : NULL); ?>">
			<a href="<?php echo JRoute::_('index.php?option=com_ferrit&view=mygraphs') ?>">
				<img src="<?php echo $img_url; ?>structure-small.png" align="absmiddle"/><br /><?php echo JText::_('COM_FERRIT_DASH_NET') ?></a></li>
		<li class="<?php echo($view == 'mywithdraws' ? 'active' : NULL); ?>">
			<a href="<?php echo JRoute::_('index.php?option=com_ferrit&view=mywithdraws') ?>">
				<img src="<?php echo $img_url; ?>abacus-small.png" align="absmiddle"/><br /><?php echo JText::_('COM_FERRIT_DASH_HISTORY') ?></a></li>
		<li class="<?php echo($view == 'profile' ? 'active' : NULL); ?>">
			<a href="<?php echo JRoute::_('index.php?option=com_ferrit&view=profile') ?>">
				<img src="<?php echo $img_url; ?>wallet-small.png" align="absmiddle"/><br /><?php echo JText::_('COM_FERRIT_DASH_WALLETS') ?></a></li>                
		<li class="<?php echo($view == 'mywithdrawform' ? 'active' : NULL); ?>">
			<a href="<?php echo JRoute::_('index.php?option=com_ferrit&view=mywithdrawform&layout=edit') ?>">
				<img src="<?php echo $img_url; ?>megaphone-small.png" align="absmiddle"/><br /><?php echo JText::_('COM_FERRIT_DASH_REQUEST') ?></a></li>

			<li class="dropdown <?php echo(in_array($view, array('usergroups', 'users', 'campaigns', 'withdraws', 'emimports', 'emlist', 'emhistory')) ? 'active' : NULL); ?>">
				<a href="#" class="dropdown-toggle" data-toggle="dropdown">
                    <img src="<?php echo $img_url; ?>settings-small.png" align="absmiddle"/><br />Админ <i class="caret"></i>
				</a>
				<ul class="dropdown-menu">
					<li class="<?php echo($view == 'usergroups' ? 'uk-active' : NULL); ?>">
						<a href="<?php echo JRoute::_('index.php?option=com_ferrit&view=usergroups') ?>">
							<img src="<?php echo $img_url; ?>groups-small.png" align="absmiddle"/> <?php echo JText::_('COM_FERRIT_DASH_GROUPS') ?></a></li>
					<li class="<?php echo($view == 'users' ? 'uk-active' : NULL); ?>">
						<a href="<?php echo JRoute::_('index.php?option=com_ferrit&view=users') ?>">
							<img src="<?php echo $img_url; ?>suit-small.png" align="absmiddle"/> <?php echo JText::_('COM_FERRIT_DASH_USERS') ?></a></li>
					<li class="<?php echo($view == 'campaigns' ? 'uk-active' : NULL); ?>">
						<a href="<?php echo JRoute::_('index.php?option=com_ferrit&view=campaigns') ?>">
							<img src="<?php echo $img_url; ?>campaigns-small.png" align="absmiddle"/> <?php echo JText::_('COM_FERRIT_DASH_CAMPAIGNS') ?></a></li>
					<li class="<?php echo($view == 'withdraws' ? 'uk-active' : NULL); ?>">
						<a href="<?php echo JRoute::_('index.php?option=com_ferrit&view=withdraws') ?>">
							<img src="<?php echo $img_url; ?>light-small.png" align="absmiddle"/> <?php echo JText::_('COM_FERRIT_DASH_REQUESTS') ?></a></li>
<!--				<li class="divider"></li>-->
				</ul>

			</li>
		</ul>
	</div>
</div>
