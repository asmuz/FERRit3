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
 * Supports an HTML select list of categories
 */
class JFormFieldPayed  extends JFormField
{
    /**
     * The form field type.
     *
     * @var		string
     * @since	1.6
     */
    protected $type = 'payed';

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


        //Load user
        $user_id = $this->value;
        if ($user_id) {
            $user = JFactory::getUser($user_id);
        } else {
            $user = JFactory::getUser();
            $html[] = '<input type="hidden" name="'.$this->name.'" value="'.$this->value.'" />';
        }
        if ($this->value == 1) {
            $text = JText::_('JYES');
        } else {
            $text = JText::_('JNO');
        }
        $html[] = "<div>". $text . "</div>";

        return implode($html);
    }
}