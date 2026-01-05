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
class FerritModelMyGraphs extends JModelList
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
//                                'id', 'a.id',
//                'ordering', 'a.ordering',
//                'state', 'a.state',
//                'created_by', 'a.created_by',
//                'sum', 'a.sum',
//                'user_id', 'a.user_id',
//                'payed', 'a.payed',
            'graph_type'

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

        $graph_type = $app->getUserStateFromRequest('com_ferrit.graph_type', 'graph_type', 'ST');
        $this->setState('graph_type', $graph_type);


    }

    /**
     * Build an SQL query to load the list data.
     *
     * @return    JDatabaseQuery
     * @since    1.6
     */
    protected function getListQuery()
    {
        $db = $this->getDbo();
        $query = $db->getQuery(true);

        $user = JFactory::getUser();

        $query->select('*')->from('#__ferrit_users')->where('user_id='.$user->get('id'));
        $db->setQuery($query);

        $ref_user = $db->loadObject();
        if (!$ref_user){
            //do something
        }

        $reff_id = $ref_user->id;

        $query = $db->getQuery(true);
        $query->select('r.id, r.lft, r.rgt, r.parent_id, r.level, r.path, u.id as user_id, u.name, u.username')
            ->from('#__ferrit_users as r')
            ->leftJoin('#__users as u on r.user_id=u.id')
            ->where('r.lft>='.$ref_user->lft)
            ->where('rgt<='.$ref_user->rgt)
            ->order('r.lft, r.rgt');

        return $query;
    }

    public function getItems()
    {
        $items = parent::getItems();

        $tree = array();
        $c = 0;
        $reff_user_id = 0;
        $parent_user = null;
        foreach($items as $item){
            $item->data = (object)array('relation' => '<p>'. trim(JText::sprintf('COM_FERRIT_LEVEL', $item->level)) .'</p>');

            $item->tree_id = $item->id.'_'.$item->user_id;
            $item->children = array();
            $tree[$item->id] = $item;
            if ($c==0){
                $reff_user_id = $item->id;
                $parent_user = $item;
            }
            $c++;
        }

        $ret = $this->buildTree($tree, $reff_user_id);

        $parent_user->children = $ret;


        return $parent_user;
    }

    protected function buildTree(array $elements, $parentId = 0)
    {

        $branch = array();

        foreach ($elements as $element) {
            if ($element->parent_id == $parentId) {
                $children = $this->buildTree($elements, $element->id);
                if ($children) {
                    $element->children = $children;
                }
                $branch[] = $element;
            }
        }

        return $branch;
    }


}