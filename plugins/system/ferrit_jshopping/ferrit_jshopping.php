<?php
/**
 * @copyright	Copyright (c) 2014 alx. All rights reserved.
 * @license		GNU General Public License version 2 or later; see LICENSE.txt
 */

// no direct access
defined('_JEXEC') or die;

jimport('joomla.plugin.plugin');

JFormHelper::loadFieldClass('list');
jimport('joomla.plugin.plugin');
JLoader::register('JSFactory', JPATH_ROOT .'/components/com_jshopping/lib/factory.php');

// Безопасная регистрация класса JshoppingModelBaseadmin
if (!class_exists('JshoppingModelBaseadmin')) {
    $adminModelPath = JPATH_ROOT . '/components/com_jshopping/models/baseadmin.php';
    if (file_exists($adminModelPath)) {
        require_once $adminModelPath;
    }
}

if (!class_exists('FerritHelper')){
    require JPATH_SITE .'/administrator/components/com_ferrit/helpers/ferrit.php';
}

/**
 * System - Referrers for JoopShopping Plugin
 *
 * @package		Joomla.Plugin
 * @subpakage	alx.referrers_joopshopping
 */
class plgSystemFerrit_jshopping extends JPlugin {

    /**
     * Constructor.
     *
     * @param 	$subject
     * @param	array $config
     */
    function __construct(&$subject, $config = array()) {
        // call parent constructor
        parent::__construct($subject, $config);
    }

    public function requestComponentName($context, &$items){
        if ($context != 'com_ferrit.campaign'){
            return;
        }
        $items[] = 'com_jshopping';
    }

    public function checkCampaignURL($context, &$campaign){
        $input = JFactory::getApplication()->input;
        if ($context != 'com_ferrit.check_campaign'){
            return false;
        }
        if(is_object($campaign)){
            return;
        }
        if($input->get('option') != 'com_jshopping' ){
            return;
        }
        if($input->get('controller') != 'product' ){
            return;
        }

        if($input->get('task') != 'view' ){
            return;
        }

        $itemID = (int)$input->get('product_id');
        if (!$itemID){
            return;
        }
        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $nullDate = $db->getNullDate();
        $now = JFactory::getDate()->toSql();

        //var_dump('ee'); die();

        $sql->select('c.*')->from('#__ferrit_campaigns as c')
            ->leftJoin('#__ferrit_campaigns_to_items as ic on ic.campaign_id=c.id')
            ->where('c.state=1')
            ->where('(c.publish_up = ' . $db->quote($nullDate) . ' OR c.publish_up <= ' . $db->quote($now) . ')')
            ->where('(c.publish_down = ' . $db->quote($nullDate) . ' OR c.publish_down >= ' . $db->quote($now). ')')
            ->where("ic.plugin='com_jshopping'")
            ->where('ic.item_id ='.$itemID);
        $db->setQuery($sql);
        $rows = $db->loadObjectList();
        if (count($rows) > 1 || count($rows)==0){
            return;
        }
        $row = $rows[0];

        $campaign = $row;

//        var_dump($campaign);

    }

    public function onListAvailableComponents($context, &$options, $params=array()){
        if ($context != 'com_ferrit.campaign'){
            return;
        }
        $options[] = JHTML::_('select.option','com_jshopping', 'JoomShopping' );
    }

    public function onListAvailableItems($context, &$options, &$prices,  $params){
        if ($context != 'com_ferrit.campaign'){
            return;
        }

        JModelLegacy::addIncludePath( JPATH_ADMINISTRATOR .'/components/com_jshopping/models');
        $jsmodel = JModelLegacy::getInstance('Products', 'JshoppingModel', array('ignore_request'=>true));
        $products = $jsmodel->getAllProducts(array());

        $options['com_jshopping'] = array();
        foreach($products as $p)
        {
            $prices['com_jshopping'][$p->product_id] = $p->product_price;
            if ($p->namescats) {
                $prefix = '(' . str_replace('<br>', ', ', $p->namescats) .')';
            } else {
                $prefix = '';
            }
            $options['com_jshopping'][] = JHtml::_('select.option', 'com_jshopping_'. $p->product_id, $prefix. $p->name);
        }
    }

