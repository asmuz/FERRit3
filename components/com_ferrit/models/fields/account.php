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
class JFormFieldAccount extends JFormField {

    /**
     * The form field type.
     *
     * @var		string
     * @since	1.6
     */
    protected $type = 'account';
    private $input_type;
    private $table;
    private $key_field;
    private $value_field;

    /**
     * Method to get the field input markup.
     *
     * @return	string	The field input markup.
     * @since	1.6
     */
    protected function getInput() {

        $user = JFactory::getUser();


        $html = '';

        //Load all the field options
        $db = JFactory::getDbo();
        $query = $db->getQuery(true);

        $query
            ->select(
                array(
                    'a.id as value',
                    "CONCAT_WS (': ', ps.title, a.value) as text"
                )
            )
            ->from('#__ferrit_users_paymentsystems as a')
            ->innerJoin('#__ferrit_paymentsystems as ps on ps.id=a.paymentsystem_id')
            ->where("a.value<>''")
            ;
        $query->where('a.user_id='.JFactory::getUser()->id);

        $db->setQuery($query);
        $results = $db->loadObjectList();

        $input_options = 'class="' . $this->getAttribute('class') . ' inputbox"';

        //Depends of the type of input, the field will show a type or another

        $options = array();

        //Iterate through all the results
        foreach ($results as $result) {
            $options[] = JHtml::_('select.option', $result->value, $result->text);
        }

        $value = $this->value;

        //If the value is a string -> Only one result
        if (is_string($value)) {
            $value = array($value);
        } else if (is_object($value)) { //If the value is an object, let's get its properties.
            $value = get_object_vars($value);
        }

        //If the select is multiple
        if ($this->multiple) {
            $input_options.= 'multiple="multiple"';
        } else {
            array_unshift($options, JHtml::_('select.option', '', JText::_('REFERRERS_SELECT_ACCOUNT')));
        }


        $html = JHtml::_('select.genericlist', $options, $this->name, $input_options, 'value', 'text', $value, $this->id);


        return $html;
    }

    /**
     * Wrapper method for getting attributes from the form element
     * @param string $attr_name Attribute name
     * @param mixed  $default Optional value to return if attribute not found
     * @return mixed The value of the attribute if it exists, null otherwise
     */
    public function getAttribute($attr_name, $default = null) {
        if (!empty($this->element[$attr_name])) {
            return $this->element[$attr_name];
        } else {
            return $default;
        }
    }

}
