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
class FerritModelUsers extends JModelList {

    protected $_items =null;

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
                'ordering', 'a.ordering',
                'state', 'a.state',
                'created_by', 'a.created_by',
                'partners_join.total', 'beneficiary_join.total', 'total_wage_join.total',
                'u.name', 'pu.name', 'ug.title', 'payed_join.total', 'unpayed_join.total',
            );
        }

        parent::__construct($config);
    }

    protected $_filter_vars = array(
        'usergroup_id' => array('type'=>'string', 'default'=> '', 'var_name'=>'a.usergroup_id'),
        'parent_id'=> array('type'=>'string', 'default'=> '', 'var_name'=>'a.parent_id')
    );

    /**
     * Method to auto-populate the model state.
     *
     * Note. Calling getState in this method will result in recursion.
     */
    protected function populateState($ordering = null, $direction = null) {
        // Initialise variables.
        $app = JFactory::getApplication('administrator');

        // Load the filter state.
        $search = $app->getUserStateFromRequest($this->context . '.filter.search', 'filter_search');
        $this->setState('filter.search', $search);

//        $published = $app->getUserStateFromRequest($this->context . '.filter.state', 'filter_published', '', 'string');
//        $this->setState('filter.state', $published);

        foreach($this->_filter_vars as $name=>$type){
            $var = $app->getUserStateFromRequest($this->context . '.filter.'.$name, 'filter_'.$name, $type['default'], $type['type']);
            $this->setState('filter.'.$name, $var);
        }

        

        // Load the parameters.
        $params = JComponentHelper::getParams('com_ferrit');
        $this->setState('params', $params);

        // List state information.
        parent::populateState('a.id', 'asc');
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
        $this->_prepareData();

        // Create a new query object.
        $db = $this->getDbo();
        $query = $db->getQuery(true);

        $query->select('u.username, u.name, u.block, u.id AS juser_id, a.parent_id, a.lft, a.rgt, a.path, a.level');
        //SUM( ap.sum ) AS beneficiary_sum, ,  SUM( rp.sum ) AS partners_sum
        $query->leftJoin('(select sum(sum) as total, user_id from #__ferrit_payments where level=-1  group by user_id) as beneficiary_join on beneficiary_join.user_id=u.id');
        $query->select('beneficiary_join.total as beneficiary_sum');

        $query->leftJoin('(select sum(sum) as total, user_id from #__ferrit_payments where level>0  group by user_id) as partners_join on partners_join.user_id=u.id');
        $query->select('partners_join.total as partners_sum');

        $query->leftJoin('(select sum(sum) as total, user_id from #__ferrit_payments group by user_id) as total_wage_join on total_wage_join.user_id=u.id');
        $query->select('total_wage_join.total as total_wage');

        $query->leftJoin('(select sum(sum) as total, created_by from #__ferrit_withdraws where payed=\'1\' group by created_by ) as payed_join on payed_join.created_by=u.id ');
        $query->select('payed_join.total as total_withdraw_done');

        $query->leftJoin('(select sum(sum) as total, created_by from #__ferrit_withdraws where payed!=\'1\' group by created_by ) as unpayed_join on unpayed_join.created_by=u.id ');
        $query->select('unpayed_join.total as total_withdraw_undone');



        $query->select('a.id, a.user_id, a.usergroup_id');
        $query->select('pu.username as parent_username, pu.name as parent_name');
        $query->select('ug.title as usergroup_name, a.usergroup_id');
        $query->from('`#__users` AS u');
        $query->innerJoin('#__ferrit_users AS a ON a.user_id = u.id ');
        $query->leftJoin('#__ferrit_usergroups AS ug ON a.usergroup_id = ug.id ');
        $query->leftJoin('#__ferrit_users AS pru ON pru.id = a.parent_id');
        $query->leftJoin('#__users AS pu ON pru.user_id = pu.id ');
        $query->group('u.username, u.name, u.block, u.id, juser_id, a.parent_id, parent_username, parent_name, '
            .'a.lft, a.rgt, a.path, a.level, a.id, a.user_id');
        $query->group('a.id');


		// Filter by published state
		$published = $this->getState('filter.state');
		if (is_numeric($published)) {
			$query->where('u.block = ' . (int) $published);
		} else if ($published === '') {
			$query->where('(u.block  IN (0, 1))');
		}

        foreach($this->_filter_vars as $filter=>$type){
            $f = $this->getState('filter.'.$filter);
            switch($type['type']){
                case 'string':
                    if(is_numeric($f)){
                        $query->where($type['var_name'].'='.$f);
                    }
            }
        }

        $search = $this->getState('filter.search');

        // Add the list ordering clause.
        $orderCol = $this->state->get('list.ordering');
        $orderDirn = $this->state->get('list.direction');
        if ($orderCol && $orderDirn) {
            $query->order($db->escape($orderCol . ' ' . $orderDirn));
        }

//        echo '<pre>'.(str_replace('#__', 'reff1_', $query->__toString())).'</pre>';
        return $query;
    }

    protected function _prepareData()
    {
        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('u.id, r.user_id')
            ->from('#__users as u')
            ->leftJoin('#__ferrit_users as r on r.user_id=u.id')
            ->where('r.user_id is null');


        $db->setQuery($sql);
        $inserts = $db->loadColumn();
        $sql = $db->getQuery(true);
        $sql->select('id')->from('#__ferrit_usergroups')->where('is_default=1');
        $db->setQuery($sql);
        $grp = $db->loadObject();


        
        if (!empty($inserts)){
            $sql = $db->getQuery(true);
            $sql->select('max(ordering)')->from('#__ferrit_users')->where('parent_id=1');
            $db->setQuery($sql);
            $order = $db->loadColumn();
            $order  = (int)$order[0] + 1;
            $sql = $db->getQuery(true);
            $sql->insert('#__ferrit_users')->columns('user_id, alias, parent_id, level, ordering, usergroup_id');
            foreach($inserts as $v){
                $data = array(
                    'user_id' => $v,
                    'alias' => $v,
                    'parent_id' => 1,
                    'level' => 1,
                    'ordering' => $order,
                    'usergroup_id' => $grp->id
                );
                $order++;
                $sql->values(implode(', ', array_values($data)));
            }
            $db->setQuery($sql);
            $db->execute();
            $table = $this->getTable();
            $table->rebuild(1);
        }

    }

    public function prepare(){
        $this->_prepareData();
    }


    public function getItems() {
        if ($this->_items !== null){
            return $this->_items;
        }
        $items = parent::getItems();
        $this->_items = $items;

        return $items;
    }
    public function getTable($name='User', $prefix='FerritTable', $options=array()){
        JTable::addIncludePath(JPATH_ADMINISTRATOR.'/components/com_ferrit/tables');
        return JTable::getInstance('User', 'FerritTable');
    }
}
