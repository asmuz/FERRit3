<?php
defined('_JEXEC') or die;

?>
<div class="page-menu">
    <?php echo $this->menu->render(); ?>
</div>
<div class="page-header">
<h1>
<img src="<?php echo JUri::root(TRUE); ?>/components/com_ferrit/assets/img/wallet.png" />
<?php echo JText::_('COM_FERRIT_TITLE_LIST_VIEW_MY_PROFILE'); ?>
</h1>
</div>
<form method="post" action="<?php echo JRoute::_('index.php?option=com_ferrit') ?>" id="adminForm" name="adminForm">
    <?php echo $this->toolbar; ?>
    <?php echo $this->form->getControlGroup('paymentsystems'); ?>

    <?php echo JHtml::_('form.token');?>
    <input type="hidden" name="task" value="" />
    <input type="hidden" name="option" value="com_ferrit">
</form>
<div class="clearfix"></div>