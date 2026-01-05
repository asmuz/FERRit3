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
class FerritViewTree extends JViewLegacy {

    protected $items;
    protected $pagination;
    protected $state;

    /**
     * Display the view
     */
    public function display($tpl = null) {
        $this->state = $this->get('State');
        $this->items = $this->get('Items');


        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            throw new Exception(implode("\n", $errors));
        }

        $this->prepareDocument();


        $this->menu = FerritHelper::loadLayout('menu', JPATH_SITE . '/components/com_ferrit/layouts');
        parent::display($tpl);
    }

    /**
     * Add the page title and toolbar.
     *
     * @since	1.6
     */
    protected  function prepareDocument(){

        $doc = JFactory::getDocument();
        $doc->addScript('components/com_ferrit/assets/js/jquery.treegrid.js');
        $doc->addStyleSheet('components/com_ferrit/assets/css/jquery.treegrid.css');



    }

}
