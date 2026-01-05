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
$sortFields = $this->getSortFields();
?>
<?php

if (!empty($this->extra_sidebar)) {
    $this->sidebar .= $this->extra_sidebar;
}
?>

<style>
tr.group2 {background-color: #f9f9f9;}
tr.group1 {background-color: #fff;}
</style>

<form action="<?php echo JRoute::_('index.php?option=com_ferrit&view=transactions'); ?>" method="post" name="adminForm" id="adminForm">
<?php if(!empty($this->sidebar)): ?>
	<div id="j-sidebar-container" class="span2">
		<?php echo $this->sidebar; ?>
	</div>
	<div id="j-main-container" class="span10">
<?php else : ?>
	<div id="j-main-container">
<?php endif;?>
    
		<div id="filter-bar" class="btn-toolbar">


			<div class="btn-group pull-right hidden-phone">
				<label for="limit" class="element-invisible"><?php echo JText::_('JFIELD_PLG_SEARCH_SEARCHLIMIT_DESC');?></label>
				<?php echo $this->pagination->getLimitBox(); ?>
			</div>
			<div class="btn-group pull-right hidden-phone">
				<label for="directionTable" class="element-invisible"><?php echo JText::_('JFIELD_ORDERING_DESC');?></label>
				<select name="directionTable" id="directionTable" class="input-medium" onchange="Joomla.orderTable()">
					<option value=""><?php echo JText::_('JFIELD_ORDERING_DESC');?></option>
					<option value="asc" <?php if ($listDirn == 'asc') echo 'selected="selected"'; ?>><?php echo JText::_('JGLOBAL_ORDER_ASCENDING');?></option>
					<option value="desc" <?php if ($listDirn == 'desc') echo 'selected="selected"'; ?>><?php echo JText::_('JGLOBAL_ORDER_DESCENDING');?></option>
				</select>
			</div>
			<div class="btn-group pull-right">

				<label for="sortTable" class="element-invisible"><?php echo JText::_('JGLOBAL_SORT_BY');?></label>
				<select name="sortTable" id="sortTable" class="input-medium" onchange="Joomla.orderTable()">
					<option value=""><?php echo JText::_('JGLOBAL_SORT_BY');?></option>
					<?php echo JHtml::_('select.options', $sortFields, 'value', 'text', $listOrder);?>
				</select>
			</div>
		</div>
        <hr />        
		<div class="clearfix"> </div>

		<table class="table table-bordered table-striped1" id="userList">
			<thead>
				<tr>
					<th width="1%" class="hidden-phone">
						<input type="checkbox" name="checkall-toggle" value="" title="<?php echo JText::_('JGLOBAL_CHECK_ALL'); ?>" onclick="Joomla.checkAll(this)" />
					</th>
                <?php if (isset($this->items[0]->id)): ?>
					<th width="1%" class="nowrap center hidden-phone">
						<?php echo JHtml::_('grid.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?>
					</th>
                <?php endif; ?>

                    <th><?php echo JHtml::_('grid.sort', 'COM_FERRIT_USERGROUP_NAME', 'ug.title', $listDirn, $listOrder); ?></th>
                    <th>
                        <?php echo  JHtml::_('grid.sort', JText::_('COM_FERRIT_NAME') . '('.
                            JText::_('COM_FERRIT_USERNAME'). ')', 'u.name', $listDirn, $listOrder); ?>
                    </th>
                    <!--<th><?php echo  JHtml::_('grid.sort', 'COM_FERRIT_PARENT_USERNAME', 'pu.name', $listDirn, $listOrder); ?></th>-->
                    <th><?php echo  JHtml::_('grid.sort', 'COM_FERRIT_LEVEL', 'a.level', $listDirn, $listOrder); ?></th>
                    <th><?php echo  JHtml::_('grid.sort', 'COM_FERRIT_TRANSACTION_WAGE', 'a.sum', $listDirn, $listOrder); ?></th>
                    <th><?php echo  JHtml::_('grid.sort', 'COM_FERRIT_TRANSACTION_SUM', 'a.purchase_sum', $listDirn, $listOrder); ?></th>
                    <th><?php echo JText::_('COM_FERRIT_PURCHASE_ID') ?></th>
                    <th><?php echo  JText::_('COM_FERRIT_TRANSACTION_CLIENT'); ?></th>
                    <th><?php echo  JText::_('COM_FERRIT_TRANSACTION_ITEMS'); ?></th>
                    <th><?php echo  JHtml::_('grid.sort', 'COM_FERRIT_COMPONENT', 'a.plugin', $listDirn, $listOrder); ?></th>
                    <th><?php echo  JHtml::_('grid.sort', 'COM_FERRIT_TRANSACTION_DATE', 'a.created', $listDirn, $listOrder); ?></th>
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
					<?php
                    echo $this->pagination->getListFooter(); ?>
				</td>
			</tr>
			</tfoot>
			<tbody>

			<?php $old =0; $class = 'group1'; foreach ($this->items as $i => $item) :
				$ordering   = ($listOrder == 'a.ordering');
                $canCreate	= $user->authorise('core.create',		'com_ferrit');
                $canEdit	= $user->authorise('core.edit',			'com_ferrit');
                $canCheckin	= $user->authorise('core.manage',		'com_ferrit');
                $canChange	= $user->authorise('core.edit.state',	'com_ferrit');

                $new       = $item->purchase_id;
                   
				?>
                <?php if ($new <> $old) {
                            if      ($class == 'group1') {$class = 'group2';}
                            elseif  ($class == 'group2'){$class = 'group1';}
                            }; 
                ?>
				<tr class="row<?php echo $i % 2; ?> <?php echo $class ?>">
                    <td class="center hidden-phone">
                        <?php echo JHtml::_('grid.id', $i, $item->id); ?>
                    </td>
                    <td class="center hidden-phone">
                        <?php echo (int) $item->id; ?>
                    </td>
                    <td>
                        <?php echo $item->usergroup_name; ?>
                    </td>
                    <td>
                        <?php if($item->user_id) { ?>
                           <b><?php echo $item->user_name; ?></b> (<?php echo $item->user_username; ?>)
                        <?php } else {?>
                            <?php echo JText::_('COM_FERRIT_SYSTEM_COMISSION'); ?>
                        <?php } ?>
                    </td>

                    <!--<td><?php if($item->parent_id > 1){ echo $item->parent_name; ?>(<?php echo $item->parent_username; ?>)<?php } ?></td>-->
                    <td>
                        <?php if ($item->level > 0) {
                            echo $item->level;
                        }  elseif ($item->level == -1){

                            echo JText::_('COM_FERRIT_AUTHORS_WAGE');
                        } elseif ($item->level == -2){
                            echo JText::_('COM_FERRIT_SYSTEM_COMISSION');
                        };
                        ?>
                    </td>
                    <td style="font-weight: bold; text-align: right; background-color: #dff0d8;"><?php
                        if ($item->registration_bonus != 0.0){
                            $sum = $item->registration_bonus;
                        } else {
                            $sum = $item->sum;
                        }
                        echo FerritHelper::format_currency($sum); ?></td>
                    <td><?php  echo FerritHelper::format_currency($item->purchase_sum); ?></td>
                    <td><?php echo $item->purchase_id ?></td>
                    <td><b><?php if (is_object($item->order)) echo JFactory::getUser($item->order->user_id)->name; ?></b></td>
                    <?php
//                    $dispatcher = JEventDispatcher::getInstance();
//                    JPluginHelper::importPlugin('system');
//                    $dispatcher->trigger('onItemAdminLinkRequest', array('com_ferrit.transaction', &$item));
                    ?>
                    <td><?php if(is_object($item->order) && $item->order->adminLink) {?>
                            <a target="_blank" href="<?php echo $item->order->adminLink; ?>">
                        <?php } ?>
                        <?php if (is_object($item->order)) echo implode(', ', $item->order->product_names);  ?>

                        <?php if($item->note) echo $item->note; ?>
                        <?php if($item->registration_bonus != 0.0){
                            $reg_user = JFactory::getUser($item->registration_user_id);
                            echo JText::sprintf('COM_FERRIT_PAYMENT_FOR_USER_REGISTRATION', $reg_user->username, $reg_user->name);
                        } ?>
                        <?php if($item->adminLink) {?>
                            </a>
                        <?php } ?>
                    </td>
                    <td><?php echo $item->plugin; ?></td>
                    <td><?php echo JFactory::getDate($item->created)->format(JText::_('DATE_FORMAT_LC2')); ?></td>                    
                </tr>
				<?php $old = $new; endforeach; ?>
			</tbody>
		</table>

		<input type="hidden" name="task" value="" />
		<input type="hidden" name="boxchecked" value="0" />
		<input type="hidden" name="filter_order" value="<?php echo $listOrder; ?>" />
		<input type="hidden" name="filter_order_Dir" value="<?php echo $listDirn; ?>" />
		<?php echo JHtml::_('form.token'); ?>
	</div>
</form>        

		
