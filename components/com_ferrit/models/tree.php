<?php

/**
 * @version     1.0.0
 * @package     com_ferrit
 * @copyright   © 2014. Все права защищены.
 * @license     GNU General Public License версии 2 или более поздней; Смотрите LICENSE.txt
 * @author      Alexander <alx.polyakov@gmail.com> - http://alx-pc.no-ip.org/
 */
defined('_JEXEC') or die;

jimport('joomla.application.component.modellist');

/**
 * Methods supporting a list of Referrers records.
 */
class FerritModelTree extends JModelList {

    protected  $_tree = null;

    public function getTable($name='User', $prefix='FerritTable', $options=array()){
        JTable::addIncludePath(JPATH_ADMINISTRATOR.'/components/com_ferrit/tables');
        return JTable::getInstance('User', 'FerritTable');
    }

    public function getItems(){
        if ($this->_tree !== null){
            return $this->_tree;
        }
        $user = JFactory::getUser();
        if ($user->guest){
            throw new Exception('NOAUTH', 403);
        }
        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('*')->from('#__ferrit_users')->where('user_id='.$user->id);
        $db->setQuery($sql);
        $row = $db->loadObject();

        $table = $this->getTable();
        //$table->rebuild($row->id);
        $tree = $table->getTree($row->id);
        $uids = array();
        foreach ($tree as $item){
            $uids[]= $item->user_id;
        }
        $sql = $db->getQuery(true);
        $sql->select('*')->from('#__users')->where('id in('.implode(', ', $uids).')');
        $db->setQuery($sql);
        $users = $db->loadObjectList('id');
        foreach ($tree as &$item){
            if (isset($users[$item->user_id])){
                $item->user = $users[$item->user_id];
            }
        }
        $this->_tree = $tree;
        return $tree;
    }
}