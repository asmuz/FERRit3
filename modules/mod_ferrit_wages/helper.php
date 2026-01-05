<?php
/**
 * @copyright	Copyright (c) 2016 private. All rights reserved.
 * @license		http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 */

// no direct access
defined('_JEXEC') or die;
require_once JPATH_ADMINISTRATOR .'/components/com_ferrit/helpers/ferrit.php';
/**
 * private - Referrers - My wages Helper Class.
 *
 * @package		Joomla.Site
 * @subpakage	AlexanderS.Polyakov.referrers_wages
 */
class modReferrersWagesHelper {
	public static function getItems(){
        JModelLegacy::addIncludePath( JPATH_BASE.'/components/com_ferrit/models');

        $model = JModelLegacy::getInstance('Dashboard', 'FerritModel');
        $model->getRef();
        $ret = $model->getPayments();

        $ret->total_wage = $ret->beneficiary + $ret->partners;
        $component_params = JComponentHelper::getParams('com_ferrit');
        if($component_params->get('registration_bonus_type') == 2){
            $ret->total_wage += $ret->registration_bonus;
        }

        $user = JFactory::getUser();
        $model = JModelLegacy::getInstance('MyWithdraws', 'FerritModel');


        $data = $model->getTotalWithdraws($user);


        $ret->payed_sum = $data->payed_sum;
        $ret->unpayed_sum = $data->unpayed_sum;
        $ret->payed_virtual_sum = $data->payed_virtual_sum;



        $ret->available = $ret->total_wage - $ret->payed_sum - $ret->unpayed_sum;

        $ret->virtual_available = $ret->registration_bonus - $ret->payed_virtual_sum;

        foreach($ret as $k=>$v){
            $ret->$k = FerritHelper::format_currency($v);
        }

        return $ret;
    }
}