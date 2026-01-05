<?php
/**
 * @copyright	Copyright (c) 2016 private. All rights reserved.
 * @license		http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 */

// no direct access
defined('_JEXEC') or die;

$data = modReferrersWagesHelper::getItems();
$component_params = JComponentHelper::getParams('com_ferrit');
?>
<ul class="unstyled">
    <li><?php echo JText::sprintf('MOD_FERRIT_WAGES_TOTAL_AUTHOR_WAGE', $data->beneficiary); ?></li>
    <li><?php echo JText::sprintf('MOD_FERRIT_WAGES_TOTAL_REF_WAGE', $data->partners); ?></li>
    <li><?php echo JText::sprintf('MOD_FERRIT_WAGES_TOTAL_REGISTRATION_BONUS', $data->registration_bonus); ?></li>
    <li><?php echo JText::sprintf('MOD_FERRIT_WAGES_TOTAL_SUM', $data->total_wage); ?></li>
</ul>
<hr />
<ul class="unstyled">    
    <li><?php echo JText::sprintf('MOD_FERRIT_WAGES_TOTAL_WITHDRAWN', $data->payed_sum); ?></li>
    <li><?php echo JText::sprintf('MOD_FERRIT_WAGES_TOTAL_NOT_WITHDRAWN', $data->unpayed_sum); ?></li>
    <li><?php echo JText::sprintf('MOD_FERRIT_WAGES_TOTAL_AVAILABLE', $data->available); ?></li>
    <?php if($component_params->get('registration_bonus_type') == 1){ ?>
        <li><?php echo JText::sprintf('MOD_FERRIT_WAGES_TOTAL_VIRTUAL_SPENT', $data->payed_virtual_sum); ?></li>
        <li><?php echo JText::sprintf('MOD_FERRIT_WAGES_TOTAL_VIRTUAL_AVAILABLE', $data->virtual_available); ?></li>
    <?php } ?>
</ul>
