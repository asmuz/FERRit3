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
class FerritModelUser extends JModelAdmin
{
	/**
	 * @var		string	The prefix to use with controller messages.
	 * @since	1.6
	 */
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
	public function getTable($type = 'User', $prefix = 'FerritTable', $config = array())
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
		$form = $this->loadForm('com_ferrit.user', 'user', array('control' => 'jform', 'load_data' => $loadData));
        
        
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
		if ($item = parent::getItem($pk)) {

			//Do any procesing on fields here if needed

		}

		return $item;
	}

    public function save($data) {
        $result = parent::save($data);
        if (!$result){
            return false;
        }
        $balance_adjust_value = isset($data['balance_adjust_value']) ? floatval($data['balance_adjust_value']) : 0;
        if (!$balance_adjust_value){
            return true;
        }
        $payments_table = JTable::getInstance('Payment', 'FerritTable');

        $data = array('sum'=>$balance_adjust_value,
            'level'=>0,
            'registration_bonus'=>0,
            'referrer_id' => $data['id'],
            'campaign_id' => 0,
            'purchase_id' => 0,
            'payed_user_id'=>0,
            'user_id' => $data['user_id'],
            'plugin' => '',
            'created' => JFactory::getDate()->toSql(),
            'note' => (isset($data['balance_adjust_note']) && $data['balance_adjust_note']) ? $data['balance_adjust_note']
                : JText::_('COM_FERRIT_DEFAULT_ADJUST_NOTE_TEXT'),
        );
        $payments_table -> save($data);
        return true;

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