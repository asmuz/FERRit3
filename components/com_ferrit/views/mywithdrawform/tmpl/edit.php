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

JHtml::_('behavior.keepalive');
JHtml::_('behavior.tooltip');
JHtml::_('behavior.formvalidation');
JHtml::_('formbehavior.chosen', 'select');

//Load admin language file
$lang = JFactory::getLanguage();
$lang->load('com_ferrit', JPATH_ADMINISTRATOR);
$doc = JFactory::getDocument();
$doc->addScript(JUri::base() . '/components/com_ferrit/assets/js/form.js');

$this->params = JComponentHelper::getParams('com_ferrit');
?>
<style>
    #jform_account_id {
        width: 200px;
    }
    .controls {
        min-width: 200px;
    }
</style>
<script type="text/javascript">
    (function($){
        $(document).ready(function(){

            $('#put-max').click(function(){

                $('#jform_sum').val($('#max-withdraw').val());
            });
            $('#jform_sum').addClass('validate-maxwidrawvalue');


            document.formvalidator.setHandler('maxwidrawvalue', function(value){
                return validate_maxwidraw(value);
            });

            var withdraw_min = <?php echo (int)($this->params->get('withdraw_min')); ?>,
                withdraw_multiplicity = <?php echo (int)($this->params->get('withdraw_multiplicity', 1)); ?>;

            function validate_maxwidraw(value){
                value = parseFloat( (value + '').trim());
                if (!value) {
                    return false;
                }
                if (withdraw_min > maxvalue){
                    return false;
                }
                if (value<0){
                    return false;
                }
                if (value < withdraw_min){
                    $('#jform_sum').val(withdraw_min);
                    return true;
                }

//                $('#jform_sum').val($('#max-withdraw').val())
                var maxvalue = parseFloat($('#max-withdraw').val());

                if (value<=maxvalue) {
                    $('#jform_sum').val(value - value % withdraw_multiplicity);
                    return true;
                }
                return false;
            };

        });
    })(jQuery);


</script>
<div class="page-menu">
    <?php echo $this->menu->render(); ?>
</div>
<div class="page-header">
<h1>
<img src="<?php echo JUri::root(TRUE); ?>/components/com_ferrit/assets/img/megaphone.png" />
<?php echo JText::_('COM_FERRIT_MYWITHDRAWFORM_TITLE'); ?>
</h1>
</div>

<div class="withdraw-edit front-end-edit">
   <div class="lead withdraw-available"><strong>
       <?php echo JText::sprintf('COM_FERRIT_TOTAL_WIDRAWS_AVAILABLE',
           FerritHelper::format_currency($this->total_wage - ($this->total_widtaws->payed_sum + $this->total_widtaws->unpayed_sum))); ?></strong>
    <button id="put-max" class="btn btn-primary"><?php echo JText::_('COM_FERRIT_WIDRAW_MAXIMUM') ;?></button>
    </div>
    <hr />
<?php

$max_value = (float)$this->total_wage - (float)$this->total_widtaws->payed_sum - (float)$this->total_widtaws->unpayed_sum;

?>
    <input type="hidden" id="max-withdraw" value="<?php echo $max_value; ?>"/>

    <form id="form-withdraw" action="<?php echo JRoute::_('index.php?option=com_ferrit&task=withdraw.save'); ?>" method="post" class="form-validate form-horizontal" enctype="multipart/form-data">
        
	<input type="hidden" name="jform[id]" value="<?php echo $this->item->id; ?>" />


	<input type="hidden" name="jform[state]" value="<?php echo $this->item->state; ?>" />

	<input type="hidden" name="jform[checked_out]" value="<?php echo $this->item->checked_out; ?>" />

	<input type="hidden" name="jform[checked_out_time]" value="<?php echo $this->item->checked_out_time; ?>" />


    <div class="control-group">
        <div class="control-label">
            <div class="control-label"><?php echo $this->form->getLabel('account_id'); ?></div>
           <div class="controls"><?php echo $this->form->getInput('account_id'); ?></div>
        </div>
    </div>

	<div class="control-group">

		<div class="control-label"><?php echo JText::_('COM_FERRIT_WITHDRAW_AMOUNT') ;?> *</div>

		<!--<div class="control-label"><?php echo $this->form->getLabel('sum'); ?></div>-->

		<div class="controls"><?php echo $this->form->getInput('sum'); ?></div>
	</div>
	<div class="control-group hidden">

		<div class="control-label"><?php echo JText::_('COM_FERRIT_PAYED') ;?></div>

		<div class="control-label"><?php echo $this->form->getLabel('payed'); ?></div>
		<div class="controls"><?php echo $this->form->getInput('payed'); ?></div>
	</div>
    <div class="control-group">
        <div class="controls">
            <button type="submit" class="validate btn btn-success"><?php echo JText::_('JSUBMIT'); ?></button>
            <a class="btn" href="<?php echo JRoute::_('index.php?option=com_ferrit&task=withdrawform.cancel'); ?>" title="<?php echo JText::_('JCANCEL'); ?>"><?php echo JText::_('JCANCEL'); ?></a>
        </div>
    </div>
        
        <input type="hidden" name="option" value="com_ferrit" />
        <input type="hidden" name="task" value="mywithdrawform.save" />
        <?php echo JHtml::_('form.token'); ?>
    </form>
</div>
