<?php
/**
 * @version     1.0.0
 * @package     com_ferrit
 * @copyright   © 2014. Все права защищены.
 * @license     GNU General Public License версии 2 или более поздней; Смотрите LICENSE.txt
 * @author      Alexander <alx.polyakov@gmail.com> - http://alx-pc.no-ip.org/
 */

// No direct access.
defined('_JEXEC') or die;

jimport('joomla.application.component.modeladmin');

/**
 * Referrers model.
 */
class FerritModelProfile extends JModelAdmin
{
    protected $text_prefix = 'COM_FERRIT';


    /**
     * Returns a reference to the a Table object, always creating it.
     *
     * @param	type	The table type to instantiate
     * @param	string	A prefix for the table class name. Optional.
     * @param	array	Configuration array for model. Optional.
     * @return	JTable	A database object
     * @since	1.6
     */
    public function getTable($type = 'Profile', $prefix = 'FerritTable', $config = array())
    {
        return JTable::getInstance($type, $prefix, $config);
    }

    /**
     * Method to get the record form.
     *
     * @param	array	$data		An optional array of data for the form to interogate.
     * @param	boolean	$loadData	True if the form is to load its own data (default case), false if not.
     * @return	JForm	A JForm object on success, false on failure
     * @since	1.6
     */
    public function getForm($data = array(), $loadData = true)
    {
        // Initialise variables.
        $app	= JFactory::getApplication();

        // Get the form.
        $form = $this->loadForm('com_ferrit.profile', 'profile', array('control' => 'jform', 'load_data' => $loadData));


        if (empty($form)) {
            return false;
        }

        return $form;
    }

    /**
     * Method to get the data that should be injected in the form.
     *
     * @return	mixed	The data for the form.
     * @since	1.6
     */
    protected function loadFormData()
    {
        // Check the session for previously entered form data.
        $data = JFactory::getApplication()->getUserState('com_ferrit.edit.user.data', array());

        if (empty($data)) {
            $data = $this->getItem();

        }

        return $data;
    }


    public function save($data){
        //dump($data);
        //return parent::save($data);
        if (!isset($data['paymentsystems'])){
            return false;
        }
        $db = JFactory::getDbo();
        $tbl = JTable::getInstance('UserPaymentsystem', 'FerritTable');

        $data['UserPaymentsystems'] = (array)$data['paymentsystems'];

        foreach ($data['UserPaymentsystems'] as $key=>$value) {
            //$tbl->load(array('user_id'=>$data['usert_id'], 'paymentsystem_id'=>$key));
            $d = array('user_id'=>$data['user_id'], 'paymentsystem_id'=>$key, 'value'=>$value);

            $sql = $db->getQuery(true);
            $sql->select('id')->from('#__ferrit_users_paymentsystems')
                ->where('user_id='.$data['user_id'])
                ->where('paymentsystem_id='.$key);
            $db->setQuery($sql);
            $row = $db->loadObject();
            $to_delete = array();
            if(is_object($row)){
                $d['id'] = $row->id;
                if ($d['value'] == ''){
//                    $to_delete[] = $d['id'];
                }
            } else {

            }
            $tbl = JTable::getInstance('UserPaymentsystem', 'FerritTable');
            if ($d['value'] == ''){
//                continue;
            }
            if(!$tbl->bind($d)) {

            };
            if (!$tbl->check()){

            };
            if(!$tbl->store()){

            };

        }
        //$sql = $db->getQuery(true);
    }

    /**
     * Method to get a single record.
     *
     * @param	integer	The id of the primary key.
     *
     * @return	mixed	Object on success, false on failure.
     * @since	1.6
     */
    public function getItem($pk = null)
    {
        $item = JFactory::getUser();

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('*')->from('#__ferrit_users_paymentsystems')->where('user_id='.$item->id);
        $db->setQuery($sql);
        $rows = $db->loadObjectList();
        $item->paymentsystems = array();
        foreach ($rows as $v) {
            $item->paymentsystems[$v->paymentsystem_id] = $v->value;
        }


        return $item;
    }

    /**
     * Prepare and sanitise the table prior to saving.
     *
     * @since	1.6
     */
    protected function prepareTable($table)
    {
        jimport('joomla.filter.output');

        if (empty($table->id)) {

            // Set ordering to the last item if not set
            if (@$table->ordering === '') {
                $db = JFactory::getDbo();
                $db->setQuery('SELECT MAX(ordering) FROM #__ferrit_users');
                $max = $db->loadResult();
                $table->ordering = $max+1;
            }

        }
    }

}