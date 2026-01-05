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

jimport('joomla.application.component.controller');

class FerritController extends JControllerLegacy {

    /**
     * Method to display a view.
     *
     * @param	boolean			$cachable	If true, the view output will be cached
     * @param	array			$urlparams	An array of safe url parameters and their variable types, for valid values see {@link JFilterInput::clean()}.
     *
     * @return	JController		This object to support chaining.
     * @since	1.5
     */
    public function display($cachable = false, $urlparams = false) {
        require_once JPATH_COMPONENT . '/helpers/referrers.php';

        $view = JFactory::getApplication()->input->getCmd('view', 'profile');

        $user = JFactory::getUser();
        //$actions = FerritHelper::getActions();
        $user->authorise('withdraws.viewlist', 'com_ferrit');
        $com = 'com_ferrit';

        switch ($view){
            case 'campaigns':
                if (!$user->authorise('campaigns.viewlist', $com)){
                    throw new Exception(JText::_('FORBIDDEN'), 403);
                }
                break;

            case 'campaign':
                if (!($user->authorise('campaigns.manage', $com) || ($user->authorise('campaigns.editown', $com)))) {
                    throw new Exception(JText::_('FORBIDDEN'), 403);
                }
                break;
            case 'withdraws':
                if (!($user->authorise('withdraws.viewlist') || $user->authorise('withdraws.markpayed'))) {
                    throw new Exception(JText::_('FORBIDDEN'), 403);
                }
                break;

            case 'dashboard':
                if (!$user->authorise('withdraws.dashboard')) {
                    throw new Exception(JText::_('FORBIDDEN'), 403);
                }
                break;
            case 'users':
                if (!$user->authorise('users.viewlist')) {
                    throw new Exception(JText::_('FORBIDDEN'), 403);
                }
                break;
        }

        if ($user->guest){
            $this->setRedirect('index.php?option=com_users&view=login');
            $this->redirect();
        }



        JFactory::getApplication()->input->set('view', $view);
        parent::display($cachable, $urlparams);

        return $this;
    }

}
