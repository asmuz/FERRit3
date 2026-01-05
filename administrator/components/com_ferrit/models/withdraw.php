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
class FerritModelWithdraw extends JModelAdmin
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
	public function getTable($type = 'Withdraw', $prefix = 'FerritTable', $config = array())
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
		$form = $this->loadForm('com_ferrit.withdraw', 'withdraw', array('control' => 'jform', 'load_data' => $loadData));
        
        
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
		$data = JFactory::getApplication()->getUserState('com_ferrit.edit.withdraw.data', array());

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
				$db->setQuery('SELECT MAX(ordering) FROM #__ferrit_withdraws');
				$max = $db->loadResult();
				$table->ordering = $max+1;
			}

		}
	}

    public function payed($pks, $payed){
        if (empty($pks)){
            return true;
        }
        $db = JFactory::getDbo();
        $q = $db->getQuery(true);
        $q->update('#__ferrit_withdraws')
            ->set('payed='.(int)$payed)
            ->where('id in(' . implode(', ', $pks). ')');
        $db->setQuery($q);
        $db->execute();
        $this->addTablePath(JPATH_COMPONENT_ADMINISTRATOR.'/tables');
        $table = JTable::getInstance('Withdraw', 'FerritTable', array());
        if (!$db->getErrorMsg()){
            $params = JComponentHelper::getParams('com_ferrit');
            if ($params->get('on_withdraw_request_create', 0) == 1 && $payed) {
                foreach($pks as $id){
                    $table->load($id);
                    $withdraw = $table;

                    $mail = JFactory::getMailer();
                    $config = JFactory::getConfig();
                    $mail->IsHTML(TRUE);
                    $sender[0] = $config->get('mailfrom');
                    $sender[1] = $config->get('fromname');
                    $mail->setSender($sender);
                    $r_user = JFactory::getUser($withdraw->user_id);

                    $mail->AddAddress($r_user->email);
                    $body = $params->get('withdraw_request_complete_text');
                    $subject = $params->get('withdraw_request_complete_subj');
                    $transaction = new stdClass();
                    $transaction->sum = $withdraw->sum;
                    $transaction->id = $withdraw->id;
                    $body = FerritHelper::email_text(null, $body, $r_user, $transaction, $withdraw);
                    $subject = FerritHelper::email_text(null, $subject, $r_user, $transaction, $withdraw);

                    if ($params->get('messages_format', 1) ==0){
                        $body = strip_tags(str_replace("<br />", "\n", $body));
                        $mail->IsHTML(FALSE);
                    }
                    $mail->setBody(JMailHelper::cleanBody($body));
                    $mail->setSubject(JMailHelper::cleanSubject($subject));
                    $mail->Send();

                }


            }


            return true;
        }
        return false;

    }

}