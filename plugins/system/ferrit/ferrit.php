<?php
/**
 * @copyright	Copyright (c) 2014 alx. All rights reserved.
 * @license		GNU General Public License version 2 or later; see LICENSE.txt
 */

// no direct access
defined('_JEXEC') or die;

jimport('joomla.plugin.plugin');

/**
 * System - Referrers Plugin
 *
 * @package		Joomla.Plugin
 * @subpakage	alx.referrers
 */

JLoader::register('FerritHelper', JPATH_ADMINISTRATOR.'/components/com_ferrum/helpers');
class plgSystemFerrit extends JPlugin {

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

    public function onAfterInitialise(){

        $app = JFactory::getApplication();
        if ($app->isAdmin()){
            return;
        }
        $params = JComponentHelper::getParams('com_ferrit');
        $var_name = $params->get('var_name', 'referrer_id');
        $first_last = $params->get('first_last', 0);

//        var_dump($first_last);

        $dispatcher = JEventDispatcher::getInstance();
        JPluginHelper::importPlugin( 'system' );
        $campaign = null;

        $dispatcher->trigger( 'checkCampaignURL', array('com_ferrit.check_campaign', &$campaign));
        if (is_object($campaign)){
            $first_last = $campaign->first_last;
        }

//        var_dump($first_last);

        $cookie = $app->input->cookie;
        $get =  $app->input->get;

        $ref_id = $get->get($var_name, null);
        if($first_last == 0){
            if($cookie->get($var_name, 0) != 0){
                $ref_id = $cookie->get($var_name, 0);
            }
        }

        $cookie->set($var_name, $ref_id, (int)$params->get('cookie_duration', 365) + JFactory::getDate()->toUnix());

        if ((int)$ref_id == 0){
            return;
        }


        $registry = new JRegistry;
        $registry->loadArray($_SERVER);
        $ref_url =($registry->get('HTTP_REFERER', ''));





        $db = JFactory::getDbo();
        $sql= $db->getQuery(true)->select('user_id')->from('#__ferrit_users')->where('id='.(int)$ref_id);


        $row = $db->setQuery($sql)->loadObject();
        JTable::addIncludePath('administrator/components/com_ferrit/tables');
        $tbl = JTable::getInstance($type = 'User', $prefix = 'FerritTable');
        $tbl->rebuild();

        if (!$row){
            $ref_id = 1;
        } else {

            $user = JFactory::getUser($row->user_id);

            if($user->id && $this->params->get('show_message', 0)){
                $app->enqueueMessage('Your came from link, given by '. $user->name);
            }
        }

        $app->setUserState('com_ferrit.parent_id', (int)$ref_id);
        $app->setUserState('com_ferrit.ref_url', $ref_url);
    }
}