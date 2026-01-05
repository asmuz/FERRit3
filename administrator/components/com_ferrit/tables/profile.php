<?php
defined('_JEXEC') or die;

class FerritTableProfile extends JTable {
    public function __construct(&$db) {
        parent::__construct('#__ferrit_profiles', 'id', $db);
    }
}