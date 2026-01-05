<?php

/**
 * @version     1.0.0
 * @package     com_ferrit
 * @copyright   © 2014. Все права защищены.
 * @license     GNU General Public License версии 2 или более поздней; Смотрите LICENSE.txt
 * @author      Alexander <alx.polyakov@gmail.com> - http://alx-pc.no-ip.org/
 */
// No direct access
defined('_JEXEC') or die;

jimport('joomla.user.helper');
jimport('joomla.utilities.arrayHelper');
/**
 * Referrers helper.
 */
class FerritHelper {

    protected static $_usergroups = null;

    /**
     * Configure the Linkbar.
     */
    public static function addSubmenu($vName = '') {

        $_SERVER['HTTP_HOST'] = 'yandex.ru';
        $app = JFactory::getApplication();
        if ($app->isAdmin()){
            JHtmlSidebar::addEntry(
                JText::_('COM_FERRIT_TITLE_USERSGROUPS'),
                'index.php?option=com_ferrit&view=usergroups',
                $vName == 'usergroups'
            );
            JHtmlSidebar::addEntry(
                JText::_('COM_FERRIT_TITLE_USERS'),
                'index.php?option=com_ferrit&view=users',
                $vName == 'users'
            );
            JHtmlSidebar::addEntry(
                JText::_('COM_FERRIT_TITLE_CAMPAIGNS'),
                'index.php?option=com_ferrit&view=campaigns',
                $vName == 'campaigns'
            );
//            JHtmlSidebar::addEntry(
//                JText::_('COM_FERRIT_TITLE_PRODUCTS'),
//                'index.php?option=com_ferrit&view=products',
//                $vName == 'products'
//            );
            JHtmlSidebar::addEntry(
                JText::_('COM_FERRIT_TITLE_PAYMENTSYSTEMS'),
                'index.php?option=com_ferrit&view=paymentsystems',
                $vName == 'paymentsystems'
            );
            JHtmlSidebar::addEntry(
                JText::_('COM_FERRIT_TITLE_WITHDRAWS'),
                'index.php?option=com_ferrit&view=withdraws',
                $vName == 'withdraws'
            );
            JHtmlSidebar::addEntry(
                JText::_('COM_FERRIT_TITLE_TRANSACTIONS'),
                'index.php?option=com_ferrit&view=transactions',
                $vName == 'transactions'
            );
        }

        //COM_FERRIT_TITLE_PAYMENTSYSTEMS
    }

    /**
     * Gets a list of the actions that can be performed.
     *
     * @return	JObject
     * @since	1.6
     */
    public static function getActions() {
        $user = JFactory::getUser();
        $result = new JObject;

        $assetName = 'com_ferrit';

        $actions = array(
            'core.admin', 'core.manage', 'core.create', 'core.edit',
            'core.edit.own', 'core.edit.state', 'core.delete', 'campaigns.viewlist', 'cpanel.view'
        );

        foreach ($actions as $action) {
            $result->set($action, $user->authorise($action, $assetName));
        }

        return $result;
    }

    public static function generateCode($user_id=null)
    {

        $db = JFactory::getDbo();
        if ($user_id) {
            $query = $db->getQuery(true);
            $query->select('*')->from('#__ferrit_users')->where('id='.(int)$user_id);
            $ref_user = $db->loadObject();
            if (is_object($ref_user) && isset($ref_user->hash)){
                return $ref_user->hash;
            }
        }

        do {
            $token = JApplication::getHash(JUserHelper::genRandomPassword());
            $salt = JUserHelper::getSalt('crypt-md5');
            $hashedToken = md5(md5($token . $salt) . ':' . $salt);
            $query = $db->getQuery(true);
            $query->select('id')->from('#__ferrit_users')
                ->where('hash =' .$db->quote($hashedToken));
            $db->setQuery($query);
            $rows = $db->loadObjectList();

        } while (count($rows) > 0);

        return $hashedToken;
    }


