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

/**
 * View class for a list of Referrers.
 */
class FerritViewTransactions extends JViewLegacy {

    protected $items;
    protected $pagination;
    protected $state;
    protected $components = array();
    protected $params = null;
    /**
     * Display the view
     */
    public function display($tpl = null) {
        $this->state = $this->get('State');
        $this->items = $this->get('Items');
        $this->pagination = $this->get('Pagination');

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            throw new Exception(implode("\n", $errors));
        }

        $app = JFactory::getApplication();
        $dispatcher = JEventDispatcher::getInstance();
        $dispatcher->trigger('onListAvailableComponents', array('com_ferrit.campaign', &$this->components, array()));

        FerritHelper::addSubmenu('transactions');
        $this->params = JComponentHelper::getParams('com_ferrit');


        $this->addToolbar();


        $this->sidebar = JHtmlSidebar::render();
        parent::display($tpl);
    }

    /**
     * Add the page title and toolbar.
     *
     * @since	1.6
     */
    protected function addToolbar() {

        $state = $this->get('State');
        $canDo = FerritHelper::getActions($state->get('filter.category_id'));

        JToolBarHelper::title(JText::_('COM_FERRIT_TITLE_TRANSACTIONS'), 'transactions.png');

        //Check if the form exists before showing the add/edit buttons
        $formPath = JPATH_COMPONENT_ADMINISTRATOR . '/views/transaction';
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
            } else if (isset($this->items[0])) {
                JToolBarHelper::deleteList('', 'campaigns.delete', 'JTOOLBAR_DELETE');
            }
        }

        //Show trash and delete for components that uses the state field

        if ($canDo->get('core.admin')) {
            JToolBarHelper::preferences('com_ferrit');
        }
        JToolbarHelper::custom('license', 'license.png', 'license_f2.png', 'COM_FERRIT_CHECK_LICENSE', false);


        //Set sidebar action - New in 3.0
        JHtmlSidebar::setAction('index.php?option=com_ferrit&view=campaigns');
        $this->extra_sidebar = '';

		JHtmlSidebar::addFilter(
			JText::_('COM_FERRIT_SELECT_COMPONENT'),
			'filter_component',
			JHtml::_('select.options', $this->components, "value", "text", $this->state->get('filter.component'), true)
		);

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('id as value, title as text from #__ferrit_usergroups');
        $db->setQuery($sql);
        JHtmlSidebar::addFilter(
            JText::_('COM_FERRIT_OPTION_SELECT_USERGROUP'),
            'filter_usergroup',
            JHtml::_('select.options', $db->loadObjectList(), "value", "text", $this->state->get('filter.usergroup'), true)
        );

        $options = array(
            JHtml::_('select.option', -2, JText::_('SYSTEM_COMISSION')),
            JHtml::_('select.option', -1, JText::_('AUTHORS_WAGE')),
        );
        for($c=1; $c<=$this->params->get('max_levels'); $c++){
            $options[] = JHtml::_('select.option', $c, $c);
        }
        JHtmlSidebar::addFilter(
            JText::_('COM_FERRIT_OPTION_SELECT_LEVEL'),
            'filter_level',
            JHtml::_('select.options', $options, "value", "text", $this->state->get('filter.level'), true)
        );


    }

	protected function getSortFields()
	{
		return array('a.id' => JText::_('JGRID_HEADING_ID'),
            'u.name' => JText::_('COM_FERRIT_USERNAME'),
            'ug.title' => JText::_('COM_FERRIT_USERGROUP_NAME'),
            'pu.name'=> JText::_('COM_FERRIT_PARENT_USERNAME')

		);
	}

}
