<?php
/**
 * @copyright	Copyright (c) 2016 Alexander S. Polyakov. All rights reserved.
 * @license		http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 */

// no direct access
defined('_JEXEC') or die;

/**
 * Alexander S. Polyakov - Referrers link Helper Class.
 *
 * @package		Joomla.Site
 * @subpakage	AlexanderS.Polyakov.referrers_link
 */
class modreferrers_linkHelper {
	public static function getLink(){
        $uri = JUri::getInstance();
        $user = JFactory::getUser();
        JModelLegacy::addIncludePath( JPATH_BASE.'/administrator/components/com_ferrit/models');
        $model = JModelLegacy::getInstance('User', 'FerritModel');
        JTable::addIncludePath( JPATH_BASE.'/administrator/components/com_ferrit/tables');
        $tbl = JTable::getInstance('User', 'FerritTable');

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('*')->from('#__ferrit_users')->where('user_id>0 and user_id='.$user->id);
        $db->setQuery($sql);
        $ref_user = $db->loadObject();




        $params = JComponentHelper::getParams('com_ferrit');
        $var_name = $params->get('var_name', 'referrer_id');

        $uri->setVar($var_name, $ref_user->id);
        return $uri->__toString();
    }
}