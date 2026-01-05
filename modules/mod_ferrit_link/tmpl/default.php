<?php
/**
 * @copyright	Copyright (c) 2016 Alexander S. Polyakov. All rights reserved.
 * @license		http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 */

// no direct access
defined('_JEXEC') or die;

$doc = JFactory::getDocument();
$doc->addScript('modules/mod_ferrit_link/js/clipboard.min.js');
$js = <<<EOT
(function($){
    $(document).ready(function(){
        var clipboard = new Clipboard('.icon-copy.clipboard');
        clipboard.on('success', function(e) {
        var elt = $(e.trigger).parent().find('.message');
        elt.show();
        setTimeout(function(){
            elt.fadeOut();
        }, 2000);

    e.clearSelection();
});

    })
})(jQuery);
EOT;
$doc->addScriptDeclaration($js);
?>
<div>
    <div class="message message-<?php echo $module->id ?>" style="display: none"><?php echo JText::_('MOD_FERRIT_LINK_LINK_COPIED'); ?></div>
    <input type="text" class="inputbox narrow" value="<?php echo $link; ?>" id="ref-link-<?php echo $module->id ?>"/>
    <span class="btn-small icon-copy clipboard" role="button" style="cursor: pointer" data-clipboard-target="#ref-link-<?php echo $module->id ?>"></span>
</div>

