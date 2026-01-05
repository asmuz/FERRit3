<?php
/**
 * @copyright	Copyright (c) 2014 alx. All rights reserved.
 * @license		GNU General Public License version 2 or later; see LICENSE.txt
 */

// no direct access
defined('_JEXEC') or die;


jimport('joomla.plugin.plugin');
jimport('joomla.table.table');
jimport('joomla.table.nested');

JLoader::register('FerritHelper', JPATH_ADMINISTRATOR.'/components/com_ferrit/helpers');
/**
 * user - Referrers Plugin
 *
 * @package		Joomla.Plugin
 * @subpakage	alx.referrers
 */
class PlgUserFerrit extends JPlugin {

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


    function onUserAfterSave($user, $isNew, $success, $msg){
        if (!$isNew) {
            return;
        }
        if (!$success){
            return;
        }
        $app = JFactory::getApplication();
        $parent = $app->getUserState('com_ferrit.parent_id', 0);

        $ref_url = $app->getUserState('com_ferrit.ref_url', '');
        if ($parent == 0) {
            $parent = 1;
        }

        JTable::addIncludePath('administrator/components/com_ferrit/tables');
        $tbl = JTable::getInstance($type = 'User', $prefix = 'FerritTable');
        $uid = $user['id'];

        $data = array(
            'user_id'=>$user['id'],
            'parent_id' => $parent,
            'alias' => $user['id'],
            'ref_url' => $ref_url
        );

        if (!$tbl->save($data)){

        }

        $db= JFactory::getDbo();
        $row = $tbl->load($parent);

        $sql = $db->getQuery(true);
        $sql->select('*')->from('#__ferrit_users')->where('id='.$parent);
        $db->setQuery($sql);
        $parent = $db->loadObject();


        $sql = $db->getQuery(true);
        $sql->select('*')->from('#__ferrit_usergroups')->where('is_default=1');
        $db->setQuery($sql);
        $group = $db->loadObject();

        $tbl->rebuild($parent->id);

        $sql = $db->getQuery(true);
        $sql->update('#__ferrit_users')->set('parent_id='.$parent->id)->set('alias='.$parent->user_id)
            ->set('path='.$db->quote(implode('/', array($parent->path, $user['id']))))
            ->set('level='.($parent->level +1 ))
            ->set('usergroup_id='.$group->id)
            ->where('user_id='.$user['id']);
        $db->setQuery($sql)->execute();
        



        $user = JFactory::getUser((int)$user['id']);
        if ($ref_url == '') {
            $ref_url = JText::_('UNKNOWN_URL');
        }
        $user->ref_url = $ref_url;


        $component_params = JComponentHelper::getParams('com_ferrit');

        $tbl = JTable::getInstance($type = 'Payment', $prefix = 'FerritTable');
        $data = array(
            'created' => JFactory::getDate()->toSql(),
            'user_id' => $parent->user_id,
            'referrer_id' => $parent->id,
            'registration_bonus' => ($component_params->get('registration_bonus_type', 0)==0)
                ? 0: $component_params->get('registration_bonus', 0),
            'registration_user_id' => $user->id
        );

        $tbl->save($data);


        FerritHelper::send_registration_alert($user, $parent);

    }


    public function onUserAfterDelete($user, $success, $msg)
    {
        if(!$success)
        {
            return false;
        }

        if (!is_object($user) || $user->id==0){
            return false;
        }

        JTable::addIncludePath('administrator/components/com_ferrit/tables');
        $tbl = JTable::getInstance($type = 'User', $prefix = 'FerritTable');
        //$tbl->load()

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('*')->from('#__ferrit_users')->where('user_id='.$user->id);
        $row = $db->setQuery($sql)->loadObject();
        if (!$row){
            return false;
        }
        $parent = $row->parent_id;

        $sql = $db->getQuery(true);
        $sql->delete('#__ferrit_users')->where('user_id='.$user->id);
        $db->setQuery($sql)->execute();

        $tbl->rebuild($parent);

    }



}