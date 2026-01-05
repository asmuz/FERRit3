<?php

/**
 * @version     1.0.0
 * @package     com_ferrit
 * @copyright   © 2014. Все права защищены.
 * @license     GNU General Public License версии 2 или более поздней; Смотрите LICENSE.txt
 * @author      Alexander <alx.polyakov@gmail.com> - http://alx-pc.no-ip.org/
 */
defined('_JEXEC') or die;

class ReferrersFrontendHelper {

    public static function format_currency($number) {
        $number = (float)$number;
        $params = JComponentHelper::getParams('com_ferrit');
        if ($number > $params->get('frontend_min_thousand_separator', 1000)) {
            $sep = JText::_('THOUSANDS_SEPARATOR');
        } else {
            $sep = '';
        }
        return number_format($number, $params->get('frontend_decimals', 2), JText::_('DECIMALS_SEPARATOR'), $sep);
    }


    public static function email_text($campaign, $text, $user, $transaction, $withdraw=null)
    {

        if (strpos($text, '[CAMPAIGN_TITLE]') !== false){
            if (!isset($campaign->title)){
                $dispatcher = JEventDispatcher::getInstance();
                $dispatcher->trigger('onItemTitleRequest', array($campaign->component.'.campaign', &$campaign));
            }
            $text = str_replace('[CAMPAIGN_TITLE]', $campaign->title, $text);
        }
        if (strpos($text, '[USERNAME]') !== false){
            $text = str_replace('[USERNAME]', $user->username, $text);
        }
        if (strpos($text, '[NAME]') !== false){
            $text = str_replace('[NAME]', $user->name, $text);
        }
        if (strpos($text, '[SUM]') !== false){
            $text = str_replace('[SUM]', self::format_currency($transaction->sum), $text);
        }
        $w_model = JModelLegacy::getInstance('MyWithdraws', 'FerritModel');
        $total_withdraws = false;
        if (strpos('[TOTAL_PAYED]', $text) !== false){
            $total_withdraws = $w_model->getTotalWithdraws();
            $text = str_replace('[TOTAL_PAYED]', self::format_currency($total_withdraws->payed_sum), $text);
        }

        if (strpos('[TOTAL_UNPAYED]', $text) !== false){
            if ($total_withdraws === false){
                $total_withdraws = $w_model->getTotalWithdraws();
            }
            $text = str_replace('[TOTAL_UNPAYED]', self::format_currency($total_withdraws->unpayed_sum), $text);
        }

        if (strpos('[TOTAL_WAGE]', $text) !== false){
            $total_wage = $w_model->getTotalWage();
            $text = str_replace('[TOTAL_WAGE]', self::format_currency($total_wage), $text);
        }



        if (strpos('[LEVEL]', $text) !== false) {
            $text = str_replace('[TOTAL_WAGE]', $transaction->level, $text);
        }

        $account_info = false;

        if (strpos('[PAYMENT_SYSTEM]', $text) !== false && $withdraw!==null){
            $account_info = self::get_account($withdraw->id);
            $text = str_replace('[PAYMENT_SYSTEM]', $account_info->paymentsystem, $text);
            $text = str_replace('[ACCOUNT]', $account_info->account, $text);

        }

        return $text;
    }

    public static function get_account($withdraw_id)
    {
        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('w.account_id, ups.value as account, ps.title as paymentsystem')
            ->from('#__ferrit_withdraws as w')
            ->leftJoin('#__ferrit_users_paymentsystems as ups on w.account_id=ups.id')
            ->leftJoin('#__ferrit_paymentsystems as ps on ps.id=ups.paymentsystem_id')
            ->where('w.id='.(int)$withdraw_id);

        $db->setQuery($sql);
        return $db->loadObject();
    }


}
