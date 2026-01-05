<?php
/**
 * @version     1.0.0
 * @package     com_ferrit
 * @copyright   © 2014. Все права защищены.
 * @license     GNU General Public License версии 2 или более поздней; Смотрите LICENSE.txt
 * @author      Alexander <alx.polyakov@gmail.com> - http://alx-pc.no-ip.org/
 */
// no direct access
defined('_JEXEC') or die;

//Load admin language file
$lang = JFactory::getLanguage();
$lang->load('com_ferrit', JPATH_ADMINISTRATOR);
$canEdit = JFactory::getUser()->authorise('core.edit', 'com_ferrit');
if (!$canEdit && JFactory::getUser()->authorise('core.edit.own', 'com_ferrit')) {
	$canEdit = JFactory::getUser()->id == $this->item->created_by;
}
?>
<?php if ($this->item) : ?>

    <div class="item_fields">
        <table class="table">
            <tr>
			<th><?php echo JText::_('COM_FERRIT_FORM_LBL_WITHDRAW_ID'); ?></th>
			<td><?php echo $this->item->id; ?></td>
</tr>
<tr>
			<th><?php echo JText::_('COM_FERRIT_FORM_LBL_WITHDRAW_STATE'); ?></th>
			<td>
			<i class="icon-<?php echo ($this->item->state == 1) ? 'publish' : 'unpublish'; ?>"></i></td>
</tr>
<tr>
			<th><?php echo JText::_('COM_FERRIT_FORM_LBL_WITHDRAW_SUM'); ?></th>
			<td><?php echo $this->item->sum; ?></td>
</tr>
<tr>
			<th><?php echo JText::_('COM_FERRIT_FORM_LBL_WITHDRAW_PAYED'); ?></th>
			<td><?php echo $this->item->payed; ?></td>
</tr>

        </table>
    </div>
    <?php if($canEdit && $this->item->checked_out == 0): ?>
		<a class="btn" href="<?php echo JRoute::_('index.php?option=com_ferrit&task=withdraw.edit&id='.$this->item->id); ?>"><?php echo JText::_("COM_FERRIT_EDIT_ITEM"); ?></a>
	<?php endif; ?>
								<?php if(JFactory::getUser()->authorise('core.delete','com_ferrit')):?>
									<a class="btn" href="<?php echo JRoute::_('index.php?option=com_ferrit&task=withdraw.remove&id=' . $this->item->id, false, 2); ?>"><?php echo JText::_("COM_FERRIT_DELETE_ITEM"); ?></a>
								<?php endif; ?>
    <?php
else:
    echo JText::_('COM_FERRIT_ITEM_NOT_LOADED');
endif;
?>
