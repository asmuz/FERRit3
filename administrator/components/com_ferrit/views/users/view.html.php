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
class FerritViewUsers extends JViewLegacy {

    protected $items;
    protected $pagination;
    protected $state;
    protected $extra_sidebar;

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

        FerritHelper::addSubmenu('users');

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
        require_once JPATH_COMPONENT . '/helpers/ferrit.php';

        $state = $this->get('State');
        $canDo = FerritHelper::getActions($state->get('filter.category_id'));

        JToolBarHelper::title(JText::_('COM_FERRIT_TITLE_USERS'), 'users.png');

        //Check if the form exists before showing the add/edit buttons
        $formPath = JPATH_COMPONENT_ADMINISTRATOR . '/views/user';
        if (file_exists($formPath)) {

            if ($canDo->get('core.create')) {
                JToolBarHelper::addNew('user.add', 'JTOOLBAR_NEW');
            }

            if ($canDo->get('core.edit') && isset($this->items[0])) {
                JToolBarHelper::editList('user.edit', 'JTOOLBAR_EDIT');
            }
        }

        if ($canDo->get('core.edit.state')) {

            if (isset($this->items[0]->state)) {
                JToolBarHelper::divider();
                JToolBarHelper::custom('users.publish', 'publish.png', 'publish_f2.png', 'JTOOLBAR_PUBLISH', true);
                JToolBarHelper::custom('users.unpublish', 'unpublish.png', 'unpublish_f2.png', 'JTOOLBAR_UNPUBLISH', true);
            } else if (isset($this->items[0])) {
                //If this component does not use state then show a direct delete button as we can not trash
                JToolBarHelper::deleteList('', 'users.delete', 'JTOOLBAR_DELETE');
            }

            if (isset($this->items[0]->state)) {
                JToolBarHelper::divider();
                JToolBarHelper::archiveList('users.archive', 'JTOOLBAR_ARCHIVE');
            }
            if (isset($this->items[0]->checked_out)) {
                JToolBarHelper::custom('users.checkin', 'checkin.png', 'checkin_f2.png', 'JTOOLBAR_CHECKIN', true);
            }
        }

        //Show trash and delete for components that uses the state field
        if (isset($this->items[0]->state)) {
            if ($state->get('filter.state') == -2 && $canDo->get('core.delete')) {
                JToolBarHelper::deleteList('', 'users.delete', 'JTOOLBAR_EMPTY_TRASH');
                JToolBarHelper::divider();
            } else if ($canDo->get('core.edit.state')) {
                JToolBarHelper::trash('users.trash', 'JTOOLBAR_TRASH');
                JToolBarHelper::divider();
            }
        }

        if ($canDo->get('core.admin')) {
            JToolBarHelper::preferences('com_ferrit');
        }
        JToolbarHelper::custom('license', 'license.png', 'license_f2.png', 'COM_FERRIT_CHECK_LICENSE', false);


        //Set sidebar action - New in 3.0
        JHtmlSidebar::setAction('index.php?option=com_ferrit&view=users');

        $this->extra_sidebar = '';
        
//		JHtmlSidebar::addFilter(
//			JText::_('JOPTION_SELECT_PUBLISHED'),
//			'filter_published',
//			JHtml::_('select.options', JHtml::_('jgrid.publishedOptions'), "value", "text", $this->state->get('filter.state'), true)
//		);

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('id as value, title as text from #__ferrit_usergroups order by min_sum');
        $db->setQuery($sql);

        JHtmlSidebar::addFilter(JText::_('COM_FERRIT_OPTION_SELECT_USERGROUP'),
            'filter_usergroup_id',
            JHtml::_('select.options', $db->loadObjectList(), 'value', 'text', $this->state->get('filter.usergroup_id'), true)
            );

        $sql = $db->getQuery(true);
        $sql->select("distinct ru.parent_id as value, CONCAT(u.name, '(', u.username, ')') as text")
            ->from('#__ferrit_users as ru')
            ->innerJoin('#__users as u on ru.user_id=u.id')
            ->where('ru.parent_id>0')
            ->where('(ru.rgt-ru.lft)>1');
        $db->setQuery($sql);
        JHtmlSidebar::addFilter(JText::_('COM_FERRIT_OPTION_SELECT_PARENT'),
            'filter_parent_id',
            JHtml::_('select.options', $db->loadObjectList(), 'value', 'text', $this->state->get('filter.parent_id'), true)
        );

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
