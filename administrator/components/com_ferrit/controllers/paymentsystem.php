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
 * Paymentsystem controller class.
 */
class FerritControllerPaymentsystem extends JControllerForm
{

    function __construct() {
        $this->view_list = 'paymentsystems';
        parent::__construct();
    }

}