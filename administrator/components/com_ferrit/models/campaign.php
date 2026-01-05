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
class FerritModelCampaign extends JModelAdmin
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
	public function getTable($type = 'Campaign', $prefix = 'FerritTable', $config = array())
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

        //JForm::addFieldPath('')

		// Get the form.
		$form = $this->loadForm('com_ferrit.campaign', 'campaign', array('control' => 'jform', 'load_data' => $loadData));
        
        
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
		$data = JFactory::getApplication()->getUserState('com_ferrit.edit.campaign.data', array());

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
            $db = JFactory::getDbo();
            $sql = $db->getQuery(true);
            if ($item->id){
                $sql->select('item_id, plugin')->from('#__ferrit_campaigns_to_items')->where('campaign_id='.$item->id);
                $db->setQuery($sql);
                $item->item_id = array();
                $rows = $db->loadObjectList();

                foreach ($rows as $v){
                    $item->item_id[] = $v->plugin.'_'.$v->item_id;
                }
            }

		}
		return $item;
	}

    public function save($data){
        if (!isset($data['levels'])|| empty($data['levels'])){
            $data['levels'] = array(1=>0);
        }
        $levels = $data['levels'];
        $data['levels'] = json_encode($data['levels']);
        if (!$data['publish_up']){
            $data['publish_up'] = JFactory::getDate()->toSql();
        }
        $result = parent::save($data);
        /*if ($result){

        }
        if (isset($data['id'])) {
            $id = (int)$data['id'];
        }*/


        $id = $this->getState($this->getName() . '.id');


        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->delete('#__ferrit_campaign_levels')->where('campaign_id='.$id);
        $db->setQuery($sql);
        $db->execute();
        if ($result === false){
            return false;
        }
        $result = true;
        foreach ($levels as $level=>$level_data){
            foreach($level_data as $group=>$value){
                $table = JTable::getInstance('CampaignLevel', 'FerritTable');
                $d = array('campaign_id'=>$id, 'level'=>(int)$level, 'premium'=>(float)$value,
                    'usergroup_id'=>(int)$group);
                if(!$table->save($d)){
                    $result = false;
                }
            }
        }
        $sql = $db->getQuery(true);
        $sql->delete('#__ferrit_campaigns_to_items')->where('campaign_id='.$id);
        $db->setQuery($sql);
        $db->execute();
        foreach($data['item_id'] as $item){
            $parts = explode('_', $item);
            $item_id = $parts[count($parts)-1];
            unset($parts[count($parts)-1]);
            $component = implode('_', $parts);
            $table = JTable::getInstance('CampaignItem', 'FerritTable');
            $d = array('campaign_id'=>$id, 'item_id'=>$item_id, 'plugin'=>$component);
            if(!$table->save($d)){
                $result = false;
            }
        }
        return $result;
    }

    public function checkItems($req){
        $items = (array)$req['items'];
        $db = JFactory::getDbo();
        $nullDate = $db->quote($db->getNullDate());
//        $nowDate  = $db->quote(JFactory::getDate()->toSql());
        if ($req['date_from'] == ''){
          $req['date_from'] = JFactory::getDate();
        }
        $ret = array();
        foreach($items as $v){
            $parts = explode('_', $v);
            $itemid = (int)$parts[count($parts)-1];
            unset($parts[count($parts)-1]);
            $plg = implode('_', $parts);
            $query = $db->getQuery(true);
            $query->select('c.id')
                ->from('#__ferrit_campaigns as c')
                ->leftJoin('#__ferrit_campaigns_to_items as ci on ci.campaign_id=c.id')
                ->where('ci.item_id='.($itemid))
                ->where('plugin='.$db->quote($plg));
            $query->where('(c.publish_up = ' . $nullDate . ' OR c.publish_up >= ' . $db->quote($req['date_from']) . ')');
            if ($req['date_to'] != ''){
                $query->where('(c.publish_down = ' . $nullDate . ' OR c.publish_down <= ' . $db->quote($req['date_to']) . ')');
            }

            $db->setQuery($query);
            if (count($db->loadObjectList())>0){
                $ret[$v] = 0;
            } else {
                $ret[$v] = 1;
            }
        }
        return $ret;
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
				$db->setQuery('SELECT MAX(ordering) FROM #__ferrit_campaigns');
				$max = $db->loadResult();
				$table->ordering = $max+1;
			}

		}
	}

}