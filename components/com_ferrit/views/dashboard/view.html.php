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

jimport('joomla.application.component.view');

/**
 * View to edit
 */
class FerritViewDashboard extends JViewLegacy {

    public function display($tpl = null) {
        $this->user = JFactory::getUser();

        $this->parent = $this->get('Parent');
        $this->levels = $this->get('Users');
        $this->ref = $this->get('Ref');
        //dump($this->levels);
        $this->payments = $this->get('Payments');

        $this->accounts = $this->get('Accounts');

        $this->withdraws = $this->get('Withdraws');

        $this->menu = FerritHelper::loadLayout('menu', JPATH_SITE . '/components/com_ferrit/layouts');

        parent::display($tpl);
    }

}