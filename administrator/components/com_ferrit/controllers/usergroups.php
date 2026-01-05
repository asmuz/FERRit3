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
 * Users list controller class.
 */
class FerritControllerUserGroups extends JControllerAdmin
{

    public function getModel($name = 'userGroup', $prefix = 'FerritModel', $conf=array())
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

    public function make_default()
    {
        $input = JFactory::getApplication()->input;
        $pks = $input->post->get('cid', array(), 'array');

        if(empty($pks)){
            $this->setRedirect('index.php?option=com_ferrit&view=usergroups', 'COM_FERRIT_SELECT_ITEM_ERR_MESSAGE', 'error');
            return;
        }
        $pk = (int)$pks[0];

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->update('#__ferrit_usergroups')
            ->set('is_default=0');
        $db->setQuery($sql);
        $db->execute();
        $sql = $db->getQuery(true);
        $sql->update('#__ferrit_usergroups')
            ->set('is_default=1')
            ->where('id='.(int)$pk);
        $db->setQuery($sql);
        $db->execute();

        $this->setRedirect('index.php?option=com_ferrit&view=usergroups');
    }


}