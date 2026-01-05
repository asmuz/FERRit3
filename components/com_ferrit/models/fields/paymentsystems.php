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
class JFormFieldPaymentsystems extends JFormField {

    /**
     * The form field type.
     *
     * @var		string
     * @since	1.6
     */
    protected $type = 'paymentsystems';

    protected function getInput(){
        $html = [];
        $db = JFactory::getDbo();
        $query = $db->getQuery(true);
        $query->select('*')->from('#__ferrit_paymentsystems')->where('state=1');
        $db->setQuery($query);
        $rows = $db->loadObjectList();

        foreach ($rows as $v) {
            if(isset($this->value[$v->id])){
                $value = $this->value[$v->id];
            } else {
                $value = '';
            }
            $html[] = '<label for="'.$this->id.'-'.$v->id.'">'.$v->title
                .'</label>'
                .'<input type="text" name="'.$this->name.'['. $v->id. ']' .'" id="'.$this->id.'-'.$v->id .'" value="'
                .$value .'"/>'
            ;
        }

        return implode('', $html);


    }
}