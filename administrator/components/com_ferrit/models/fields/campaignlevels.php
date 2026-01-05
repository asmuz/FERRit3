<?php
/**
 * @version     1.0.0
 * @package     com_ferrit
 * @copyright   © 2014. Все права защищены.
 * @license     GNU General Public License версии 2 или более поздней; Смотрите LICENSE.txt
 * @author      Alexander <alx.polyakov@gmail.com> - http://alx-pc.no-ip.org/
 */

defined('JPATH_BASE') or die;

jimport('joomla.html.html');
jimport('joomla.form.formfield');

/**
 * Supports an HTML select list of categories
 */
class JFormFieldCampaignlevels extends JFormField
{
    protected static $_sprintf_loaded = false;

    /**
     * The form field type.
     *
     * @var		string
     * @since	1.6
     */
    protected $type = 'Campaignlevels';

    /**
     * Method to get the field input markup.
     *
     * @return	string	The field input markup.
     * @since	1.6
     */
    protected function getInput()
    {
        $doc = JFactory::getDocument();
        if (!self::$_sprintf_loaded){
            $doc->addScript('/components/com_ferrit/assets/js/sprintf.min.js');
            self::$_sprintf_loaded = true;

        }
        $html = array();
        if (is_string($this->value)){
            $this->value = json_decode($this->value);
        }

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('*')->from('#__ferrit_usergroups')->where('state=1');
        $db->setQuery($sql);
        $groups = $db->loadObjectList();


        $class          = !empty($this->class) ? ' class="required campaignlevels ' . $this->class . '"' : ' class="campaignlevels"';
        $required       = '';//$this->required ? ' aria-required="true"' : '';
        $autofocus      = ''; //$this->autofocus ? ' autofocus' : '';

        $tpl = '';
        // Including fallback code for HTML5 non supported browsers.
        JHtml::_('jquery.framework');
        JHtml::_('script', 'system/html5fallback.js', false, true);
        $doc->addScriptDeclaration("var PREMIUM_FOR_LEVEL_AND_GROUP='".JText::_('PREMIUM_FOR_LEVEL_AND_GROUP')."';");


        // Start the checkbox field output.
        $html[] = '<fieldset id="' . $this->id . '"' .  $required . $autofocus . '>';
        $html[] = '<div class="levels">';


        if ($this->value==''){
            $this->value = array(1=>0);
        }
        //dump($this->getAttribute('name'));
        $groups_js = array();
        foreach ($groups as $group){
            $groups_js[$group->id] = $group->title;

            if (isset($level_data[$group->id])){
                $v=$level_data[$group->id];

            } else {
                $v = 0;
            }

        }
//        $doc->addScriptDeclaration("var JS_TPL='".implode('', $js_tpl)."';");
        $doc->addScriptDeclaration("var groups_data = ".json_encode($groups_js).";");
        foreach ($this->value as $level_key=>$level_data){
            $html[] = '<ul class="group-level unstyled inline well"><h3>Уровень '.$level_key.'</h3>';
            $level_data = $level_data;

            foreach ($groups as $group){

                $key = $group->id;
                if (isset($level_data->$key)){
                    $v=$level_data->$key;


                } else {
                    $v = 0;

                }


                //dump($v);
                $html[] = '<li><h4>'.$group->title.'</h4>';
                $html[] = '<input class="input-small level-'.$level_key.'" type="text" id="' . $this->id . '_'. $level_key .'_'. $key .
                    '" name="' . $this->name . '['.$level_key. ']['.$key.']" value="'
                    . (float)$v . '"' .  $class .   '/>';
                /*$html[] = '<label for="' . $this->id . '_'. $level_key .'_'. $key . '"' . $class . '>'
                    . JText::sprintf('PREMIUM_FOR_LEVEL_AND_GROUP', $level_key, $group->title). '</label>';*/
                $html[] = '</li>';
            }
            $html[] = '</ul>';
        }

        $html[] = '</div>';
        $html[] = '<ul class="buttons unstyled inline">';
        $html[] = '<li><button class="btn btn-success add-level"><span class="icon-save-new" id="'.$this->id.'-add-button"></span>'.JText::_('ADD_PREMIUM_FOR_NEXT_LEVEL').'</button></li>';
        $html[] = '<li><button class="btn btn-warning del-level"><span class="icon-minus-sign" id="'.$this->id.'-del-button"></span>'.JText::_('COM_FERRIT_DEL_LEVEL').'</button></li>';
        $html[] = '</ul>';
        $html[] = '</fieldset>';

        return implode('', $html);
    }
}