    public static function calculate_payment($campaign, $level, $sum, $ref_user, $prev_payed_groups = array()){

        $levels = $campaign->levels;
        if (!is_object($levels)){
            $levels = json_decode($levels);
        }
        $grp_id = $ref_user->usergroup_id;
        if (!property_exists($levels, $ref_user->usergroup_id)){
            $db = JFactory::getDbo();
            $sql = $db->getQuery(true);
            $sql->select('*')->from('#__ferrit_usergroups')
                ->where('is_default=1');

            $db->setQuery($sql);
            $grp = $db->loadObject();
            $grp_id = $grp->id;

        }

        if ($level > 0) {
            switch ($campaign->payment_type){
                case 'percent':
                    $ret = $sum * $levels->{$level}->{$grp_id}/100;
                    break;
                case 'absolute':
                    $ret = $levels->{$level}->{$grp_id};
                    break;
            }
            return $ret;
        } elseif ($level == -1) {
            $levels_sum = 0;
            //$levels  as $key=>$sum_by_group
            foreach ($prev_payed_groups as $key=>$grp) {
                $sum_by_group = $levels->{$key}->{$grp};
                $levels_sum += $sum_by_group;
            }
            switch ($campaign->payment_type){
                case 'percent':
                    $levels_sum = $sum * $levels_sum/100;
                    break;
                case 'absolute':
                    break;
            }
            return $sum - $levels_sum;
        }


    }

    public static function calculate_system_payment($sum){
        $params = JComponentHelper::getParams('com_ferrit');

        $ret = $sum;
        $system_comission = $params->get('system_comission_abs', 0);
        $system_comission += $sum * $params->get('system_comission_percent', 0)/100;
        if ($system_comission < $params->get('system_comission_min', 0)){
            $system_comission  = $params->get('system_comission_min', 0);
        }
        return $system_comission;

    }

    public static function createPayments($campaign, $user, $sum, $itemId, $plugin)
    {
        JTable::addIncludePath(JPATH_SITE.'/administrator/components/com_ferrit/tables');

        $purchase_sum = $sum;
        $sys_payment = self::calculate_system_payment($sum);

        $sum = $sum - $sys_payment;

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);

        $sql->select('*')->from('#__ferrit_users')->where('user_id='.$user->id);
        $db->setQuery($sql);
        $ref_user = $db->loadObject();
        if (!$ref_user){
            return;
        }
        $payed_user_id = $user->id;
        $levels = json_decode($campaign->levels);
        $current_user = $ref_user ;

        $partners = array();
        $payed_groups = array();



        foreach ($levels as $key=>$level_sums){
            $level_sums = (array)$level_sums;
            if ($current_user->parent_id == 1){
                break;
            }
            $sql  = $db->getQuery(true);
            $sql->select('*')->from('#__ferrit_users')->
            where('id='.$current_user->parent_id);

            $db->setQuery($sql);
            $current_user = $db->loadObject();
            if (!is_object($current_user)) {
                break;
            }
            $partners[] = $current_user->id;

            $payed_groups[$key] = $current_user->usergroup_id;

            $data = array(
                'user_id' => $current_user->user_id,
                'referrer_id' => $current_user->id,
                'campaign_id' => $campaign->id,
                'created' => JFactory::getDate()->toSql(),
                'sum' => self::calculate_payment($campaign, $key, $sum, $current_user, $payed_groups),
                'level' => $key,
                'purchase_id' => $itemId,
                'purchase_sum' => $purchase_sum,
                'payed_user_id' =>$payed_user_id,
                'plugin' => $plugin,
            );



            $table = JTable::getInstance('Payment', 'FerritTable');
            if (!$table->bind($data)) {

            }
            if (!$table->check()) {

            };
            if (!$table->store()){

            }


            $params = JComponentHelper::getParams('com_ferrit');//new JRegistry($campaign->alerts);
            if ($params->get('on_referrers_wage', 0) == 1) {
                $transaction = $table;
                $mail = JFactory::getMailer();
                $config = JFactory::getConfig();
                $mail->IsHTML(TRUE);
                $sender[0] = $config->get('mailfrom');
                $sender[1] = $config->get('fromname');
                $mail->setSender($sender);
                $r_user = JFactory::getUser($current_user->user_id);
                $mail->AddAddress($r_user->email);
                $body = $params->get('referrers_wage_text');
                $subject = $params->get('referrers_wage_subj');
                $body = self::email_text($campaign, $body, $r_user, $transaction);
                $subject = self::email_text($campaign, $subject, $r_user, $transaction);

                if ($params->get('messages_format', 1) ==0){
                    $body = strip_tags(str_replace("<br />", "\n", $body));
                    $mail->IsHTML(FALSE);
                }
                $mail->setBody(JMailHelper::cleanBody($body));
                $mail->setSubject(JMailHelper::cleanSubject($subject));
                $mail->Send();

            }



        }
        $data = array(
            'user_id' => $campaign->recipient_user_id ,
            'referrer_id' => 0,
            'campaign_id' => $campaign->id,
            'created' => JFactory::getDate()->toSql(),
            'sum' => self::calculate_payment($campaign, -1, $sum, $ref_user, $payed_groups),
            'level' => -1,
            'purchase_id' => $itemId,
            'purchase_sum' => $purchase_sum,
            'payed_user_id' =>$payed_user_id,
            'plugin' => $plugin,
        );
        $table = JTable::getInstance('Payment', 'FerritTable');
        $table->bind($data);
        $table->check();
        $table->store();

