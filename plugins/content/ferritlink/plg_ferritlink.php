<?php
if (!class_exists("PlgcontentferritlinkInstallerScript")){
    class PlgcontentferritlinkInstallerScript
    {
        /**
         * Constructor
         *
         * @param   JAdapterInstance  $adapter  The object responsible for running this script
         */
        public function __construct(JAdapterInstance $adapter){

        }

        /**
         * Called before any type of action
         *
         * @param   string  $route  Which action is happening (install|uninstall|discover_install|update)
         * @param   JAdapterInstance  $adapter  The object responsible for running this script
         *
         * @return  boolean  True on success
         */
        public function preflight($route, JAdapterInstance $adapter){

        }

        /**
         * Called after any type of action
         *
         * @param   string  $route  Which action is happening (install|uninstall|discover_install|update)
         * @param   JAdapterInstance  $adapter  The object responsible for running this script
         *
         * @return  boolean  True on success
         */
        public function postflight($route, JAdapterInstance $adapter){
            $db = JFactory::getDbo();
            $sql = $db->getQuery();
            $sql->update('#__extensions')->set('enabled=1')->where('name='.$db->quote('plg_content_ferritlink'));
            $db->setQuery($sql);
            $db->execute();
            JFactory::getApplication()->enqueueMessage(JText::sprintf('PLUGIN_ENABLED', $plg_content_ferritlink));
        }

        /**
         * Called on installation
         *
         * @param   JAdapterInstance  $adapter  The object responsible for running this script
         *
         * @return  boolean  True on success
         */
        public function install(JAdapterInstance $adapter){

        }

        /**
         * Called on update
         *
         * @param   JAdapterInstance  $adapter  The object responsible for running this script
         *
         * @return  boolean  True on success
         */
        public function update(JAdapterInstance $adapter){

        }

        /**
         * Called on uninstallation
         *
         * @param   JAdapterInstance  $adapter  The object responsible for running this script
         */
        public function uninstall(JAdapterInstance $adapter){

        }
    }
}