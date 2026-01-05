<?php

defined('_JEXEC') or die;

/**
 * @package     Joomla.Site
 * @subpackage  com_content
 */
class FerritControllerProfile extends JControllerLegacy
{
    public function __construct($config = array()){
        JRequest::setVar('layout', 'edit');
        parent::__construct();
    }


    public function save()
    {
        // Check for request forgeries.
        JSession::checkToken() or jexit(JText::_('JINVALID_TOKEN'));

        $app	= JFactory::getApplication();
        $model	= $this->getModel('Profile', 'FerritModel');
        $user	= JFactory::getUser();
        $userId	= (int) $user->get('id');

        // Get the user data.
        $data = $app->input->post->get('jform', array(), 'array');

        // Force the ID to this user.
        $data['user_id'] = $userId;

        // Validate the posted data.
        $form = $model->getForm();
        if (!$form)
        {
            JError::raiseError(500, $model->getError());
            return false;
        }

        // Validate the posted data.
        $data = $model->validate($form, $data);

        // Check for errors.
        if ($data === false)
        {
            // Get the validation messages.
            $errors	= $model->getErrors();

            // Push up to three validation messages out to the user.
            for ($i = 0, $n = count($errors); $i < $n && $i < 3; $i++)
            {
                if ($errors[$i] instanceof Exception)
                {
                    $app->enqueueMessage($errors[$i]->getMessage(), 'warning');
                }
                else
                {
                    $app->enqueueMessage($errors[$i], 'warning');
                }
            }

            // Save the data in the session.
            $app->setUserState('com_ferrit.edit.profile.data', $data);

            // Redirect back to the edit screen.
            $userId = (int) $app->getUserState('com_ferrit.edit.profile.id');
            $this->setRedirect(JRoute::_('index.php?option=com_ferrit' , false));
            return false;
        }

        // Attempt to save the data.
        $data['user_id'] = $userId;
        $return	= $model->save($data);

        // Check for errors.
        if ($return === false)
        {
            // Save the data in the session.
            $app->setUserState('com_ferrit.edit.profile.data', $data);

            // Redirect back to the edit screen.
            $userId = (int) $app->getUserState('com_ferrit.edit.profile.id');
            $this->setMessage(JText::sprintf('COM_USERS_PROFILE_SAVE_FAILED', $model->getError()), 'warning');
            $this->setRedirect(JRoute::_('index.php?option=com_ferrit'));
            return false;
        }


        $this->setRedirect(JRoute::_('index.php?option=com_ferrit'));

        // Flush the data from the session.
        $app->setUserState('com_ferrit.edit.profile.data', null);
    }


}