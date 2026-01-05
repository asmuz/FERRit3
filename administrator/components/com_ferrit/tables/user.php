<?php
/**
 * @version     1.0.0
 * @package     com_ferrit
 * @copyright   © 2014
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 * @author      Alexander <alx.polyakov@gmail.com>
 */

// No direct access
defined('_JEXEC') or die;

use Joomla\CMS\Table\Table;
use Joomla\CMS\Language\Text;
use Joomla\Utilities\ArrayHelper;

/**
 * User Table class
 */
class FerritTableUser extends JTableNested
{
    /**
     * Constructor
     *
     * @param JDatabaseDriver $db A database connector object
     */
    public function __construct(&$db)
    {
        parent::__construct('#__ferrit_users', 'id', $db);
    }

    /**
     * Convert JAccess rules to array
     */
    private function JAccessRulestoArray($jaccessrules)
    {
        $rules = array();

        foreach ($jaccessrules as $action => $jaccess)
        {
            $actions = array();

            foreach ($jaccess->getData() as $group => $allow)
            {
                $actions[$group] = (bool) $allow;
            }

            $rules[$action] = $actions;
        }

        return $rules;
    }

    /**
     * Table check
     */
    public function check()
    {
        // If there is an ordering column and this is a new row
        if (property_exists($this, 'ordering') && (int) $this->id === 0)
        {
            $this->ordering = self::getNextOrder();
        }

        return parent::check();
    }

    /**
     * Publish / unpublish
     */
    public function publish($pks = null, $state = 1, $userId = 0)
    {
        $k = $this->_tbl_key;

        ArrayHelper::toInteger($pks);
        $userId = (int) $userId;
        $state  = (int) $state;

        if (empty($pks))
        {
            if ($this->$k)
            {
                $pks = array($this->$k);
            }
            else
            {
                $this->setError(Text::_('JLIB_DATABASE_ERROR_NO_ROWS_SELECTED'));
                return false;
            }
        }

        $where = $k . '=' . implode(' OR ' . $k . '=', $pks);

        if (!property_exists($this, 'checked_out') || !property_exists($this, 'checked_out_time'))
        {
            $checkin = '';
        }
        else
        {
            $checkin = ' AND (checked_out = 0 OR checked_out = ' . (int) $userId . ')';
        }

        $this->_db->setQuery(
            'UPDATE `' . $this->_tbl . '`' .
            ' SET `state` = ' . (int) $state .
            ' WHERE (' . $where . ')' .
            $checkin
        );

        $this->_db->execute();

        if ($this->_db->getErrorNum())
        {
            $this->setError($this->_db->getErrorMsg());
            return false;
        }

        if ($checkin && count($pks) === $this->_db->getAffectedRows())
        {
            foreach ($pks as $pk)
            {
                $this->checkin($pk);
            }
        }

        if (in_array($this->$k, $pks))
        {
            $this->state = $state;
        }

        $this->setError('');
        return true;
    }

    /**
     * Asset name
     */
    protected function _getAssetName()
    {
        $k = $this->_tbl_key;
        return 'com_ferrit.user.' . (int) $this->$k;
    }

    /**
     * Asset parent
     */
    protected function _getAssetParentId(JTable $table = null, $id = null)
    {
        $assetParent = Table::getInstance('Asset');
        $assetParentId = $assetParent->getRootId();

        $assetParent->loadByName('com_ferrit');

        if ($assetParent->id)
        {
            $assetParentId = $assetParent->id;
        }

        return $assetParentId;
    }

    /**
     * Delete row
     *
     * IMPORTANT: signature must match JTableNested::delete()
     */
    public function delete($pk = null, $children = true)
    {
        if ($pk)
        {
            $this->load($pk);
        }

        return parent::delete($pk, $children);
    }
}
