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

jimport('joomla.application.component.controllerform');

/**
 * Campaign controller class.
 */
class FerritControllerCampaign extends JControllerForm
{

    function __construct() {
        $this->view_list = 'Campaigns';
        parent::__construct();
    }

    public function checkItems(){

        $input = JFactory::getApplication()->input;
        $req = array('items'=>$input->post->get('items', array(), 'array'),
            'date_from'=>$input->post->get('date_from', null, 'cmd'),
            'date_to'=>$input->post->get('date_to', null, 'cmd'));
//        $req = ;

        $model = $this->getModel();
        $result = $model->checkItems($req);

        echo new JResponseJson($result);
        JFactory::getApplication()->close();

    }

}