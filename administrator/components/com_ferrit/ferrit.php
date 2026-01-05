<?php
/**
 * @version     1.0.0
 * @package     com_ferrit
 * @copyright   © 2014. Все права защищены.
 * @license     GNU General Public License версии 2 или более поздней; Смотрите LICENSE.txt
 * @author      Alexander <alx.polyakov@gmail.com> - http://alx-pc.no-ip.org/
 */


// no direct access
defined('_JEXEC') or die;

// Access check.
if (!JFactory::getUser()->authorise('core.manage', 'com_ferrit'))
{
	throw new Exception(JText::_('JERROR_ALERTNOAUTHOR'));
}

// Include dependancies
jimport('joomla.application.component.controller');

require_once JPATH_COMPONENT_ADMINISTRATOR.'/helpers/ferrit.php';
FerritHelper::checkLicense();
$controller	= JControllerLegacy::getInstance('Ferrit');
$controller->execute(JFactory::getApplication()->input->get('task'));
$controller->redirect();