        $transaction = $table;
        if ($params->get('on_recipient_wage', 0) == 1) {
            $transaction = $table;
            $mail = JFactory::getMailer();
            $config = JFactory::getConfig();
            $mail->IsHTML(TRUE);
            $sender[0] = $config->get('mailfrom');
            $sender[1] = $config->get('fromname');
            $mail->setSender($sender);
            $r_user = JFactory::getUser($campaign->recipient_user_id);
            $mail->AddAddress($r_user->email);
            $body = $params->get('recipient_wage_text');
            $subject = $params->get('recipient_wage_subj');
            $body = self::email_text($campaign, $body, $r_user, $transaction);
            $subject = self::email_text($campaign, $subject, $r_user, $transaction);

            if ($params->get('messages_format', 1) ==0){
                $body = strip_tags(str_replace("<br />", "\n", $body));
                $mail->IsHTML(FALSE);
            }

            $mail->setBody(JMailHelper::cleanBody($body));
            $mail->setSubject(JMailHelper::cleanSubject($subject));
            $mail->Send();

        }

        $data = array(
            'user_id' => 0,
            'referrer_id' => 0,
            'campaign_id' => $campaign->id,
            'created' => JFactory::getDate()->toSql(),
            'sum' => $sys_payment,
            'level' => -2,
            'purchase_id' => $itemId,
            'purchase_sum' => $purchase_sum,
            'payed_user_id' =>$payed_user_id,
            'plugin' => $plugin,
        );
        $table = JTable::getInstance('Payment', 'FerritTable');
        $table->bind($data);
        $table->check();
        $table->store();

