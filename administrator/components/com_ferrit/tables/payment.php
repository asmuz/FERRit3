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

/**
 * Campaign Table class
 */
class FerritTablePayment extends JTable {
    public function __construct(&$db) {
        parent::__construct('#__ferrit_payments', 'id', $db);
    }

}