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
class JFormFieldComponent extends JFormField
{
    /**
     * The form field type.
     *
     * @var		string
     * @since	1.6
     */
    protected $type = 'Component';

    /**
     * Method to get the field input markup.
     *
     * @return	string	The field input markup.
     * @since	1.6
     */
    protected function getInput()
    {
        // Initialize variables.
        $html = array();
        $options = $this->getOptions();

        $html[] = JHtml::_('select.genericlist', $options, $this->name, $attribs = 'class="listComponents required"',
            $key = 'value', $text = 'text', $this->value);

        //return $options;
        return implode('', $html);

    }

    protected function getOptions()
    {
        $options = array();
        $params = array();
        $dispatcher = JEventDispatcher::getInstance();
        JPluginHelper::importPlugin('system');
        $dispatcher->trigger('onListAvailableComponents', array('com_ferrit.campaign', &$options, $params,));
        foreach($options as &$option){
            $option->text = JText::_(strtoupper($option->text .'_lbl'));
//            dump($option);
        }
        $options = array_merge(array(JHTML::_('select.option','', JText::_( 'Select component'))), $options);
        return $options;

    }
}