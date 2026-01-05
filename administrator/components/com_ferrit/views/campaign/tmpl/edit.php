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
//JHtml::_('formbehavior.chosen');
JHtml::_('behavior.keepalive');

// Import CSS
$document = JFactory::getDocument();
$document->addStyleSheet('components/com_ferrit/assets/css/referrers.css');
?>
<script type="text/javascript">
    Joomla.submitbutton = function(task)
    {
        if (task == 'campaign.cancel') {
            Joomla.submitform(task, document.getElementById('campaign-form'));
        }
        else {
            
            if (document.formvalidator.isValid(document.id('campaign-form'))) {

                Joomla.submitform(task, document.getElementById('campaign-form'));
            }
            else {
                alert('<?php echo $this->escape(JText::_('JGLOBAL_VALIDATION_FORM_FAILED')); ?>');
            }
        }
    };
    (function($){
        $(document).ready(function(){

            if($('.group-level').length == 1){
                $('.del-level').hide();
            }

            $('.add-level').click(function(evt){
                evt.preventDefault();
                var len = $('#jform_levels ul.group-level').length ;
                if (len == max_levels) {
                    Joomla.renderMessages({'error':['<?php echo JText::_('MAX_LEVELS_ACHIEVED'); ?>']});
                    return;
                }
                var level = len + 1;
                var html = '<ul class="group-level unstyled inline well"><h3>Уровень '+ level +'</h3>';
                
                $.each(groups_data, function(id, name){
                    html += '<li><h4>' + name + '</h4>';
                    html += '<input class="input-small level-' + level + '" type="text" id="jForm'  +  '_' + level + '_' + id
                    + '" name="jform[levels][' + level + '][' + id + ']" value="0"/>';
                    html += '<label for="' + 'jForm'  +  '_' + level + '_' + id + '">'
                    //html += sprintf(PREMIUM_FOR_LEVEL_AND_GROUP, level, name);
                    html += '</li>'
                });
                html += '</ul>';

                $(html).appendTo('#jform_levels div.levels');

                if($('.group-level').length > 1){
                    $('.del-level').show();
                }

                if (len == max_levels -1 ) {
                    $('.add-level').hide();
                }

            });
            $.each($('.dependentItem option'), function(i, o){
                if ($(o).prop('value') == 'value' || $(o).prop('value') == 'disable'){
                    $(o).remove();
                }
            });
            $('#jform_item_id').change(function(){
                jQuery('#jform_item_id').attr('readonly', true)
                $.ajax({
                    type: "POST",
                    url: 'index.php?option=com_ferrit&task=campaign.checkItems',
                    data: {items: $('#jform_item_id').val(),
                        date_from: $('#jform_publish_up').val(),
                        date_to: $('#jform_publish_down').val()},
                    success: function(resp){
                        console.log(resp);
                        var message = '', uncheck = [];
                        for (var v in resp.data){
                            if (resp.data[v] == 0) {
                                uncheck.push($('#jform_item_id option[value="' + v +'"]').text());
                                $('#jform_item_id option[value="' + v +'"]').removeAttr('selected');
                            }
                        }
                        if (uncheck.length>0){
                            message += '<h5>' + '<?php echo JText::_('COM_FERRIT_THE_FOLLOWING_ITEMS_ARE_UNAVAILABLE') ?>:' +'</h5>';
                            message += '<ul>';
                            for(var c=0;c<uncheck.length;c++){
                                message += '<li>' + uncheck[c]  +'</li>';
                            }
                            message += '</ul>';
                            message += '<p>' + '<?php echo JText::_('COM_FERRIT_CONSIDER_CHANGE_DATES') ?>' +'</p>';
                            Joomla.renderMessages({error: [message]});
                        }
                        jQuery('#jform_item_id').attr('readonly', false);
                        calculate_total_payments();
                    },
                    dataType: 'JSON'
                });

            });

            $('.del-level').click(function(evt){
                evt.preventDefault();
                if($('.group-level').length > 1){
                    $('.group-level').last().remove();
                }
                if($('.group-level').length == 1){
                    $('.del-level').hide();
                }
                if ($('.group-level').length <= max_levels -1 ) {
                    $('.add-level').show();
                }
            });

            function calculate_total_payments(){
                jQuery('#jform_wages-lbl').parent().next().empty();
                var selected = jQuery('#jform_item_id').val();
                if (selected === null){
                    selected = [];
                }

                jQuery.each(selected, function(i, e){
                    var parts = e.split('_'), item_id = parts[parts.length - 1];
                    parts.splice(-1,1);
                    //console.log();
                    var com = parts.join('_'), data ={price: item_prices[com][item_id]},
                        comission = system_comission_abs;
                    if (comission < system_comission_min) {
                        comission = system_comission_min;
                    }
                    comission += (data.price - system_comission_abs)*system_comission_percent/100;
                    data.price  = data.price - comission;
                    var elt = jQuery('#jform_wages-lbl').parent().next();
                    data.item_name = $('#jform_item_id option[value="'+ e +'"]').text();
                    data.base = e;
                    $(sprintf('<label for="%(base)s_item" class="wage-lbl"><?php echo JText::_('COM_FERRIT_WAGE_FOR'); ?>: %(item_name)s' +
                        '<input type="text" id="%(base)s_item" name=%(base)s_item required class="wages input-mini validate-validate_campaign_levels" value="%(price)s" readonly></label>',
                        data
                    )).appendTo(elt);


                });

            }
            $('#jform_item_id').change();
            document.formvalidator.setHandler('validate_campaign_levels', validate_campaign_levels, true);
            $(document).on('change', 'input, textarea', function(){
                console.log('eee');
            });
        });
    })(jQuery);

    var system_comission_min = <?php echo $this->params->get('system_comission_min', 0); ?>,
        system_comission_percent = <?php echo $this->params->get('system_comission_percent', 0); ?>,
        system_comission_abs = <?php echo $this->params->get('system_comission_abs', 0); ?>,
        max_levels = <?php echo $this->params->get('max_levels', 0);  ?>;


    var validate_campaign_levels = function(value) {
        var lvl = 1, wages = {};
        jQuery.each(jQuery('ul.group-level'), function(i, ul){
            var maxwage = 0;
            jQuery.each(jQuery(ul).find('input'), function(j, inp){
                jQuery(inp).val(jQuery(inp).val().trim().replace(',', '.'));
                var v = parseFloat(jQuery(inp).val());
                if (v > maxwage){
                    maxwage = v;
                }
            });
            wages[lvl] = maxwage;
            lvl++;
        });
        var total_wage = 0;
        for (var l in wages){
            total_wage += wages[l];
            console.log(wages[l], total_wage);
        }
        console.log(jQuery('#jform_payment_type').val());
        if (jQuery('#jform_payment_type').val() == 'absolute') {
            if(total_wage>value){
                return false;
            }
        }
        if (jQuery('#jform_payment_type').val() == 'percent') {
            if(total_wage>100){
                return false;
            }
        }
        return true;
    }
