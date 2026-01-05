<?php

/**
 * @version     1.0.0
 * @package     com_ferrit
 * @copyright   © 2014. Все права защищены.
 * @license     GNU General Public License версии 2 или более поздней; Смотрите LICENSE.txt
 * @author      Alexander <alx.polyakov@gmail.com> - http://alx-pc.no-ip.org/
 */
// No direct access
defined('_JEXEC') or die;

jimport('joomla.application.component.view');
require_once JPATH_COMPONENT_ADMINISTRATOR.'/models/fields/referrersitem.php';


/**
 * View class for a list of Referrers.
 */
class FerritViewCampaigns extends JViewLegacy {

    protected $items;
    protected $pagination;
    protected $state;
    protected $components = array();
    protected $recipients = array();
    protected $toolbar;

    /**
     * Display the view
     */
    public function display($tpl = null) {
        $model = JModelLegacy::getInstance('Campaigns', 'FerritModel');
        $this->setModel($model, true);



        $this->state = $this->get('State');
        $this->items = $this->get('Items');
        $this->pagination = $this->get('Pagination');

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            throw new Exception(implode("\n", $errors));
        }

        FerritHelper::addSubmenu('campaigns');

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);

        $app = JFactory::getApplication();
        $dispatcher = JEventDispatcher::getInstance();
        $dispatcher->trigger('onListAvailableComponents', array('com_ferrit.campaign', &$this->components, array()));


