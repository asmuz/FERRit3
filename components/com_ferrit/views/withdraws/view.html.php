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
JHtml::_('formbehavior.chosen', 'select');

jimport('joomla.application.component.view');

/**
 * View class for a list of Referrers.
 */
class FerritViewWithdraws extends JViewLegacy {

    protected $items;
    protected $pagination;
    protected $state;
    protected $toolbar;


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

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        $sql->select('id as value')
            ->select("concat(name, ' (', username, ')') as text")
            ->from('#__users');
        $db->setQuery($sql);
        $this->users = $db->loadObjectList();

        $sql = $db->getQuery(true);
        $sql->select('id as value')
            ->select('title as text')
            ->from('#__ferrit_paymentsystems');
        $db->setQuery($sql);
        $this->paymentsystems = $db->loadObjectList();

        FerritHelper::addSubmenu('withdraws');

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

        JToolBarHelper::title(JText::_('COM_FERRIT_TITLE_WITHDRAWS'), 'withdraws.png');

        //Check if the form exists before showing the add/edit buttons
        /*$formPath = JPATH_COMPONENT_ADMINISTRATOR . '/views/withdraw';
        if (file_exists($formPath)) {

            if ($canDo->get('core.create')) {
                JToolBarHelper::addNew('withdraw.add', 'JTOOLBAR_NEW');
            }

            if ($canDo->get('core.edit') && isset($this->items[0])) {
                JToolBarHelper::editList('withdraw.edit', 'JTOOLBAR_EDIT');
            }
        }*/

        if ($canDo->get('core.edit.state')) {

            if (isset($this->items[0]->state)) {
                //JToolBarHelper::divider();
                JToolBarHelper::custom('withdraws.makePayed', 'publish.png', 'publish_f2.png', 'PYAYED', true);
                JToolBarHelper::custom('withdraws.makeUnPayed', 'unpublish.png', 'unpublish_f2.png', 'NOT_PAYED', true);
            } else if (isset($this->items[0])) {
                //If this component does not use state then show a direct delete button as we can not trash
                JToolBarHelper::deleteList('', 'withdraws.delete', 'JTOOLBAR_DELETE');
            }

            if (isset($this->items[0]->state)) {
                JToolBarHelper::divider();
                //JToolBarHelper::archiveList('withdraws.archive', 'JTOOLBAR_ARCHIVE');
            }
            if (isset($this->items[0]->checked_out)) {
                //JToolBarHelper::custom('withdraws.checkin', 'checkin.png', 'checkin_f2.png', 'JTOOLBAR_CHECKIN', true);
            }
            JToolbarHelper::custom('license', 'license.png', 'license_f2.png', 'COM_FERRIT_CHECK_LICENSE', false);

        }

        //Show trash and delete for components that uses the state field
        if (isset($this->items[0]->state)) {
            if ($state->get('filter.state') == -2 && $canDo->get('core.delete')) {
                JToolBarHelper::deleteList('', 'withdraws.delete', 'JTOOLBAR_EMPTY_TRASH');
                JToolBarHelper::divider();
            } else if ($canDo->get('core.edit.state')) {
                JToolBarHelper::trash('withdraws.trash', 'JTOOLBAR_TRASH');
                JToolBarHelper::divider();
            }
        }


        //Set sidebar action - New in 3.0
        JHtmlSidebar::setAction('index.php?option=com_ferrit&view=withdraws');

        $this->extra_sidebar = '';

        $options = array(
            JHtml::_('select.option', 0, JText::_('UNPAYED')),
            JHtml::_('select.option', 1, JText::_('PAYED')),
        );
		JHtmlSidebar::addFilter(
			JText::_('JOPTION_SELECT_PUBLISHED'),
			'filter_payed',
			JHtml::_('select.options', $options, "value", "text", $this->state->get('filter.payed'), true)
		);

        $options = $this->users;
        //array_unshift($options, JHtml::_('select.option', 0, JText::_('SELECT_USER')));
        JHtmlSidebar::addFilter(
            JText::_('REFERRERS_OPTION_SELECT_USER'),
            'filter_user_id',
            JHtml::_('select.options', $options, "value", "text", $this->state->get('filter.user_id'), true)
        );

        JHtmlSidebar::addFilter(
            JText::_('JOPTION_SELECT_PAYMENT_SYSTEM'),
            'filter_paymentsystem',
            JHtml::_('select.options', $this->paymentsystems, "value", "text", $this->state->get('filter.paymentsystem'), true)
        );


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
