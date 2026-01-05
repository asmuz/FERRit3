<?php
/**
 * Emerald by MintJoomla
 * a component for Joomla! 3.0 CMS (http://www.joomla.org)
 * Author Website: http://www.mintjoomla.com/
 * @copyright Copyright (C) 2012 MintJoomla (http://www.mintjoomla.com). All rights reserved.
 * @license   GNU/GPL http://www.gnu.org/copyleft/gpl.html
 */

defined('_JEXEC') or die('Restricted access');

class FerritModelDashboard extends JModelList
{
    protected $_ref = null;
    public function getUsers()
    {
        $user = JFactory::getUser();
        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);

        $sql->select('u.*');
        $sql->select('count(ru.id) as numbylevel');
        $sql->select('ru.level');
        $sql->from('#__ferrit_users as u')->from('#__ferrit_users as  ru')
            ->where('u.user_id='.$user->id);
        $sql->where('ru.lft>u.lft')->where('ru.rgt<u.rgt')->group('ru.level');
        $sql->order('ru.level');

        $db->setQuery($sql);
        return $db->loadObjectList();


    }

    public function getRef(){
        if ($this->_ref ){
            return $this->_ref;
        }
        $user = JFactory::getUser();
        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('u.*');
        $sql->from('#__ferrit_users as u')->where('u.user_id='.$user->id);
        $db->setQuery($sql);
        $this->_ref = $db->loadObject();
        return $this->_ref;
    }

    public function getParent()
    {
        $db=JFactory::getDbo();
        $sql = $db->getQuery(true);

        if (!$this->_ref){
            $this->getRef();
        }

        if ($this->_ref->parent_id == 1){
            return null;
        }
        $sql->select('ru.*')->where('ru.id='.$this->_ref->parent_id);
        $sql->from('#__ferrit_users as ru');
        $db->setQuery($sql);
        $row = $db->loadObject();

        return JFactory::getUSer($row->user_id);

    }

    public function getPayments(){
        $ret = new stdClass();
        $ret->beneficiary = 0;
        $ret->partners = 0;
        $db=JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('sum(p.sum) as partners')->from('#__ferrit_payments as p')
            ->where('p.user_id='.$this->_ref->user_id)
            ->where('p.level>=0');



        $db->setQuery($sql);
        $row = $db->loadObject();
        if ($row->partners){
            $ret->partners  = $row->partners;
        } else{
            $ret->partners  = 0;
        }

        $sql = $db->getQuery(true);
        $sql->select('sum(p.sum) as beneficiary')->from('#__ferrit_payments as p')
            ->where('p.user_id='.$this->_ref->user_id)
            ->where('p.level=-1');
        $db->setQuery($sql);
        $row = $db->loadObject();
        if ($row->beneficiary){
            $ret->beneficiary  = $row->beneficiary;
        } else {
            $ret->beneficiary = 0;
        }

        $sql = $db->getQuery(true);
        $sql->select('sum(p.registration_bonus) as registration_bonus')
            ->from('#__ferrit_payments as p')
            ->where('p.referrer_id='.$this->_ref->id);

        $db->setQuery($sql);
        $row = $db->loadObject();
        if ($row->registration_bonus){
            $ret->registration_bonus  = $row->registration_bonus;
        } else {
            $ret->registration_bonus = 0;
        }


        return $ret;
    }

    public function getWithdraws(){
        $model = JModelLegacy::getInstance('MyWithdraws', 'FerritModel');
        $ret = $model->getTotalWithdraws();

        return $ret;

    }

    public function getAccounts()
    {
        if (!$this->_ref){
            $this->getRef();
        }
        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('ua.value as account')
            ->select('ps.title as label')
            ->from('#__ferrit_paymentsystems as ps ')
            ->leftJoin('#__ferrit_users_paymentsystems as ua on ua.paymentsystem_id=ps.id')
            ->where('ua.user_id='.$this->_ref->user_id)
            ->order('ps.ordering');
        $db->setQuery($sql);
        return $db->loadObjectList();

    }

}