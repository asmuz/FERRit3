<?php
/**
 * @version     1.0.0
 * @package     com_ferrit
 * @copyright   © 2014. Все права защищены.
 * @license     GNU General Public License версии 2 или более поздней; Смотрите LICENSE.txt
 * @author      Alexander <alx.polyakov@gmail.com> - http://alx-pc.no-ip.org/
 */

defined('_JEXEC') or die;

// Include dependancies
jimport('joomla.application.component.controller');

JFactory::getLanguage()->load('', JPATH_ADMINISTRATOR, 'ru-RU', true, false);
JFactory::getLanguage()->load('com_ferrit', JPATH_ADMINISTRATOR, 'ru-RU', true, false);
// Execute the task.
$controller	= JControllerLegacy::getInstance('Ferrit');

JLoader::register('JToolbarButtonFrontend', dirname(__FILE__) . '/helpers/buttons.php');
JLoader::register('JToolbarHelper', JPATH_ADMINISTRATOR.'/includes/toolbar.php');
JLoader::register('FerritHelper', JPATH_COMPONENT_ADMINISTRATOR.'/helpers/ferrit.php');

JTable::addIncludePath(JPATH_COMPONENT_ADMINISTRATOR.'/tables');
JModelLegacy::addIncludePath(JPATH_COMPONENT_ADMINISTRATOR.'/models');
JForm::addFieldPath(JPATH_COMPONENT_ADMINISTRATOR.'/models/fields');
JForm::addFormPath(JPATH_COMPONENT_ADMINISTRATOR.'/models/forms');

JModelLegacy::getInstance('Users', 'FerritModel')->prepare();



$lang = JFactory::getLanguage();
$base_dir = JPATH_ADMINISTRATOR;
$lang->load('joomla', $base_dir, $lang->getTag());


$controller->execute(JFactory::getApplication()->input->get('task'));
$controller->redirect();
