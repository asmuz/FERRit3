<?php
/**
 * @copyright	@copyright	Copyright (c) 2016 private. All rights reserved.
 * @license		http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 */

// no direct access
defined('_JEXEC') or die;

// include the syndicate functions only once
require_once __DIR__ . '/helper.php';


$class_sfx = htmlspecialchars($params->get('class_sfx'));
$user = JFactory::getUser();

if ($user->id){
    require(JModuleHelper::getLayoutPath('mod_ferrit_wages', $params->get('layout', 'default')));
}
