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
class FerritViewStats extends JViewLegacy {

    protected $items;
    protected $state;
    protected $filters_empty;

    protected $_hide_empty = array();

    /**
     * Display the view
     */
    public function display($tpl = null) {
        $this->state = $this->get('State');

        $this->by_capmaign =  $this->get('Campaigns');
        $this->by_users=  $this->get('Users');
        $this->by_levels=  $this->get('Levels');

        FerritHelper::addSubmenu('stats');

        $this->filters_empty = JFactory::getApplication()->input->getArray(array());
        $r = JRequest::getVar('hide_empty', array());

        $this->_hide_empty = array(
            'campaigns' => JText::_('HIDE_CAMPAIGNS'),
           // 'users' => JText::_('HIDE_USERS'),
                );

        $this->addToolbar();
        $this->sidebar = JHtmlSidebar::render();

        parent::display($tpl);
    }

    protected function getSortFields()
    {
        return array(
            'a.id' => JText::_('JGRID_HEADING_ID'),
            'a.ordering' => JText::_('JGRID_HEADING_ORDERING'),
            'a.state' => JText::_('JSTATUS'),
        );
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

        JToolBarHelper::title(JText::_('COM_FERRIT_TITLE_STATS'), 'stats.png');

        if ($canDo->get('core.admin')) {
            JToolBarHelper::preferences('com_ferrit');
            JToolbarHelper::custom('license', 'lecense.png', 'license_h.png', 'License', false);
        }

        //Set sidebar action - New in 3.0
        JHtmlSidebar::setAction('index.php?option=com_ferrit&view=stats');

        $this->extra_sidebar = '';

        foreach ($this->_hide_empty as $k=>$v) {
            $options = array(
                JHtml::_('select.option', $value=0, $text=JText::_('JNO')),
                JHtml::_('select.option', $value=1, $text=JText::_('JYES')),
            );
            JHtmlSidebar::addFilter($v, 'hide_empty_'.$k,
                JHtml::_('select.options', $options, "value", "text", $this->state->get('hide_empty.'.$k), true)
                 );
        }

        JToolbarHelper::custom('license', 'license.png', 'license_f2.png', 'COM_FERRIT_CHECK_LICENSE', false);


    }

}
