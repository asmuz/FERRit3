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
 * View to edit
 */
class FerritViewUserGroup extends JViewLegacy {

    protected $state;
    protected $item;
    protected $form;
    protected $toolbar;

    /**
     * Display the view
     */
    public function display($tpl = null) {

        JModelLegacy::addIncludePath(JPATH_COMPONENT_ADMINISTRATOR.'/models');
        JForm::addFormPath(JPATH_COMPONENT_ADMINISTRATOR.'/models/forms');
        JForm::addFieldPath(JPATH_COMPONENT_ADMINISTRATOR.'/models/fields');
        $model = JModelLegacy::getInstance('Usergroup', 'FerritModel');
        $this->setModel($model, true);

        $this->state = $this->get('State');
        $this->item = $this->get('Item');
        $this->form = $this->get('Form');

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            throw new Exception(implode("\n", $errors));
        }

        $this->addToolbar();
        parent::display($tpl);
    }

    /**
     * Add the page title and toolbar.
     */
    protected function addToolbar() {
        JFactory::getApplication()->input->set('hidemainmenu', true);

        $user = JFactory::getUser();
        $isNew = ($this->item->id == 0);
        if (isset($this->item->checked_out)) {
            $checkedOut = !($this->item->checked_out == 0 || $this->item->checked_out == $user->get('id'));
        } else {
            $checkedOut = false;
        }
        $canDo = FerritHelper::getActions();

        JToolBarHelper::title(JText::_('COM_FERRIT_TITLE_PAYMENTSYSTEM'), 'paymentsystem.png');

        // If not checked out, can save the item.
        if (!$checkedOut && ($canDo->get('core.edit') || ($canDo->get('core.create')))) {

            JToolBarHelper::apply('usergroup.apply', 'JTOOLBAR_APPLY');
            JToolBarHelper::save('usergroup.save', 'JTOOLBAR_SAVE');
        }
        if (!$checkedOut && ($canDo->get('core.create'))) {
            JToolBarHelper::custom('usergroup.save2new', 'save-new.png', 'save-new_f2.png', 'JTOOLBAR_SAVE_AND_NEW', false);
        }
        // If an existing item, can save to a copy.
        if (!$isNew && $canDo->get('core.create')) {
            JToolBarHelper::custom('usergroup.save2copy', 'save-copy.png', 'save-copy_f2.png', 'JTOOLBAR_SAVE_AS_COPY', false);
        }
        if (empty($this->item->id)) {
            JToolBarHelper::cancel('usergroup.cancel', 'JTOOLBAR_CANCEL');
        } else {
            JToolBarHelper::cancel('usergroup.cancel', 'JTOOLBAR_CLOSE');
        }

        $this->toolbar = JToolbar::getInstance();
    }

}
