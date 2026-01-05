<?php
/**
 * @version     1.0.0
 * @package     com_ferrit
 * @copyright   © 2014. Все права защищены.
 * @license     GNU General Public License версии 2 или более поздней; Смотрите LICENSE.txt
 * @author      Alexander <alx.polyakov@gmail.com> - http://alx-pc.no-ip.org/
 */

// No direct access.
defined('_JEXEC') or die;

jimport('joomla.application.component.controlleradmin');

/**
 * Campains list controller class.
 */
class FerritControllerCampaigns extends JControllerAdmin
{
	/**
	 * Proxy for getModel.
	 * @since	1.6
	 */
	public function getModel($name = 'Campaign', $prefix = 'FerritModel')
	{
		$model = parent::getModel($name, $prefix, array('ignore_request' => true));
		return $model;
	}
    
    
	/**
	 * Method to save the submitted ordering values for records via AJAX.
	 *
	 * @return  void
	 *
	 * @since   3.0
	 */
	public function saveOrderAjax()
	{
		// Get the input
		$input = JFactory::getApplication()->input;
		$pks = $input->post->get('cid', array(), 'array');
		$order = $input->post->get('order', array(), 'array');

		// Sanitize the input
		JArrayHelper::toInteger($pks);
		JArrayHelper::toInteger($order);

		// Get the model
		$model = $this->getModel();

		// Save the ordering
		$return = $model->saveorder($pks, $order);

		if ($return)
		{
			echo "1";
		}

		// Close the application
		JFactory::getApplication()->close();
	}

    public function license(){
        $res = FerritHelper::checkLicense(true);
        if ($res) {
           $this->setRedirect('index.php?option=com_ferrit&view=campaigns', 'LICENSE_OK');
        } else {
            $this->setRedirect('index.php?option=com_ferrit&view=campaigns', 'LICENSE_FAILED');

        }


    }

    
    
}