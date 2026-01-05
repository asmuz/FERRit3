<?php
defined('_JEXEC') or die;
?>
<script type="text/javascript">
    (function($){
        $(document).ready(function(){
            $('.tree').treegrid();
        });
    })(jQuery);
</script>
<?php
if (!empty($this->items)){
$c=0;
    ?>
<table class="tree">

        <tr>
            <th><?php echo JText::_('USER'); ?></th>
            <th><?php echo JText::_('REGISTERED'); ?></th>
            <th><?php echo JText::_('LAST_VISITED'); ?></th>
        </tr>



    <?php foreach($this->items as $item) {
        if (!isset($item->user) ||  !is_object($item->user)) {
            continue;
        }
        ?>
    <tr class="treegrid-<?php echo $item->id; if ($c>0){ ?> treegrid-parent-<?php echo $item->parent_id; } ?>">
        <td>
            <?php echo($item->user->name . " (". $item->user->username).')';?>
        </td>
        <td>
            <?php echo JHtml::date($item->user->registerDate, JText::_('DATE_FORMAT_LC2')); ?>
        </td>
        <td>
            <?php echo JHtml::date($item->user->lastvisitDate, JText::_('DATE_FORMAT_LC2')); ?>
        </td>
    </tr>
    <?php $c++; } ?>

</table>
<?php } else { ?>

<?php } ?>