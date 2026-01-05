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

JHtml::addIncludePath(JPATH_COMPONENT . '/helpers/html');
JHtml::_('bootstrap.tooltip');
JHtml::_('behavior.multiselect');
JHtml::_('formbehavior.chosen', 'select');


$user = JFactory::getUser();
$userId = $user->get('id');
$listOrder = $this->state->get('list.ordering');
$listDirn = $this->state->get('list.direction');
$canCreate = $user->authorise('core.create', 'com_ferrit');
$canEdit = $user->authorise('core.edit', 'com_ferrit');
$canCheckin = $user->authorise('core.manage', 'com_ferrit');
$canChange = $user->authorise('core.edit.state', 'com_ferrit');
$canDelete = $user->authorise('core.delete', 'com_ferrit');
?>
<div class="page-menu">
    <?php echo $this->menu->render(); ?>
</div>
<div class="page-header">
<h1>
<img src="<?php echo JUri::root(TRUE); ?>/components/com_ferrit/assets/img/abacus.png" />
<?php echo JText::_('COM_FERRIT_MYWITHDRAWS_TITLE'); ?>
</h1>
</div>

<div class="row-fluid">

<div class="well span6">
    <h3><?php echo JText::sprintf('COM_FERRIT_YOUR_TOTAL_WAGE_IS',
                FerritHelper::format_currency($this->total_wage)).JText::_('COM_FERRIT_CURRENCY'); ?></h3>
    <?php echo JText::sprintf('COM_FERRIT_TOTAL_WIDRAWS_PAYED',
            FerritHelper::format_currency($this->total_widtaws->payed_sum)).JText::_('COM_FERRIT_CURRENCY'); ?><br />
    <?php echo JText::sprintf('COM_FERRIT_TOTAL_WIDRAWS_IN_QUEUE',
            FerritHelper::format_currency($this->total_widtaws->unpayed_sum)).JText::_('COM_FERRIT_CURRENCY'); ?>

</ul>

</div>

<div class="well span6">

<h3><?php echo JText::sprintf('COM_FERRIT_TOTAL_WIDRAWS_AVAILABLE',
            FerritHelper::format_currency($this->total_wage - ($this->total_widtaws->payed_sum + $this->total_widtaws->unpayed_sum))).JText::_('COM_FERRIT_CURRENCY'); ?></h3>
        <a href="<?php echo JRoute::_('index.php?option=com_ferrit&task=mywithdrawform.edit&id=0', false, 2); ?>"
           class="btn btn-success btn-small"><i
                class="icon-plus"></i> <?php echo JText::_('COM_FERRIT_ADD_ITEM'); ?></a>

    <?php
    if (count($this->payment_systems)) {
        ?>
        <a href="<?php echo JRoute::_('index.php?option=com_ferrit&view=profile') ?>" class="btn btn-small"><i
                class="icon-edit"></i><?php echo JText::_('COM_FERRIT_FILL_PAYMENTSYSTEM_EDIT') ?></a>
    <?php } ?>
</div>

</div>    
<hr />

<form action="<?php echo JRoute::_('index.php?option=com_ferrit&view=withdraws'); ?>" method="post" name="adminForm" id="adminForm">

    

    <table class="table table-bordered table-striped" id = "withdrawList" >
        <thead >
            <tr >

                <th class="nowrap center date">
                    <?php echo JText::_('COM_FERRIT_DATE'); ?>
                </th>

                <th class="nowrap center">
                    <?php echo JText::_('COM_FERRIT_SUM'); ?>
                </th>
                <th class="nowrap center">
                    <?php echo JText::_('COM_FERRIT_PAYMENT_SYSTEM'); ?>
                </th>
                <th class="nowrap center">
                    <?php echo JText::_('COM_FERRIT_ACCONUT_NUM'); ?>
                </th>
                <th class="nowrap center">
                    <?php echo JText::_('COM_FERRIT_STATUS'); ?>
                </th>
                <th width="1%" class="nowrap center hidden-phone">
                    <?php echo JHtml::_('grid.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?>
                </th>
        </tr>
    </thead>
    <tfoot>
    <tr>
        <td colspan="<?php echo isset($this->items[0]) ? count(get_object_vars($this->items[0])) : 10; ?>">
            <?php echo $this->pagination->getListFooter(); ?>
        </td>
    </tr>
    </tfoot>
    <tbody>
    <?php foreach ($this->items as $i => $item) : ?>


        <tr class="row<?php echo $i % 2; ?>">
            <td>
                <?php echo JHtml::date($item->created, JText::_('DATE_FORMAT_LC2')); ?>
            </td>
            <td>
                <?php echo FerritHelper::format_currency($item->sum); ?>
            </td>
            <td>
                <?php echo $item->payment_system; ?>
            </td>
            <td>
                <?php echo $item->account; ?>
            </td>
            <td>
                <?php if ($item->payed == 1) {

                    $img = JHtml::image('components/com_ferrit/assets/img/money_add.png' , JText::_('COM_FERRIT_NOT_PAYED'));
                }

                else {
                    $img =  JHtml::image('components/com_ferrit/assets/img/money_delete.png', JText::_('COM_FERRIT_PAYED'));

                    $img = JHtml::image('components/com_ferrit/assets/img/money_add.png' , JText::_('NOT_PAYED'));
                }

                echo $img;
                ?>

            </td>
            <td>
                <?php echo $item->id; ?>
                <?php if ($item->payed == 0) { ?>

                    <span class="delete-button" data-item-id="<?php echo $item->id ?>"><?php echo(JText::_('COM_FERRIT_DELETE')); ?></span>
                    <span class="edit-button" data-item-id="<?php echo $item->id ?>"><?php echo(JText::_('COM_FERRIT_EDIT')); ?></span>
                <?php } ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    </table>


    <input type="hidden" id="id" value="">

    <input type="hidden" name="task" value="" id="task"/>
    <input type="hidden" name="boxchecked" value="0"/>
    <input type="hidden" name="filter_order" value="<?php echo $listOrder; ?>"/>
    <input type="hidden" name="filter_order_Dir" value="<?php echo $listDirn; ?>"/>
    <?php echo JHtml::_('form.token'); ?>
</form>
<div class="clearfix"></div>
<script type="text/javascript">

    jQuery(document).ready(function () {
        jQuery('.delete-button').click(deleteItem);
    });

    jQuery(document).ready(function () {
        jQuery('.edit-button').click(editItem);
    });

    function deleteItem() {
        var item_id = jQuery(this).attr('data-item-id');

        if (confirm("<?php echo JText::_('COM_FERRIT_DELETE_MESSAGE'); ?>")) {

            //window.location.href = '<?php echo JRoute::_('index.php?option=com_ferrit&task=mywithdrawform.remove', false) ?>&id=' + item_id;
            jQuery('#id').attr('name', 'id');
            jQuery('#id').val(item_id);
            jQuery('#task').val('mywithdrawform.remove');
            document.adminForm.submit();
        }
    }
    function editItem() {
        var item_id = jQuery(this).attr('data-item-id');
        jQuery('#id').attr('name', 'id');
        jQuery('#id').val(item_id);
        jQuery('#task').val('mywithdrawform.edit');
        document.adminForm.submit();


    }

</script>


