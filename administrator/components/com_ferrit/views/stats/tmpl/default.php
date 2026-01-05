<?php
/**
 * Created by PhpStorm.
 * User: alx
 * Date: 15.11.14
 * Time: 17:40
 *
 */

//JHtml::script('highstock.js', '/administrator/components/com_ferrit/assets/js/')
$doc = JFactory::getDocument();
//$doc->addScript('/administrator/components/com_ferrit/assets/js/highcharts.src.js');
$doc->addScript('/components/com_ferrit/assets/highcharts/highcharts.src.js');
$doc->addStyleSheet('components/com_ferrit/assets/css/referrers.css');
$checked_fields = $this->filters_empty;
?>
<div class="clearfix"></div>
<form action="<?php echo JRoute::_('index.php?option=com_ferrit&view=stats'); ?>" method="post"
      name="adminForm" id="adminForm"><div id="j-sidebar-container" class="span2">
		<?php echo $this->sidebar; ?>

</div>
<div id="j-main-container" class="span10">

    <div id="chart-campaigns" class="chart-container" style="width: 100%;">

    </div>
    <script type="text/javascript">
        (function($){
            $(document).ready(function(){
                var chart = new Highcharts.Chart({
                    "title": {

                        "text": '<?php echo JText::_('COM_FERRIT_CHART_PER_CAMPAIGN_TITLE'); ?>'
                    },
                    "legend": {
                        "layout": "vertical",
                        "style": {},
                        "enabled": true
                    },
                    "xAxis": {
                        startOnTick:true,
                        endOnTick:true,
                        "type": "datetime",
                        "minTickInterval": 86400000
                    },
                    "yAxis": {
                        "stackLabels": {
                            "enabled": true
                        },
                        "title": {
                            "text": null
                        }
                    },
                    "tooltip": {
                        "enabled": true
                    },
                    "credits": {
                        "enabled": false
                    },
                    "plotOptions": {
                        "column": {
                            "stacking": "normal",
                            pointWidth:40
                        }
                    },
                    "chart": {
                        "defaultSeriesType": "column",
                        "height": 400,
                        "borderRadius": 0,
                        "renderTo": "chart-campaigns"
                    },
                    "subtitle": {},
                    "series": <?php echo json_encode(array_values($this->by_capmaign)); ?>
                });
            });
        })(jQuery);
    </script>

    <hr />
    <div class="row-fluid">

    <div  class="table-container span4">
    
        <h3><?php echo JText::_('COM_FERRIT_TOP_BY_TREE_SIZE'); ?></h3>

        <table class="table table-bordered table-striped">
            <thead>
            <th><?php echo JText::_('COM_FERRIT_NUM'); ?></th>
            <th><?php echo JText::_('COM_FERRIT_USER') ?></th>
            <th><?php echo JText::_('COM_FERRIT_AMOUNT') ?></th>
            </thead>
            <tbody>
            <?php $c=1; foreach($this->by_users->by_tree as $v) { ?>
                <tr>
                    <td><?php echo $c ?></td>
                    <td><?php echo $v->name; ?>(<?php echo $v->username; ?>)</td>
                    <td style="text-align: right;"><?php echo FerritHelper::format_currency($v->tree_size) ?></td>
                </tr>
                <?php $c++;  } ?>
            </tbody>
        </table>
    </div>
        
    <div  class="table-container span4">
        <h3><?php echo JText::_('COM_FERRIT_TOP_BY_PARTNERS_WAGES'); ?></h3>

        <table class="table table-bordered table-striped">
            <thead>
                <th><?php echo JText::_('COM_FERRIT_NUM'); ?></th>
                <th><?php echo JText::_('COM_FERRIT_USER') ?></th>
                <th><?php echo JText::_('COM_FERRIT_SUM') ?></th>
            </thead>
            <tbody>
            <?php $c=1; foreach($this->by_users->by_partners as $v) { ?>
                <tr>
                    <td><?php echo $c ?></td>
                    <td><?php echo $v->name; ?>(<?php echo $v->username; ?>)</td>
                    <td style="text-align: right;"><?php echo FerritHelper::format_currency($v->csum) ?></td>
                </tr>
            <?php $c++;  } ?>
            </tbody>
        </table>
    </div>
    
    <div  class="table-container span4">
        <h3><?php echo JText::_('COM_FERRIT_TOP_BY_AUTHORS_WAGES'); ?></h3>

        <table class="table table-bordered table-striped">
            <thead>
                <th><?php echo JText::_('COM_FERRIT_NUM'); ?></th>
                <th><?php echo JText::_('COM_FERRIT_USER') ?></th>
                <th><?php echo JText::_('COM_FERRIT_SUM') ?></th>
            </thead>
            <tbody>
            <?php $c=1; foreach($this->by_users->by_authors as $v) { ?>
                <tr>
                    <td><?php echo $c ?></td>
                    <td><?php echo $v->name; ?>(<?php echo $v->username; ?>)</td>
                    <td style="text-align: right;"><?php echo FerritHelper::format_currency($v->csum) ?></td>
                </tr>
                <?php $c++;  } ?>
            </tbody>
        </table>
    </div>


</div>
    <div id="chart-levels"  class="chart-container">

    </div>
    <div class="clearfix"></div>



</div>
</form>