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
class FerritModelTransactions extends JModelList {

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
                'id', 'a.id', 'u.name', 'pu.name', 'a.level', 'a.plugin',
                'a.purchase_sum', 'a.sum', 'a.created'


            );
        }

        parent::__construct($config);
    }

    protected $_filter_vars = array(
//        'campaign_id' => array('type'=>'string', 'default'=> '', 'var_name'=>'a.campaign_id'),
        'usergroup' => array('type'=>'string', 'default'=> '', 'var_name'=>'ug.id'),
        'component' => array('type'=>'string', 'default'=> '', 'var_name'=>'a.plugin'),
        'level' =>  array('type'=>'string', 'default'=> '', 'var_name'=>'a.level')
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
        foreach($this->_filter_vars as $name=>$type){
            $var = $app->getUserStateFromRequest($this->context . '.filter.'.$name, 'filter_'.$name, $type['default'], $type['type']);
//            var_dump('filter_'.$name. '--' .$var);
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

        // Create a new query object.
        $db = $this->getDbo();
        $query = $db->getQuery(true);

        $query->select('a.*')
            ->from('#__ferrit_payments as a');

        $query->leftJoin('#__users as u on a.user_id=u.id');
        $query->select('u.name as user_name, u.username as user_username');

        $query->leftJoin('#__ferrit_users as ru on ru.user_id=u.id');
        $query->select('ru.usergroup_id, ru.parent_id');

        $query->leftJoin('#__ferrit_users as pru on pru.id=ru.parent_id');
        $query->select('pru.id as parent_user_id');

        $query->leftJoin('#__users as pu on pru.user_id=pu.id');
        $query->select('pu.name as parent_name, u.username as parent_username');


        $query->leftJoin('#__ferrit_usergroups as ug on ru.usergroup_id=ug.id')
            ->select('ug.title as usergroup_name');

        foreach($this->_filter_vars as $filter=>$type){
            $f = $this->getState('filter.'.$filter);
//            var_dump($type['var_name'].'='.$db->quote($f));
            switch($type['type']){
                case 'string':
                    if($f != ''){
                        $query->where($type['var_name'].'='.$db->quote($f));
                    }
            }
        }

        // Add the list ordering clause.
        $orderCol = $this->state->get('list.ordering');
        $orderDirn = $this->state->get('list.direction');
        if ($orderCol && $orderDirn) {
            $query->order($db->escape($orderCol . ' ' . $orderDirn));
        }

//        echo '<pre>'. str_replace('#__', 'reff1_', $query->__toString()) .'</pre>';
        return $query;
    }

    public function getItems() {
        $items = parent::getItems();

        $dispatcher = JEventDispatcher::getInstance();
        JPluginHelper::importPlugin('system');
        foreach($items as &$item){

            $data = null;
            $dispatcher->trigger('onAfterOrderDataRequest', array($item->plugin, $item->purchase_id, &$data));

            $item->order = $data;

        }
        return $items;
    }

}