        self::promote($partners);
    }

    public static function init_groups(){
        if (self::$_usergroups === null){
            $db = JFactory::getDbo();
            $sql = $db->getQuery(true);
            $sql->select('*')->from('#__ferrit_usergroups')->where('state=1')->order('ordering');
            $db->setQuery($sql);
            self::$_usergroups = array();
            foreach($db->loadObjectList() as $v){
                self::$_usergroups[$v->id] = $v;
            }
        }

    }

    public static function promote($ref_users)
    {

        JArrayHelper::toInteger($ref_users, 0);
        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('ru1.id, ru1.usergroup_id')
            ->select('(select count(ru2.id) from #__ferrit_users as ru2 where ru2.parent_id=ru1.id) as num_children')
            ->select('(select count(ru3.id) from #__ferrit_users as ru3 where ru3.lft between ru1.lft and ru1.rgt ) as tree_size')
            ->select('(select sum(p.`sum`) from #__ferrit_payments as p where p.referrer_id=ru1.id) as partner_wage')
            ->from('#__ferrit_users as ru1')
            ->where('ru1.id in ('.implode(', ', $ref_users).')');
//        echo str_replace('#__', 'reff1_', $sql->__toString());
//        die();

        $db->setQuery($sql);
        $user_data = $db->loadObjectList();

        self::init_groups();
        foreach($user_data as &$user){
            $rating = self::$_usergroups[$user->usergroup_id]->ordering;
            $gid = $user->usergroup_id;
            foreach(self::$_usergroups as $grp){
                if($grp->ordering <= $rating){
                    continue;
                }
                $sum_condition = ($grp->min_sum <= $user->partner_wage);
                if ($grp->count_mode == 'children') {
                    $count_condition = $user->num_children > $grp->min_quantity;
                } else {
                    $count_condition = $user->tree_size > $grp->min_quantity;
                }
                if ($grp->logic == 'or') {
                    $result = $count_condition || $sum_condition;
                }
                if ($grp->logic == 'and') {
                    $result = $count_condition && $sum_condition;
                }
                if ($result){
                    $group_order = $grp->ordering;
                    $gid = $grp->id;
                    $user->new_group = $grp;
                    $old_group = self::$_usergroups[$grp->id];
                    $user->old_group = $old_group;
                }

            }

            if ($user->new_group && $user->old_group && $user->old_group->id != $user->new_group->id){
                $sql = $db->getQuery(true);
                $sql->update('#__ferrit_users')->set('usergroup_id='.$gid)
                    ->where('id='.$user->id);
                $db->setQuery($sql);
                $db->execute();

                $params = JComponentHelper::getParams('com_ferrit');

                $subject = $params->get('group_change_subj');
                $body = $params->get('group_change_body');


                $body = FerritHelper::email_text(null, $body, $user, $transaction=null, $withdraw=null);
                $subject = FerritHelper::email_text(null, $subject, $user, $transaction=null, $withdraw=null);

                $mail = JFactory::getMailer();

                if ($params->get('messages_format', 1) ==0){
                    $body = strip_tags(str_replace("<br />", "\n", $body));
                    $mail->IsHTML(FALSE);
                }
                $mail->setBody(JMailHelper::cleanBody($body));
                $mail->setSubject(JMailHelper::cleanSubject($subject));
                $mail->Send();


            }
        }



    }


    public static function email_text($campaign, $text, $user, $transaction=null,
                                      $withdraw=null, $ref_user=null)
    {

        if (strpos($text, '[CAMPAIGN_TITLE]') !== false && is_object($campaign)){
            if (!isset($campaign->title)){
                $dispatcher = JEventDispatcher::getInstance();
                $dispatcher->trigger('onItemTitleRequest', array('com_ferrit.campaign', &$campaign, array()));
                // dump($campaign);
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
        JModelLegacy::addIncludePath(JPATH_ADMINISTRATOR.'/components/com_ferrit/models');
        JModelLegacy::addIncludePath(JPATH_SITE.'/components/com_ferrit/models');
        $w_model = JModelLegacy::getInstance('MyWithdraws', 'FerritModel');


        $total_withdraws = $w_model->getTotalWithdraws($user->id);

        if (strpos($text, '[TOTAL_PAYED]') !== false){

            $text = str_replace('[TOTAL_PAYED]', self::format_currency($total_withdraws->payed_sum), $text);
        }

        if (strpos($text, '[TOTAL_UNPAYED]') !== false){

            $text = str_replace('[TOTAL_UNPAYED]', self::format_currency($total_withdraws->unpayed_sum), $text);
        }

        if (strpos($text, '[TOTAL_WAGE]') !== false){
            $total_wage = $w_model->getTotalWage($user->id);
            $text = str_replace('[TOTAL_WAGE]', self::format_currency($total_wage), $text);
        }



        if (strpos($text, '[LEVEL]' ) !== false && is_object($transaction) && isset($transaction->level)) {
            $text = str_replace('[LEVEL]', $transaction->level, $text);
        }

        $account_info = false;
        if (is_object($withdraw)){
            $account_info = self::get_account($withdraw->id);


            if (strpos($text, '[PAYMENT_SYSTEM]') !== false && $withdraw!==null){
                $text = str_replace('[PAYMENT_SYSTEM]', $account_info->paymentsystem, $text);
            }

            //

            if (strpos($text, '[ACCOUNT]') !== false && $withdraw!==null){
                $text = str_replace('[ACCOUNT]', $account_info->account, $text);
            }

            if (strpos($text, '[WITHDRAW_ID]') !== false && $withdraw!==null){
                $text = str_replace('[WITHDRAW_ID]', $withdraw->id, $text);
            }
        }

        if (strpos($text, '[REF_TREE_LINK]') ){
            $text = str_replace('[REF_TREE_LINK]', JRoute::_('index.php?option=com_ferrit&view=tree', true, -1), $text);
        }

        if (is_object($ref_user)) {
            $text = str_replace('[REF_NAME]', $ref_user->name, $text);
            $text = str_replace('[REF_USERNAME]', $ref_user->username, $text);

            $text = str_replace('[REF_URL]', $ref_user->ref_url, $text);
        }

        if(is_object($user) && isset($user->old_group) && is_object($user->old_group)) {
            $text = str_replace('[OLD_GROUP]', $user->old_group->title, $text);
        }

        self::init_groups();
        if(is_object($user)) {
            $group = self::$_usergroups[$user->usergroup_id];
            $text = str_replace('[CURRENT_GROUP]', $group->title, $text);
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

    public static function send_registration_alert($ref_user, $parent){
        $params = JComponentHelper::getParams('com_ferrit');
        if (!$params->get('on_referrer_register')) {
            return;
        }

        $mail = JFactory::getMailer();
        $config = JFactory::getConfig();
        $mail->IsHTML(TRUE);
        $sender[0] = $config->get('mailfrom');
        $sender[1] = $config->get('fromname');
        $mail->setSender($sender);
        $r_user = JFactory::getUser($parent->user_id);
        $mail->AddAddress($r_user->email);
        $body = $params->get('register_text');
        $subject = $params->get('register_subj');

        $child_user = $ref_user;
        $body = self::email_text(null, $body, $r_user, null, null,$child_user);
        $subject = self::email_text(null, $subject, $r_user, null, $child_user);

        if ($params->get('messages_format', 1) ==0){
            $body = strip_tags(str_replace("<br />", "\n", $body));
            $mail->IsHTML(FALSE);
        }

        $mail->setBody(JMailHelper::cleanBody($body));
        $mail->setSubject(JMailHelper::cleanSubject($subject));
        $mail->Send();

    }

    public static function dumpSql($query){
        if (is_object($query)){
            $query = $query->__toString();
        }
        echo '<pre>'. str_replace('#__', JFactory::getApplication()->get('dbprefix'), $query).'</pre>';
    }




    public static function checkLicense($force=true){

        if($_SERVER['REMOTE_ADDR'] == '127.0.0.1'){
            return true;
        }
        $cache_key = 'com_ferrit.license';
        $params = JComponentHelper::getParams('com_ferrit');
        $lifetime = 10*24*3600;
        $cache = JCache::getInstance();
        $cache->setCaching(true);
        $cache->setLifeTime($lifetime);
        $text = $cache->get($cache_key);
        if(!$text === false && !$force){

        }
        $data = array(
            'remote_time' => JFactory::getDate()->toUnix(),
            'http_host' => $_SERVER['HTTP_HOST'],
            'http_referrer' => null
        );
        if (isset($_SERVER['HTTP_REFERRER'])){
            $data['http_referrer'] = $_SERVER['HTTP_REFERRER'];
        }
        $data = json_encode($data);
        $resp = self::ask_license($data);
        $resp = json_decode($resp);
        if(!is_object($resp)){
            return false;
        }
        if($resp->result === true){
            return true;
        }
        return false;
    }

    private static function decrypt_data($text){

    }

    private static function encrypt_data($text){
        $params = JComponentHelper::getParams('com_ferrit');
        $pub_key = $params->get('license_public_key');
        $db = JFactory::getDbo();
//        var_dump($db->quote(trim($pub_key)));
//        die();
        $pub_key_hash = md5(trim(str_replace("\n", "", str_replace("\r", "", $pub_key))));
        $encrypted = $e = NULL;
        openssl_seal($text, $encrypted, $e, array($pub_key));
        $sealed_data = base64_encode($encrypted);
        $envelope = base64_encode($e[0]);

        return array($envelope, $sealed_data, $pub_key_hash);
    }

    private static function ask_license($text){
        list($envelope, $sealed_data, $pub_key_hash) = self::encrypt_data($text);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL,"http://license.referrit.ru/checker.php");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(
            array("data" => $sealed_data, 'env'=>$envelope, 'key'=>$pub_key_hash)
        ));

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $resp = curl_exec ($ch);
        curl_close ($ch);
        return $resp;
    }

    static public function loadLayout($name, $path)
    {
        $options = [];
        $params  = JComponentHelper::getParams('com_ferrit');

        if($params->get('tmpl_prefix'))
        {
            $options['suffixes'] = [$params->get('tmpl_prefix')];
        }

        return new JLayoutFile($name, $path, $options);
    }

}
