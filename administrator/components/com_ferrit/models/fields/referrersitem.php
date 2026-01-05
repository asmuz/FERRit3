<?php
/**
* @version     1.0.0
* @package     com_ferrit
* @copyright   © 2014. Все права защищены.
* @license     GNU General Public License версии 2 или более поздней; Смотрите LICENSE.txt
* @author      Alexander <alx.polyakov@gmail.com> - http://alx-pc.no-ip.org/
*/
defined('JPATH_BASE') or die;

jimport('joomla.form.formfield');

/**
* Supports a value from an external table
*/
class JFormFieldReferrersItem extends JFormField {

    protected $type = 'ReferrersItem';

    function getInput(){
       // dump('here');
        $html = array();
        $attr = '';

        // Initialize some field attributes.
        $attr .= $this->element['class'] ? ' class="' . (string)$this->element['class'] . ' dependentItem"' : 'class="dependentItem"';
        $attr .= ((string)$this->element['disabled'] == 'true') ? ' disabled="disabled"' : '';
        $attr .= $this->element['size'] ? ' size="' . (int)$this->element['size'] . '"' : '';
        $attr .= $this->multiple ? ' multiple="multiple"' : '';

        $options = $this->getOptions();

        $html[] = JHtml::_('select.groupedlist', $options, $this->name, array(
            'list.attr' => $attr,
            'id' => $this->id,
            'list.select' => $this->value,
            'group.items' => null,
            'option.key.toHtml' => false,
            'option.text.toHtml' => false
        ));

        return implode('', $html);

    }

    public function getOptions(){
        $options = array();
        if (!$this->multiple){
            $options[] = array(JHTML::_('select.option','', JText::_( 'Select item')));
        }
        $params = array();
        $prices = array();
        $dispatcher = JEventDispatcher::getInstance();
        JPluginHelper::importPlugin('system');
        $dispatcher->trigger('onListAvailableItems', array('com_ferrit.campaign', &$options, &$prices, $params));
        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('distinct plugin as component, item_id')->from('#__ferrit_campaigns_to_items');
        $db->setQuery($sql);
        $existing_campaigns = array();
        foreach((array)$db->loadObjectList() as $v){
            if (!isset($existing_campaigns[$v->component])){
                $existing_campaigns[$v->component] = array();
            }
            $existing_campaigns[$v->component][] = $v->item_id;
        }

        $ret_options  = array();


        foreach($options as $com=>$item){
            if (is_object($item)){
                $ret_options[] = $item;
                continue;
            }
            if (isset($existing_campaigns[$com])){
                $disabled_options = $existing_campaigns[$com];
            } else {
                $disabled_options  = array();
            }
            foreach($item as &$option){
                if(in_array($option->value, $disabled_options)){
                    $option->disable = true;
                }
            }

            $ret_options[JText::_(strtoupper($com.'_lbl'))] = $item;
        }
        JFactory::getDocument()->addScriptDeclaration('var item_prices='.json_encode($prices).';');

        //var_dump($ret_options);
        return $ret_options;

    }

}