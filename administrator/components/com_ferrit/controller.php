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
require_once JPATH_COMPONENT . '/helpers/ferrit.php';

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


        $view = JFactory::getApplication()->input->getCmd('view', 'stats');
        JFactory::getApplication()->input->set('view', $view);

        parent::display($cachable, $urlparams);

        return $this;
    }
    public function license(){
        $res = FerritHelper::checkLicense(false);

        if($res){
            $msg = JText::_('COM_FERRIT_LICENSE_OK');
        } else {
            $msg = JText::_('COM_FERRIT_LICENSE_FAIL');
        }
        $this->setRedirect(JUri::getInstance(), $msg);

    }


}
