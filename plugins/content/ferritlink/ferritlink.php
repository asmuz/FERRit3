<?php
/**
 * @copyright	Copyright (c) 2014 alx. All rights reserved.
 * @license		GNU General Public License version 2 or later; see LICENSE.txt
 */

// no direct access
defined('_JEXEC') or die;

jimport('joomla.plugin.plugin');

/**
 * content - Referrers link Plugin
 *
 * @package		Joomla.Plugin
 * @subpakage	alx.referrerslink
 */
class plgContentFerritlink extends JPlugin {

	/**
	 * Constructor.
	 *
	 * @param 	$subject
	 * @param	array $config
	 */
	function __construct(&$subject, $config = array()) {
		// call parent constructor
		parent::__construct($subject, $config);
	}

    public function onContentPrepare($context, &$article, &$params, $page = 0)
    {
        // Don't run this plugin when the content is being indexed
        if ($context == 'com_finder.indexer')
        {
            return true;
        }

        if (strpos($article->text, 'ferritlink') === false )
        {
            return true;
        }

        $regex		= '/{ferritlink\s(.*?)}/i';

        $user = JFactory::getUser();
        preg_match_all($regex, $article->text, $matches, PREG_SET_ORDER);
        if ($user->guest){
            foreach ($matches as $match){
                $parts = explode('|', $match[1], 2);
                if (count($parts) == 1) {
                    $to = '';
                }   else {
                    $to = $parts[1];
                }
                $article->text = str_replace($match[0], addcslashes($to, '\\$'), $article->text);
            }
            return true;
        }



        //dump($matches);

        $uri = JUri::getInstance();
        $user = JFactory::getUser();
        JModelLegacy::addIncludePath( JPATH_BASE.'/administrator/components/com_ferrit/models');
        $model = JModelLegacy::getInstance('User', 'FerritModel');
        JTable::addIncludePath( JPATH_BASE.'/administrator/components/com_ferrit/tables');
        $tbl = JTable::getInstance('User', 'FerritTable');

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('*')->from('#__ferrit_users')->where('user_id='.$user->id);
        $db->setQuery($sql);
        $ref_user = $db->loadObject();
        if (!is_object($ref_user)) {
            $data = array(
                'user_id' => $user->id,
                'alias' => $user->id,
                'parent_id' => 1,
            );
            $model->save($data);
            $db->setQuery($sql);
            $ref_user = $db->loadObject();
        }
        $component_params = JComponentHelper::getParams('com_ferrit');
        $var_name = $component_params->get('var_name', 'referrer_id');
        $uri->setVar($var_name, $ref_user->id);

        foreach ($matches as $match){
            $from =  $match[0];
            $parts = explode('|', $match[1], 2);
            $to = '<a class="ref-link" href="'.$uri.'">'.$parts[0].'</a>';
            $article->text = str_replace($match[0], addcslashes($to, '\\$'), $article->text);

        }

        $regex		= '/{ferritfragment\s(.*?)}/i';
        preg_match_all($regex, $article->text, $matches, PREG_SET_ORDER);
        foreach ($matches as $match){
            $from =  $match[0];
            $tail = $var_name.'='.$ref_user->id;
            if(JFactory::getApplication()->get('seo')){
                $to = '?' . $tail;
            } else {
                $to = '&' . $tail;
            }
            $article->text = str_replace($from, $to, $article->text);
        }

    }
	
}