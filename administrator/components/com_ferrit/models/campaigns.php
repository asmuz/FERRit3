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
class FerritModelCampaigns extends JModelList {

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
                'total',
                'recipient', 'a.recipient_user_id',
                'component', 'a.component',
                'items'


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

        // Load the filter state.
        $search = $app->getUserStateFromRequest($this->context . '.filter.search', 'filter_search');
        $this->setState('filter.search', $search);

        $component = $app->getUserStateFromRequest($this->context . '.filter.search', 'filter_component');
        $this->setState('filter.component', $component);

        $published = $app->getUserStateFromRequest($this->context . '.filter.state', 'filter_published', '', 'string');
        $this->setState('filter.state', $published);

        $recipient = $app->getUserStateFromRequest($this->context . '.filter.recipient', 'filter_recipient', '', 'string');
        $this->setState('filter.recipient', $recipient);


        $items = $app->getUserStateFromRequest($this->context . '.filter.items', 'filter_items', array(), 'array');
        $this->setState('filter.items', $items);
        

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

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('*')->from('#__ferrit_usergroups');
        $db->setQuery($sql);
        if(count($db->loadObjectList()) == 0){
            JFactory::getApplication()->redirect('index.php?option=com_ferrit&view=usergroups', 'COM_FERRIT_CREATE_USERGROUPS_FIRST');
        }

        // Create a new query object.
        $db = $this->getDbo();
        $query = $db->getQuery(true);

        $query->select('min(id) as gid')->from('#__ferrit_usergroups')->where('state=1');
        $db->setQuery($query);
        $row = $db->loadObject();
        $min_grp = $row->gid;

        $query = $db->getQuery(true);

        // Select the required fields from the table.
        $query->select('a.id, a.state, a.title, a.publish_up, a.publish_down ');
        $query->from('`#__ferrit_campaigns` AS a');

        
		// Join over the users for the checked out user
		$query->select("uc.name AS editor");
		$query->join("LEFT", "#__users AS uc ON uc.id=a.checked_out");
		// Join over the user field 'created_by'
		$query->select('created_by.name AS created_by');
		$query->join('LEFT', '#__users AS created_by ON created_by.id = a.created_by');

        //$query->leftJoin('#__ferrit_payments as p on a.id=p.campaign_id')
        $query->leftJoin('(select sum(sum) as total, campaign_id  from #__ferrit_payments group by campaign_id ) as sumtbl on sumtbl.campaign_id = a.id');
        $query->select('sumtbl.total');


        $query->leftJoin('#__users as r on a.recipient_user_id=r.id');
        $query->select("concat(r.name,'(', r.username, ')') as recipient");

        //$query->leftJoin('#__ferrit_campaign_levels as cl on a.id=cl.campaign_id');
        //$query->select('count(cl.level) as levels_count');
        //$query->where('')
        $query->leftJoin('(select count(cl.level) as levels_count, campaign_id
        from #__ferrit_campaign_levels as cl where cl.usergroup_id='.$min_grp.' group by campaign_id) as levcnt on levcnt.campaign_id = a.id');
        $query->select('levcnt.levels_count');



		// Filter by published state
		$published = $this->getState('filter.state');
		if (is_numeric($published)) {
			$query->where('a.state = ' . (int) $published);
		} else if ($published === '') {
			$query->where('(a.state IN (0, 1))');
		}

        // Filter by search in title
        $search = $this->getState('filter.search');
        if (!empty($search)) {
            if (stripos($search, 'id:') === 0) {
                $query->where('a.id = ' . (int) substr($search, 3));
            } else {
                $search = $db->Quote('%' . $db->escape($search, true) . '%');
                
            }
        }



        $recipient = $this->getState('filter.recipient');
        if ($recipient) {
            $query->where('a.recipient_user_id='.(int)$recipient);
        }

        $items = $this->getState('filter.items');
        $query->innerJoin('#__ferrit_campaigns_to_items as ri on ri.campaign_id=a.id');
        //var_dump($items);
        if (count($items)){

            $or = array();
            foreach($items as $value){
                $parts = explode('_', $value);
                $itemid = $parts[count($parts)-1];
                unset($parts[count($parts)-1]);
                $value = implode('_', $parts);
                $or[] = '(ri.plugin='.$db->quote($value).' and ri.item_id='.(int)$itemid. ')';
            }
            $query->where( implode(' OR ', $or));
        }

        $com =  $this->getState('filter.component');
        if ($com){
            $query->where('ri.plugin='.$db->quote($com));
        }

        $query->group('a.id');
//        echo '<pre>'.($query->__toString()).'</pre>';

//        $com =  $this->getState('filter.component');
//        if($com){
//            $query->where('a.component='.$db->quote($com));
//        }


        // Add the list ordering clause.
        $orderCol = $this->state->get('list.ordering');
        $orderDirn = $this->state->get('list.direction');
        if ($orderCol && $orderDirn) {
            $query->order($db->escape($orderCol . ' ' . $orderDirn));
        }

//        echo (str_replace('#__', 'reff1_',$query->__toString()));
//
//        die();

        return $query;
    }

    public function getItems() {
        $items = parent::getItems();
        $db = JFactory::getDbo();
        $dispatcher = JEventDispatcher::getInstance();
        JPluginHelper::importPlugin('system');
        foreach($items as &$item){
            $item->products = array();
            $sql = $db->getQuery(true);
            $sql->select('distinct plugin as component, item_id')->from('#__ferrit_campaigns_to_items')
            ->where('campaign_id='.$item->id);
            $db->setQuery($sql);
            $rows = $db->loadObjectList();
            foreach($rows as &$v){

                $dispatcher->trigger('onItemTitleRequest', 'com_ferrit.campaign', $v, array());
            }
        }
        return $items;
    }

}
