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
 * Withdraws list controller class.
 */
class FerritControllerWithdraws extends JControllerAdmin
{
	/**
	 * Proxy for getModel.
	 * @since	1.6
	 */
	public function getModel($name = 'Withdraw', $prefix = 'FerritModel', $config=array())
	{
        $config['ignore_request'] = true;
		$model = parent::getModel($name, $prefix, $config);
		return $model;
	}

    public function makePayed(){
        $input = JFactory::getApplication()->input;
        $pks = $input->post->get('cid', array(), 'array');
        JArrayHelper::toInteger($pks);

        $model = $this->getModel();
        $ret = $model->payed($pks, 1);
        if ($ret){
            $msg = JText::_('WITHDRAWS_PAYED');
            $type = 'message';

        } else {
            $msg = JText::_('WITHDRAWS_NOT_PAYED');
            $type = 'error';
        }
        $this->setRedirect('index.php?option=com_ferrit&view=withdraws', $msg, $type);

    }

    public function makeUnPayed(){
        $input = JFactory::getApplication()->input;
        $pks = $input->post->get('cid', array(), 'array');
        JArrayHelper::toInteger($pks);

        $model = $this->getModel();
        $ret = $model->payed($pks, 0);
        if ($ret){
            $msg = JText::_('WITHDRAWS_UNPAYED');
            $type = 'message';

        } else {
            $msg = JText::_('WITHDRAWS_NOT_UNPAYED');
            $type = 'error';
        }
        $this->setRedirect('index.php?option=com_ferrit&view=withdraws', $msg);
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
    
    
    
}