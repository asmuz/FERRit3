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
class FerritModelMyWithdraws extends JModelList
{

    /**
     * Constructor.
     *
     * @param    array    An optional associative array of configuration settings.
     * @see        JController
     * @since    1.6
     */
    public function __construct($config = array())
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = array(
                                'id', 'a.id',
                'ordering', 'a.ordering',
                'state', 'a.state',
                'created_by', 'a.created_by',
                'sum', 'a.sum',
                'user_id', 'a.user_id',
                'payed', 'a.payed',

            );
        }
        parent::__construct($config);
    }

    /**
     * Method to auto-populate the model state.
     *
     * Note. Calling getState in this method will result in recursion.
     *
     * @since    1.6
     */
    protected function populateState($ordering = null, $direction = null)
    {


        // Initialise variables.
        $app = JFactory::getApplication();

        // List state information
        $limit = $app->getUserStateFromRequest('global.list.limit', 'limit', $app->getCfg('list_limit'));
        $this->setState('list.limit', $limit);

        $limitstart = $app->input->getInt('limitstart', 0);
        $this->setState('list.start', $limitstart);

        if ($list = $app->getUserStateFromRequest($this->context . '.list', 'list', array(), 'array')) {
            foreach ($list as $name => $value) {
                // Extra validations
                switch ($name) {
                    case 'fullordering':
                        $orderingParts = explode(' ', $value);

                        if (count($orderingParts) >= 2) {
                            // Latest part will be considered the direction
                            $fullDirection = end($orderingParts);

                            if (in_array(strtoupper($fullDirection), array('ASC', 'DESC', ''))) {
                                $this->setState('list.direction', $fullDirection);
                            }

                            unset($orderingParts[count($orderingParts) - 1]);

                            // The rest will be the ordering
                            $fullOrdering = implode(' ', $orderingParts);

                            if (in_array($fullOrdering, $this->filter_fields)) {
                                $this->setState('list.ordering', $fullOrdering);
                            }
                        } else {
                            $this->setState('list.ordering', $ordering);
                            $this->setState('list.direction', $direction);
                        }
                        break;

                    case 'ordering':
                        if (!in_array($value, $this->filter_fields)) {
                            $value = $ordering;
                        }
                        break;

                    case 'direction':
                        if (!in_array(strtoupper($value), array('ASC', 'DESC', ''))) {
                            $value = $direction;
                        }
                        break;

                    case 'limit':
                        $limit = $value;
                        break;

                    // Just to keep the default case
                    default:
                        $value = $value;
                        break;
                }

                $this->setState('list.' . $name, $value);
            }
        }

        // Receive & set filters
        if ($filters = $app->getUserStateFromRequest($this->context . '.filter', 'filter', array(), 'array')) {
            foreach ($filters as $name => $value) {
                $this->setState('filter.' . $name, $value);
            }
        }

        $this->setState('list.ordering', $app->input->get('filter_order'));
        $this->setState('list.direction', $app->input->get('filter_order_Dir'));
    }

    /**
     * Build an SQL query to load the list data.
     *
     * @return    JDatabaseQuery
     * @since    1.6
     */
    protected function getListQuery()
    {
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
        if (in_array($payed, array(0, 1), true)) {
            $query->where('a.payed='.$payed);
        }

        $payment_system = $this->getState('filter.paymentsystem');
        if (!$payment_system == ''){
            $query->where('ps.id='.(int)$payment_system);

        }

        $user_id = JFactory::getUser()->id;

        $query->where('a.user_id='.(int)$user_id);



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

        return $query;
    }
    public function getPaymentSystems(){
        $user = JFactory::getUser();
        if ($user->guest){
            throw new Exception(JText::_('AUTH_REQUIRED'));
        }
        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('ups.*, ps.title')
            ->from('#__ferrit_users_paymentsystems as ups')
            ->leftJoin('#__ferrit_paymentsystems as ps on ps.id=ups.paymentsystem_id')
            ->where('ups.user_id='.$user->id);
        $db->setQuery($sql);
        return $db->loadObjectList();
    }

    public function getTotalWage($user=null)
    {
        if ($user === null) {
            $user = JFactory::getUser();
        }

        if(is_integer($user) || is_string($user)){
            $user = JFactory::getUser($user);
        }

        if ($user->guest){
            return false;
        }
        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('sum(`sum`) as csum')
            ->from('#__ferrit_payments')
            ->where('user_id='.$user->id);


        $db->setQuery($sql);



        $row = $db->loadObject();
        if ($row->csum == null) {
            return 0;
        }
        return $row->csum ;

    }

    public function getTotalWithdraws($user=null)
    {
        if ($user === null) {
            $user = JFactory::getUser();
        } elseif (!is_object($user)) {
            $user = JFactory::getUser((int)$user);
        }

        if ($user->guest){
            return false;
        }
        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);

        $sql->select('(SELECT sum(sum) as payed_sum FROM #__ferrit_withdraws  WHERE payed=1 and user_id='
                        .(int)$user->id.')  as payed_sum');
        $sql->select('(SELECT sum(sum) as payed_sum FROM #__ferrit_withdraws  WHERE payed=0 and user_id='
            .(int)$user->id.')  as unpayed_sum');

        $sql->select('(SELECT sum(virtual_sum) as payed_virtual_sum1 FROM #__ferrit_withdraws  WHERE payed=1 and user_id='
            .(int)$user->id.')  as payed_virtual_sum');

        $db->setQuery($sql);


        $row = $db->loadObject();

        if ($row->payed_sum == null) {
            $row->payed_sum  = 0;
        }
        if ($row->unpayed_sum == null) {
            $row->unpayed_sum  = 0;
        }

        if( $row->payed_virtual_sum == null){
            $row->payed_virtual_sum = 0;
        }

        return $row;
    }


    public function getItems()
    {
        $items = parent::getItems();
        foreach($items as $item){
	
					$item->payed_text = JText::_('COM_FERRIT_WITHDRAWS_PAYED_OPTION_' . strtoupper($item->payed));
}
        return $items;
    }
}