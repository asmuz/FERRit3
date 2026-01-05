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

JHtml::addIncludePath(JPATH_COMPONENT.'/helpers/html');
JHtml::_('bootstrap.tooltip');
JHtml::_('behavior.multiselect');
JHtml::_('formbehavior.chosen', 'select');

// Import CSS
$document = JFactory::getDocument();
$document->addStyleSheet('components/com_ferrit/assets/css/referrers.css');

$user	= JFactory::getUser();
$userId	= $user->get('id');
$listOrder	= $this->state->get('list.ordering');
$listDirn	= $this->state->get('list.direction');
$canOrder	= $user->authorise('core.edit.state', 'com_ferrit');
$saveOrder	= $listOrder == 'a.ordering';
if ($saveOrder)
{
	$saveOrderingUrl = 'index.php?option=com_ferrit&task=withdraws.saveOrderAjax&tmpl=component';
	JHtml::_('sortablelist.sortable', 'withdrawList', 'adminForm', strtolower($listDirn), $saveOrderingUrl);
}
$sortFields = $this->getSortFields();
?>
<script type="text/javascript">
	Joomla.orderTable = function() {
		table = document.getElementById("sortTable");
		direction = document.getElementById("directionTable");
		order = table.options[table.selectedIndex].value;
		if (order != '<?php echo $listOrder; ?>') {
			dirn = 'asc';
		} else {
			dirn = direction.options[direction.selectedIndex].value;
		}
		Joomla.tableOrdering(order, dirn, '');
	}

</script>

<?php
//Joomla Component Creator code to allow adding non select list filters
if (!empty($this->extra_sidebar)) {
    $this->sidebar .= $this->extra_sidebar;
}
?>

<form action="<?php echo JRoute::_('index.php?option=com_ferrit&view=withdraws'); ?>" method="post" name="adminForm" id="adminForm" class="js-stools-form">

	<div id="j-sidebar-container" class="span2">
		<?php echo $this->sidebar; ?>
        <div class="filter-select hidden-phone">
        <label for="filter_date_from"><?php echo JText::_('COM_FERRIT_DATE_FROM'); ?></label>
        <?php
        echo JHTML::calendar($this->state->get('filter.date_from'),'filter_date_from', 'filter_date_from', '%Y-%m-%d',array('size'=>'8','maxlength'=>'10' ));
        ?>
        <hr class="hr-condensed" />
        <label for="filter_date_to"><?php echo JText::_('COM_FERRIT_DATE_TO'); ?></label>
        <?php
        echo JHTML::calendar($this->state->get('filter.date_to'),'filter_date_to', 'filter_date_to', '%Y-%m-%d',array('size'=>'8','maxlength'=>'10' ));
        ?>
        <hr class="hr-condensed" />
        <div class="btn-wrapper input-append">

            <button type="submit" class="btn hasTooltip" title="<?php echo JHtml::tooltipText('COM_FERRIT_JSEARCH_FILTER_SUBMIT'); ?>">
                <i class="icon-search"></i>
            </button>
        </div>
