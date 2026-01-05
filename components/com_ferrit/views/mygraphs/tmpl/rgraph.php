<?php
/**
 * @version     1.0.0
 * @package     com_ferrit
 * @copyright   © 2014. Все права защищены.
 * @license     GNU General Public License версии 2 или более поздней; Смотрите LICENSE.txt
 * @author      Alexander <alx.polyakov@gmail.com> - http://alx-pc.no-ip.org/
 */
// no direct access
defined('_JEXEC') or die;

JHtml::addIncludePath(JPATH_COMPONENT . '/helpers/html');
JHtml::_('bootstrap.tooltip');
JHtml::_('behavior.multiselect');
JHtml::_('formbehavior.chosen', 'select');

$user = JFactory::getUser();
$userId = $user->get('id');
?>

<div id="id-list"></div>


<div id="center-container">
    <div id="infovis"></div>
</div>

<div id="right-container">
    <div id="inner-details"></div>
</div>

<div id="log"></div>

<script type="text/javascript">
    (function($){
        $(document).ready(function(){

            var Log = {
                elem: false,
                write: function(text){
                    if (!this.elem)
                        this.elem = document.getElementById('log');
                    this.elem.innerHTML = text;
                    this.elem.style.left = (500 - this.elem.offsetWidth / 2) + 'px';
                }
            };
            var json = <?php echo json_encode($this->items); ?>;
            var rgraph = new $jit.RGraph({
                injectInto: 'infovis',
                background: {
                    CanvasStyles: {
                        strokeStyle: '#eee'
                    }
                },
                Navigation: {
                    enable: true,
                    panning: true,
                    zooming: 10
                },
                Node: {
                    color: '#000'
                },

                Edge: {
                    color: '#C17878',
                    lineWidth:2.5
                },

                onBeforeCompute: function(node){
                    Log.write("centering " + node.name + "...");
                    //Add the relation list in the right column.
                    //This list is taken from the data property of each JSON node.
                    $jit.id('inner-details').innerHTML = node.data.relation;
                },

                onCreateLabel: function(domElement, node){
                    domElement.innerHTML = node.name;
                    domElement.onclick = function(){
                        rgraph.onClick(node.id, {
                            onComplete: function() {
                                Log.write("done");
                            }
                        });
                    };
                },

                onPlaceLabel: function(domElement, node){
                    var style = domElement.style;
                    style.display = '';
                    style.cursor = 'pointer';

                    if (node._depth <= 1) {
                        style.fontSize = "1.0em";
                        style.color = "red";

                    } else if(node._depth == 2){
                        style.fontSize = "0.9em";
                        style.color = "blue";

                    } else {
                        style.fontSize = "0.8em";
                        style.color = "gray";
                    }

                    var left = parseInt(style.left);
                    var w = domElement.offsetWidth;
                    style.left = (left - w / 2) + 'px';
                }
            });
            rgraph.loadJSON(json);
            rgraph.graph.eachNode(function(n) {
                var pos = n.getPos();
                pos.setc(-200, -200);
            });
            rgraph.compute('end');
            rgraph.fx.animate({
                modes:['polar'],
                duration: 2000
            });

        });
    })(jQuery);

</script>

<style>
    #center-container {
        width: 100%;
        left: 200px;
        background-color: #fff;
        color: #000;
    }
    #infovis {
        position: relative;
        width: 100%;
        height: 600px;
        margin: auto;
        overflow: hidden;
    }
    #right-container {
        right: 0;
        background: #CCCCCC;
        border-right: 1px solid #ddd;
    }
    #log {
        position: absolute;
        top: 10px;
        font-size: 1.0em;
        font-weight: bold;
        color: #23A4FF;
    }
</style>
