<?php

/**
 * @version     1.0.0
 * @package     com_ferrit
 * @copyright   © 2014. Все права защищены.
 * @license     GNU General Public License версии 2 или более поздней; Смотрите LICENSE.txt
 * @author      Alexander <alx.polyakov@gmail.com> - http://alx-pc.no-ip.org/
 */
defined('_JEXEC') or die;

jimport('joomla.application.component.modellist');

/**
 * Methods supporting a list of Referrers records.
 */
class FerritModelWithdraws extends JModelList {

    /**
     * Constructor.
     *
     * @param    array    An optional associative array of configuration settings.
     * @see        JController
     * @since    1.6
     */
    public function __construct($config = array()) {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = array(
                'id', 'a.id',
                'user_id', 'a.user_id',
                'sum', 'a.sum',
                'user_id', 'a.user_id',
                'payed', 'a.payed',
                'ps.id', 'paymentsystem',
                'created', 'a.created',
                'u.id'


            );
        }

        parent::__construct($config);
    }

    /**
     * Method to auto-populate the model state.
     *
     * Note. Calling getState in this method will result in recursion.
     */
    protected function populateState($ordering = null, $direction = null) {
        // Initialise variables.
        $app = JFactory::getApplication('administrator');

        $orderCol = $app->input->get('filter_order', 'a.ordering');

        if (!in_array($orderCol, $this->filter_fields))
        {
            $orderCol = 'a.id';
        }
        $this->setState('list.ordering', $orderCol);

        $listOrder = $app->input->get('filter_order_Dir', 'ASC');

        if (!in_array(strtoupper($listOrder), array('ASC', 'DESC', '')))
        {
            $listOrder = 'ASC';
        }
        $this->setState('list.direction', $listOrder);

        // Load the filter state.
        $filter_names = array('payed', 'user_id', 'paymentsystem', 'date_from', 'date_to');
        foreach ($filter_names as $key){
            $value = $app->getUserStateFromRequest($this->context . '.filter.'.$key, 'filter_'.$key);
            $this->setState('filter.'.$key, $value);
        }

        // Load the parameters.
        $params = JComponentHelper::getParams('com_ferrit');
        $this->setState('params', $params);

        // List state information.
        //parent::populateState('a.id', 'asc');
    }

    /**
     * Method to get a store id based on model configuration state.
     *
     * This is necessary because the model is used by the component and
     * different modules that might need different sets of data or different
     * ordering requirements.
     *
     * @param	string		$id	A prefix for the store id.
     * @return	string		A store id.
     * @since	1.6
     */
    protected function getStoreId($id = '') {
        // Compile the store id.
        $id.= ':' . $this->getState('filter.search');
        $id.= ':' . $this->getState('filter.state');

        return parent::getStoreId($id);
    }

    /**
     * Build an SQL query to load the list data.
     *
     * @return	JDatabaseQuery
     * @since	1.6
     */
    protected function getListQuery() {
        // Create a new query object.
        $db = $this->getDbo();
        $query = $db->getQuery(true);

        // Select the required fields from the table.
        $query->select(
                $this->getState(
                        'list.select', 'DISTINCT a.*'
                )
        );
        $query->from('`#__ferrit_withdraws` AS a');

        
		// Join over the users for the checked out user
		$query->select("uc.name AS editor");
		$query->join("LEFT", "#__users AS uc ON uc.id=a.checked_out");
		// Join over the user field 'created_by'
		$query->select('created_by.name AS created_by');
		$query->join('LEFT', '#__users AS created_by ON created_by.id = a.created_by');
		// Join over the user field 'user_id'
		$query->select('uo.name AS user_name');
        $query->select('uo.username AS user_login');
		$query->join('LEFT', '#__users AS uo ON uo.id = a.user_id');

        $query->join('INNER', '#__ferrit_users_paymentsystems as ups on ups.id=a.account_id')
            ->join('INNER', '#__ferrit_paymentsystems as ps on ps.id=ups.paymentsystem_id');

        $query->select('ps.title as payment_system');
        $query->select('ups.value as account');

		// Filter by published state
		$published = $this->getState('filter.state');
		if (is_numeric($published)) {
			$query->where('a.state = ' . (int) $published);
		} else if ($published === '') {
			$query->where('(a.state IN (0, 1))');
		}

        // Filter by search in title
        $search = $this->getState('filter.search');
        /*if (!empty($search)) {
            if (stripos($search, 'id:') === 0) {
                $query->where('a.id = ' . (int) substr($search, 3));
            } else {
                $search = $db->Quote('%' . $db->escape($search, true) . '%');
                
            }
        }*/

        $payed =  $this->getState('filter.payed');


        if ($payed != '') {
            $query->where('a.payed='.$payed);
        }

        $payment_system = $this->getState('filter.paymentsystem');
        if (!$payment_system == ''){
            $query->where('ps.id='.(int)$payment_system);

        }

        $user_id = $this->getState('filter.user_id');
        if (!$user_id == ''){
            $query->where('a.user_id='.(int)$user_id);

        }

        $date_from = $this->getState('filter.date_from');
        if (!$date_from == ''){
            $query->where('a.created>='.$db->quote($date_from.' 00:00:00'));
        }

        $date_to =  $this->getState('filter.date_to');
        if (!$date_to == ''){
            $date_to = JFactory::getDate($date_to.' 00:00:00');
            $date_to = $date_to->add(new DateInterval('P1D'));
            $query->where('a.created<'.$db->quote($date_to->toSql()));
        }



        // Add the list ordering clause.
        $orderCol = $this->state->get('list.ordering');
        $orderDirn = $this->state->get('list.direction');

        if ($orderCol && $orderDirn) {
            $query->order($db->escape($orderCol . ' ' . $orderDirn));
        }

     //   echo '<pre>'.($query->__toString()).'</pre>';
        return $query;
    }

    public function getItems() {
        $items = parent::getItems();
        
        return $items;
    }

}
