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
JHtml::_('behavior.tooltip');
JHtml::_('behavior.formvalidation');
JHtml::_('formbehavior.chosen', 'select');
JHtml::_('behavior.keepalive');

// Import CSS
$document = JFactory::getDocument();
$document->addStyleSheet('components/com_ferrit/assets/css/referrers.css');
?>
<script type="text/javascript">
    js = jQuery.noConflict();
    js(document).ready(function() {
        js('#jform_parent_id option[value="<?php echo $this->item->id ?>"]').attr('disabled', true);
        js('#jform_parent_id option[value="<?php echo $this->item->id ?>"]').trigger("liszt:updated");
    });

    Joomla.submitbutton = function(task)
    {
        if (task == 'user.cancel') {
            Joomla.submitform(task, document.getElementById('user-form'));
        }
        else {
            
            if (task != 'user.cancel' && document.formvalidator.isValid(document.id('user-form'))) {
                
                Joomla.submitform(task, document.getElementById('user-form'));
            }
            else {
                alert('<?php echo $this->escape(JText::_('JGLOBAL_VALIDATION_FORM_FAILED')); ?>');
            }
        }
    }
</script>

<form action="<?php echo JRoute::_('index.php?option=com_ferrit&layout=edit&id=' . (int) $this->item->id); ?>" method="post" enctype="multipart/form-data" name="adminForm" id="user-form" class="form-validate">
    <div class="form-horizontal">
        <div class="row-fluid">
            <div class="span12 form-horizontal">
                <fieldset class="adminform">
                    <?php echo $this->form->getControlGroup('parent_id'); ?>
                    <?php echo $this->form->getControlGroup('usergroup_id'); ?>
                    <?php echo $this->form->getControlGroup('balance_adjust_value'); ?>
                    <?php echo $this->form->getControlGroup('balance_adjust_note'); ?>
                    <?php echo $this->form->getControlGroup('user_id'); ?>


                    <input type="hidden" name="jform[id]" value="<?php echo $this->item->id; ?>" />
				<input type="hidden" name="jform[ordering]" value="<?php echo $this->item->ordering; ?>" />
				<input type="hidden" name="jform[state]" value="<?php echo $this->item->state; ?>" />
				<input type="hidden" name="jform[checked_out]" value="<?php echo $this->item->checked_out; ?>" />
				<input type="hidden" name="jform[checked_out_time]" value="<?php echo $this->item->checked_out_time; ?>" />

				<?php if(empty($this->item->created_by)){ ?>
					<input type="hidden" name="jform[created_by]" value="<?php echo JFactory::getUser()->id; ?>" />

				<?php } 
				else{ ?>
					<input type="hidden" name="jform[created_by]" value="<?php echo $this->item->created_by; ?>" />

				<?php } ?>
                </fieldset>
            </div>
        </div>
        <input type="hidden" name="task" value="" />
        <?php echo JHtml::_('form.token'); ?>
    </div>
</form>