    public function onItemTitleRequest($context, &$item=null, $params=array()){
        if($item === null){
            return;
        }
        if ($context != 'com_ferrit.campaign'){
            return;
        }
        if ($item->component != 'com_jshopping'){
            return;
        }


        $lang = JSFactory::getLang();

        $db = JFactory::getDbo();
        $query = $db->getQuery(true);

        $query->select('p.product_id');
        $query->select("p.`".$lang->get('name')."` as name");
        $query->from('#__jshopping_products as p');
        $query->where('p.product_id='.$item->item_id);


        $db->setQuery($query);
        $row = $db->loadObject();

        $query = $db->getQuery(true);
        $query->select('c.`'.$lang->get('name').'` as category_name');
        $query->from('#__jshopping_products_to_categories as pc')
            ->innerJoin('#__jshopping_categories as c on c.category_id=pc.category_id');
        $query->where('pc.product_id='.$item->item_id);
        $db->setQuery($query);
        $catnames = $db->loadColumn();
        $item->title = (count($catnames))? '('.implode(', ', $catnames). ') '.$row->name : $row->name;

    }

    public function  onAfterChangeOrderStatus(&$order_id, &$status, &$sendmessage=null)
    {


        $db = JFactory::getDBO();
        $sql = $db->getQuery(true);
        $sql->select('*')->from('#__ferrit_payments')->where('plugin=\'com_jshopping\'')
            ->where('purchase_id='.$order_id);

        $db->setQuery($sql);
        $payments = $db->loadObjectList();
        if (count($payments) > 0) {
            return;
        }


        if ($status != $this->params->get('status')) {
            return;
        }



        $order = JSFactory::getTable('order', 'jshop');
        $order->load($order_id);
        $items= $order->getAllItems();

        $ids = array();
        foreach($items as $v)
        {
            $ids[] = $v->product_id;
        }

        $nullDate = "'".$db->quote($db->getNullDate())."'";;
        $sql = $db->getQuery(true);
        $sql->select('c.*')->from('#__ferrit_campaigns as c')
            ->leftJoin('#__ferrit_campaigns_to_items as ic on ic.campaign_id=c.id')
            ->where('c.state=1')
            ->where('(c.publish_up = ' . $nullDate . ' OR c.publish_up <= ' . $db->quote($order->order_date) . ')')
            ->where('(c.publish_down = ' . $nullDate . ' OR c.publish_down >= ' . $db->quote($order->order_date ). ')')
            ->where("ic.plugin='com_jshopping'")
            ->where('ic.item_id in (' . implode(', ', $ids) .')')
            ->group('c.id');


        $db->setQuery($sql);
        $campaigns = $db->loadObjectList();


        if (count($campaigns) == 0) {
            return;
        }
        if (count($campaigns)>1){
            JLog::add('More then one campaign for items: component: com_jshopping, item id: '. implode(', ', $ids), JLog::ERROR);
        }

        $campaign = $campaigns[0];
        $user =  JFactory::getUser($order->user_id);
        $key = $this->params->get('order_total', 'order_subtotal');

        FerritHelper::createPayments($campaign, $user,
            $order->$key, $itemId=$order_id,
            $plugin='com_jshopping', $sendmessage);
    }

    public function onAfterChangeOrderStatusAdmin($order_id, &$order_status, &$status_id,
                                                  &$notify, &$comments, &$include, &$view_order)
    {
        $this->onAfterChangeOrderStatus($order_id, $order_status);
    }

    public function onAfterOrderDataRequest($context, $itemId, &$data){
        if ($context != 'com_jshopping'){
            return;
        }
        $order = JSFactory::getTable('order', 'jshop');
        $order->load($itemId);
        $order->id = $order->order_id;
        $order_items= $order->getAllItems();

        $order->items = $order_items;

        $names = array();
        foreach($order_items as $v){
            $names[] = $v->product_name;
        }
        $order->product_names = $names;

        // ''
        $order->adminLink = JRoute::_('index.php?option=com_jshopping&controller=orders&task=show&order_id='.  $order->id );
        if(strpos('/administrator/', $order->adminLink)){
            $order->adminLink = '/administrator/'.$order->adminLink;
        }

        $data = $order;
    }

}