</script>

<form action="<?php echo JRoute::_('index.php?option=com_ferrit&layout=edit&id=' . (int) $this->item->id); ?>" method="post" enctype="multipart/form-data"
      name="adminForm" id="campaign-form" class="form-validate">

    <div class="form-horizontal">
        <?php //echo JHtml::_('bootstrap.startTabSet', 'myTab', array('active' => 'general')); ?>

        <?php //echo JHtml::_('bootstrap.addTab', 'myTab', 'general', JText::_('COM_FERRIT_TITLE_CAMPAIN', true)); ?>
                <div class="form-horizontal">
                    <fieldset class="adminform">
                        <div class="row-fluid">
                            <div class="span6">
<div class="well">
                        <?php echo $this->form->getControlGroup('title'); ?>
                        <?php echo $this->form->getControlGroup('first_last'); ?>
                        <?php
                        // echo $this->form->getControlGroup('component');
                        ?>
                        <?php echo $this->form->getControlGroup('item_id'); ?>
                        <?php echo $this->form->getControlGroup('payment_type'); ?>
                        <?php echo $this->form->getControlGroup('wages'); ?>
</div>
<div class="well">
                        <?php echo $this->form->getControlGroup('state'); ?>
                        <?php echo $this->form->getControlGroup('approved'); ?>
                        <?php echo $this->form->getControlGroup('publish_up'); ?>
                        <?php echo $this->form->getControlGroup('publish_down'); ?>

                        <?php echo $this->form->getControlGroup('created_by'); ?>
                        <?php echo $this->form->getControlGroup('recipient_user_id'); ?>
</div>
                            </div>
                            <div class="span6 nolabel">
                        <?php echo $this->form->getControlGroup('levels'); ?>
                            </div>
                        </div>
                    </fieldset>
                    </div>

        <?php //echo JHtml::_('bootstrap.endTab'); ?>
        
        

        <?php //echo JHtml::_('bootstrap.endTabSet'); ?>

        <input type="hidden" name="task" value="" />
        <?php echo JHtml::_('form.token'); ?>

    </div>
</form>