<!--
        <div class="btn-wrapper">
            <button type="button" class="btn hasTooltip js-stools-btn-clear" title="<?php echo JHtml::tooltipText('COM_FERRIT_JSEARCH_FILTER_CLEAR'); ?>">
                <?php echo JText::_('COM_FERRIT_JSEARCH_FILTER_CLEAR');?>
            </button>
        </div> -->
    </div>
	</div>
	<div id="j-main-container" class="span10">

    
		<div id="filter-bar" class="btn-toolbar">


			<div class="btn-group pull-right hidden-phone">
				<label for="limit" class="element-invisible"><?php echo JText::_('COM_FERRIT_JFIELD_PLG_SEARCH_SEARCHLIMIT_DESC');?></label>
				<?php echo $this->pagination->getLimitBox(); ?>
			</div>
			<div class="btn-group pull-right hidden-phone">
				<label for="directionTable" class="element-invisible"><?php echo JText::_('COM_FERRIT_JFIELD_ORDERING_DESC');?></label>
				<select name="directionTable" id="directionTable" class="input-medium" onchange="Joomla.orderTable()">
					<option value=""><?php echo JText::_('COM_FERRIT_JFIELD_ORDERING_DESC');?></option>
					<option value="asc" <?php if ($listDirn == 'asc') echo 'selected="selected"'; ?>><?php echo JText::_('COM_FERRIT_JGLOBAL_ORDER_ASCENDING');?></option>
					<option value="desc" <?php if ($listDirn == 'desc') echo 'selected="selected"'; ?>><?php echo JText::_('COM_FERRIT_JGLOBAL_ORDER_DESCENDING');?></option>
				</select>
			</div>
			<div class="btn-group pull-right">
				<label for="sortTable" class="element-invisible"><?php echo JText::_('COM_FERRIT_JGLOBAL_SORT_BY');?></label>
				<select name="sortTable" id="sortTable" class="input-medium" onchange="Joomla.orderTable()">
					<option value=""><?php echo JText::_('COM_FERRIT_JGLOBAL_SORT_BY');?></option>
					<?php echo JHtml::_('select.options', $sortFields, 'value', 'text', $listOrder);?>
				</select>
			</div>
		</div>
        <hr />        
		<div class="clearfix"> </div>
		<table class="table table-bordered table-striped" id="withdrawList">
			<thead>
				<tr>

					<th width="1%" class="hidden-phone">
						<input type="checkbox" name="checkall-toggle" value="" title="<?php echo JText::_('COM_FERRIT_JGLOBAL_CHECK_ALL'); ?>" onclick="Joomla.checkAll(this)" />
					</th>
                    <th>
                        <?php echo JHtml::_('grid.sort', 'COM_FERRIT_USER', 'a.user_id', $listDirn, $listOrder); ?>
                    </th>
                    <th>
                        <?php echo JHtml::_('grid.sort', 'COM_FERRIT_PAYMENT_SYSTEM', 'ps.id', $listDirn, $listOrder); ?>
                    </th>
                    <th>
                        <?php echo JText::_('COM_FERRIT_ACCOUNT_NUM' ); ?>
                    </th>
                    <th >
                        <?php echo JHtml::_('grid.sort', 'COM_FERRIT_SUM', 'a.sum', $listDirn, $listOrder); ?>
                    </th>


					<th width="1%" class="nowrap center">
						<?php echo JHtml::_('grid.sort', 'COM_FERRIT_JSTATUS', 'a.payed', $listDirn, $listOrder); ?>
					</th>
                    <th class="date nowrap center">
                        <?php echo JHtml::_('grid.sort', 'COM_FERRIT_CDATE', 'a.created', $listDirn, $listOrder); ?>
                    </th>

                    
                    
                    
                <?php if (isset($this->items[0]->id)): ?>
					<th width="1%" class="nowrap center hidden-phone">
						<?php echo JHtml::_('grid.sort', 'COM_FERRIT_JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?>
					</th>
                <?php endif; ?>
				</tr>
			</thead>
			<tfoot>
                <?php 
                if(isset($this->items[0])){
                    $colspan = count(get_object_vars($this->items[0]));
                }
                else{
                    $colspan = 10;
                }
            ?>
			<tr>
				<td colspan="<?php echo $colspan ?>">
					<?php echo $this->pagination->getListFooter(); ?>
				</td>
			</tr>
			</tfoot>
			<tbody>
			<?php foreach ($this->items as $i => $item) :
				$ordering   = ($listOrder == 'a.ordering');
                $canCreate	= $user->authorise('core.create',		'com_ferrit');
                $canEdit	= $user->authorise('core.edit',			'com_ferrit');
                $canCheckin	= $user->authorise('core.manage',		'com_ferrit');
                $canChange	= $user->authorise('core.edit.state',	'com_ferrit');
				?>
				<tr class="row<?php echo $i % 2; ?>">
                    
                <?php if (isset($this->items[0]->ordering)): ?>
					<td class="order nowrap center hidden-phone">
					<?php if ($canChange) :
						$disableClassName = '';
						$disabledLabel	  = '';
						if (!$saveOrder) :
							$disabledLabel    = JText::_('COM_FERRIT_JORDERINGDISABLED');
							$disableClassName = 'inactive tip-top';
						endif; ?>
						<span class="sortable-handler hasTooltip <?php echo $disableClassName?>" title="<?php echo $disabledLabel?>">
							<i class="icon-menu"></i>
						</span>
						<input type="text" style="display:none" name="order[]" size="5" value="<?php echo $item->ordering;?>" class="width-20 text-area-order " />
					<?php else : ?>
						<span class="sortable-handler inactive" >
							<i class="icon-menu"></i>
						</span>
					<?php endif; ?>
					</td>
                <?php endif; ?>
					<td class="hidden-phone">
						<?php echo JHtml::_('grid.id', $i, $item->id); ?>
					</td>
                    <td><?php echo $item->user_name; ?>(<?php echo $item->user_login; ?>)</td>
                    <td><?php echo $item->payment_system; ?></td>
                    <td><?php echo $item->account; ?></td>
                    <td><?php echo FerritHelper::format_currency($item->sum); ?></td>
					<td class="center">
                        <?php
                        if ($item->payed == 0) {
                            $icon_text = JText::_('COM_FERRIT_MARK_PAYED');
                            $action = 'makePayed';
                            $icon_class='unpayed';
                        } else {
                            $icon_text = JText::_('COM_FERRIT_MARK_UNPAYED');
                            $action = 'makeUnPayed';
                            $icon_class='payed';
                        }
                        ?>
                        <a class="btn btn-micro hasTooltip" href="javascript:void(0);"
                           onclick="return listItemTask('cb<?php echo $i; ?>','withdraws.<?php echo ($action); ?>')" title="" data-original-title="<?php echo $icon_text; ?>">
                            <i class="icon-<?php echo($icon_class); ?>"></i>
                        </a>
					</td>
                    <td>
                        <?php echo(JHtml::date($item->created, 'COM_FERRIT_DATE_FORMAT_LC2') ); ?>
                    </td>

					<td class="center hidden-phone">
						<?php echo (int) $item->id; ?>
					</td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<input type="hidden" name="task" value="" />
		<input type="hidden" name="boxchecked" value="0" />
		<input type="hidden" name="filter_order" value="<?php echo $listOrder; ?>" />
		<input type="hidden" name="filter_order_Dir" value="<?php echo $listDirn; ?>" />
		<?php echo JHtml::_('form.token'); ?>
	</div>
</form>        

		