//        $sql->select("distinct component as value, replace(component, 'com_', '') as text ")
//            ->from('#__ferrit_campaigns');
//        $db->setQuery($sql);
//        $this->components = $db->loadObjectList();



        $sql = $db->getQuery(true);
        $sql->select("distinct a.recipient_user_id as value, concat(u.name,'(', u.username, ')') as text ")
            ->from('#__ferrit_campaigns as a ')
            ->leftJoin('#__users as u on a.recipient_user_id=u.id');
        $db->setQuery($sql);
        $this->recipients = $db->loadObjectList();




        $this->addToolbar();

        $this->sidebar = JHtmlSidebar::render();

        $this->menu = FerritHelper::loadLayout('menu', JPATH_SITE . '/components/com_ferrit/layouts');

        parent::display($tpl);


    }

    /**
     * Add the page title and toolbar.
     *
     * @since	1.6
     */
    protected function addToolbar() {
        require_once JPATH_COMPONENT . '/helpers/referrers.php';

        $state = $this->get('State');
        $canDo = FerritHelper::getActions($state->get('filter.category_id'));

        JToolBarHelper::title(JText::_('COM_FERRIT_TITLE_CAMPAINS'), 'campaigns.png');

        //Check if the form exists before showing the add/edit buttons
        $formPath = JPATH_COMPONENT_ADMINISTRATOR . '/views/campaign';
        if (file_exists($formPath)) {

            if ($canDo->get('core.create')) {
                JToolBarHelper::addNew('campaign.add', 'JTOOLBAR_NEW');
            }

            if ($canDo->get('core.edit') && isset($this->items[0])) {
                JToolBarHelper::editList('campaign.edit', 'JTOOLBAR_EDIT');
            }
        }

        if ($canDo->get('core.edit.state')) {

            if (isset($this->items[0]->state)) {
                JToolBarHelper::divider();
                JToolBarHelper::custom('campaigns.publish', 'publish.png', 'publish_f2.png', 'JTOOLBAR_PUBLISH', true);
                JToolBarHelper::custom('campaigns.unpublish', 'unpublish.png', 'unpublish_f2.png', 'JTOOLBAR_UNPUBLISH', true);
            } else if (isset($this->items[0])) {
                //If this component does not use state then show a direct delete button as we can not trash
                JToolBarHelper::deleteList('', 'campaigns.delete', 'JTOOLBAR_DELETE');
            }

            if (isset($this->items[0]->state)) {
                JToolBarHelper::divider();
                JToolBarHelper::archiveList('campaigns.archive', 'JTOOLBAR_ARCHIVE');
            }
            if (isset($this->items[0]->checked_out)) {
                JToolBarHelper::custom('campaigns.checkin', 'checkin.png', 'checkin_f2.png', 'JTOOLBAR_CHECKIN', true);
            }
            JToolbarHelper::custom('license', 'license.png', 'license_f2.png', 'COM_FERRIT_CHECK_LICENSE', false);

        }

        //Show trash and delete for components that uses the state field
        if (isset($this->items[0]->state)) {
            if ($state->get('filter.state') == -2 && $canDo->get('core.delete')) {
                JToolBarHelper::deleteList('', 'campaigns.delete', 'JTOOLBAR_EMPTY_TRASH');
                JToolBarHelper::divider();
            } else if ($canDo->get('core.edit.state')) {
                JToolBarHelper::trash('campaigns.trash', 'JTOOLBAR_TRASH');
                JToolBarHelper::divider();
            }
        }


        //Set sidebar action - New in 3.0
        JHtmlSidebar::setAction('index.php?option=com_ferrit&view=campaigns');

        $this->extra_sidebar = '';
        
		JHtmlSidebar::addFilter(

			JText::_('JOPTION_SELECT_PUBLISHED'),

			'filter_published',

			JHtml::_('select.options', JHtml::_('jgrid.publishedOptions'), "value", "text", $this->state->get('filter.state'), true)

		);
        JHtmlSidebar::addFilter(
            JText::_('REFERRERS_OPTION_SELECT_COMPONENT'),
            'filter_component',
            JHtml::_('select.options', $this->components, "value", "text", $this->state->get('filter.component'), true)
        );
        JHtmlSidebar::addFilter(
            JText::_('REFERRERS_OPTION_SELECT_RECIPIENT'),
            'filter_recipient',
            JHtml::_('select.options', $this->recipients, "value", "text", $this->state->get('filter.recipient'), true)
        );

        $options = array(); $prices =array();
        $dispatcher = JEventDispatcher::getInstance();
        JPluginHelper::importPlugin('system');
        $dispatcher->trigger('onListAvailableItems', array('com_ferrit.campaign', &$options, &$prices, array()));
        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('distinct plugin as component, item_id')->from('#__ferrit_campaigns_to_items');
        $db->setQuery($sql);
        $existing_campaigns = array();
        foreach((array)$db->loadObjectList() as $v){
            if (!isset($existing_campaigns[$v->component])){
                $existing_campaigns[$v->component] = array();
            }
            $existing_campaigns[$v->component][] = $v->item_id;
        }

        $ret_options  = array();


        foreach($options as $com=>$item){
            if (is_object($item)){
                $ret_options[] = $item;
                continue;
            }
            if (isset($existing_campaigns[$com])){
                $disabled_options = $existing_campaigns[$com];
            } else {
                $disabled_options  = array();
            }
            foreach($item as &$option){
                if(in_array($option->value, $disabled_options)){
                    $option->disable = true;
                }
            }

            $ret_options[JText::_(strtoupper($com.'_lbl'))] = $item;
        }



        $this->filter_items = (JHtml::_('select.groupedlist', $options, 'filter_items[]', array(
            'list.attr' => ' multiple="multiple" size="10" id="filter_items"',
            'id' => $this->id,
            'list.select' => $this->state->get('filter.items'),
            'group.items' => null,
            'option.key.toHtml' => false,
            'option.text.toHtml' => false
        )));

        $this->toolbar = JToolbar::getInstance();

    }

	protected function getSortFields()
	{
		return array(
		'a.id' => JText::_('JGRID_HEADING_ID'),
		'a.ordering' => JText::_('JGRID_HEADING_ORDERING'),
		'a.state' => JText::_('JSTATUS'),
		);
	}

}
