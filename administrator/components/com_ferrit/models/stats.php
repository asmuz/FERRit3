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
class FerritModelStats extends JModelList {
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

        $graphs_filters = array('campaigns', 'users');

        // Load the filter state.
        foreach ($graphs_filters as $f){

            $var = $app->getUserStateFromRequest($this->context . '.hide_empty.'.$f, 'hide_empty_'.$f, 0 );

            $this->setState('hide_empty.'.$f, $var);
        }




        // Load the parameters.
        $params = JComponentHelper::getParams('com_ferrit');
        $this->setState('params', $params);

        // List state information.
        parent::populateState('a.id', 'asc');
    }



    public function dates_of_month(){
        $max_date = JFactory::getDate(JFactory::getDate()->format('Y-m-d 00:00:00'));
        $min_date = JFactory::getDate(JFactory::getDate()->format('Y-m-d 00:00:00'))->sub(new DateInterval('P1M'));
        $_one_day = new DateInterval('P1D');
        $date_arr = array();
        $curr_date = $min_date;

        while($curr_date->toUnix() < $max_date->toUnix()){
            $date_arr[] = clone $curr_date;
            $curr_date->add($_one_day);
        }
        return $date_arr;
    }

    public function getCampaigns(){

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('id, title')
            ->from('#__ferrit_campaigns');
        $db->setQuery($sql);

        $campaigns = $db->loadObjectList('id');
        $params = array();
        $dispatcher = JEventDispatcher::getInstance();
        JPluginHelper::importPlugin('system');


        $dates = $this->dates_of_month();
        $min_date = $dates[0];

        $sql = $db->getQuery(true);

        $sql->select("DATE(`created`) as stdate, SUM(`sum`) as csum, campaign_id")
            ->from('#__ferrit_payments')
            ->group('stdate, campaign_id')
            ->order('stdate, campaign_id')
            ->where('DATE(`created`)>'.$min_date->format('Y-m-d'));
        $db->setQuery($sql);
        $payments = $db->loadObjectList();

        foreach($dates as &$d){
            $d = array($d->format('Y-m-d'), $d->toUnix()*1000);
        }

        $ret = array();

        foreach($campaigns as $cmp){
            $ret[$cmp->id] = array('name'=>$cmp->title, 'data'=>array());
            foreach($dates as $d){
                $ret[$cmp->id]['data'][$d[1]] = array($d[1], 0);
            }
            foreach($payments as $k=>$pmn){
                if($cmp->id == $pmn->campaign_id){
                    $ts = JFactory::getDate($pmn->stdate.' 00:00:00')->toUnix()*1000;
                    $ret[$cmp->id]['data'][$ts] = array($ts, floatval($pmn->csum));
                    unset($payments[$k]);
                }
            }
            $ret[$cmp->id]['data'] = array_values($ret[$cmp->id]['data']);
        }

//        var_dump($ret);


        return $ret;

    }

    function getUsers(){

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $params = JComponentHelper::getParams('com_ferrit');
        $ret = new stdClass();

        $sql = $db->getQuery(true);
        $sql->select("SUM(p.`sum`) as csum, p.user_id,  u.name, u.username")
            ->from('#__ferrit_payments as p')
            ->leftJoin('#__users as u on p.user_id=u.id')
            ->where('p.level=-1')
            ->group('user_id')
            ->order('csum desc')
            ->limit($params->get('dashboard_authors_limit', 10));
        $db->setQuery($sql);
        $ret->by_authors = $db->loadObjectList();

        $sql = $db->getQuery(true);
        $sql->select("SUM(p.`sum`) as csum, p.user_id,  u.name, u.username")
            ->from('#__ferrit_payments as p')
            ->leftJoin('#__users as u on p.user_id=u.id')
            ->where('p.level>0')
            ->group('user_id')
            ->order('csum desc')
            ->limit($params->get('dashboard_user_limit1', 10));
        $db->setQuery($sql);
        $ret->by_partners = $db->loadObjectList();

        $sql = $db->getQuery(true);
        $sql->select("ru.user_id,  u.name, u.username")
            ->select('(select count(*) from #__ferrit_users as ru2 where ru2.lft>ru.lft and ru2.rgt<ru.rgt) as tree_size')
            ->from('#__ferrit_users as ru')
            ->leftJoin('#__users as u on ru.user_id=u.id')
            ->where('ru.user_id > 0')
            ->where('(select count(*) from #__ferrit_users as ru2 where ru2.lft>ru.lft and ru2.rgt<ru.rgt) >0')
            ->order('tree_size desc')

            ->limit($params->get('dashboard_user_limit2', 10));
        $db->setQuery($sql);
        $ret->by_tree = $db->loadObjectList();



        return $ret;
    }

    function getLevels()
    {
        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);

        $sql->select("UNIX_TIMESTAMP( DATE( p.`created` ) ) AS cdate, SUM( p.`sum` ) AS csum, p.level")
            ->from("#__ferrit_payments AS p")
            ->group("cdate, p.level")
            ->order('cdate');
        $db->setQuery($sql);
        $rows = $db->loadObjectList();

        $sql = $db->getQuery(true);
        $sql->select('SUM( p.`sum` ) AS csum, p.level')
            ->from("#__ferrit_payments AS p")
            ->group('p.level');

        $levels = $db->loadObjectList();

        $min_date = (int)JFactory::getDate()->toUnix();
        $max_date = strtotime('2000-01-01 00:00:00');

        foreach ($rows as $row){
            $row_date = $row->cdate;
            if ($min_date > $row_date) {
                $min_date = $row_date;
            }
            if ($max_date < $row_date) {
                $max_date = $row_date;
            }

        }

        if ($max_date == strtotime('2000-01-01 00:00:00')) {
            $max_date = strtotime(JFactory::getDate()->format('Y-m-d 00:00:00'));
        }
        if ($max_date - $min_date < 30*24*3600){
            $min_date = $max_date - 31*24*3600;
        }

        $ret = array();

        foreach ($levels as $c) {
            if ($c->level == -2){
                $ret[$c->level]['name'] = JText::_('SYSTEM_WAGE');
            } elseif ($c->level == -1) {
                $ret[$c->level]['name'] = JText::_('RECIPIENT_WAGE');
            } else {
                $ret[$c->level]['name'] = JText::sprintf('PREMIUM_FOR_LEVEL', $c->level);
            }

            $ts = $min_date;
            $ret[$c->level]['values'] = array();
            while ($ts <= $max_date) {
                $val = 0;
                foreach ($rows as $row){
                    if ($row->level == $c->level && $row->cdate == $ts ){
                        $val += $row->csum;
                        break;
                    }
                }
                $ret[$c->level]['values'][] = array(($ts+24*3600) *1000, (float)$val);
                $ts += 24*3600;
            }

        }

        return $ret;
    }

    public function getGraphData(){

    }
}