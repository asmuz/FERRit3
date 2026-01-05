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
class FerritViewProfile extends JViewLegacy {

    protected $state;
    protected $item;
    protected $form;

    /**
    * Display the view
    */
    public function display($tpl = null) {
        $this->state = $this->get('State');
        $this->item = $this->get('Item');
        $this->form = $this->get('Form');

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
        throw new Exception(implode("\n", $errors));
        }
        $this->toolbar = $this->addToolbar();

        $this->menu = FerritHelper::loadLayout('menu', JPATH_SITE . '/components/com_ferrit/layouts');

        parent::display($tpl);
    }

    protected  function addToolbar(){

       /* JToolBarHelper::apply('profile.apply', 'JTOOLBAR_APPLY');
        JToolBarHelper::save('profile.save', 'JTOOLBAR_SAVE');
        JToolBarHelper::cancel('profile.cancel', 'JTOOLBAR_CANCEL'); */

        $document = JFactory::getDocument();
        //$document->addStyleSheet('administrator/templates/isis/css/template.css');
        //now we add the necessary stylesheets from the administrator template
        //in this case i make reference to the isis default administrator template in joomla 3.2
        //$document->addCustomTag( '<link href="administrator/templates/isis/css/template.css" rel="stylesheet" type="text/css" />'."\n\n" );
        //load the JToolBar library and create a toolbar
        jimport('cms.html.toolbar');
        $bar =  new JToolBar( 'toolbar' );
        //and make whatever calls you require
        $bar->appendButton( 'Standard', 'save', 'Save', 'profile.save', false );
        $bar->appendButton( 'Separator' );
        $bar->appendButton( 'Standard', 'cancel', 'Cancel', 'profile.cancel', false );
        //generate the html and return
        return $bar->render();


    }
}