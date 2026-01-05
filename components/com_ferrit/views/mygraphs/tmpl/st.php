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

    <h4>Tree Orientation</h4>
    <table>
        <tbody><tr>
            <td>
                <label for="r-left">Left </label>
            </td>
            <td>
                <input type="radio" id="r-left" name="orientation" checked="checked" value="left">
            </td>
        </tr>
        <tr>
            <td>
                <label for="r-top">Top </label>
            </td>
            <td>
                <input type="radio" id="r-top" name="orientation" value="top">
            </td>
        </tr>
        <tr>
            <td>
                <label for="r-bottom">Bottom </label>
            </td>
            <td>
                <input type="radio" id="r-bottom" name="orientation" value="bottom">
            </td>
        </tr>
        <tr>
            <td>
                <label for="r-right">Right </label>
            </td>
            <td>
                <input type="radio" id="r-right" name="orientation" value="right">
            </td>
        </tr>
        </tbody></table>

    <h4>Selection Mode</h4>
    <table>
        <tbody><tr>
            <td>
                <label for="s-normal">Normal </label>
            </td>
            <td>
                <input type="radio" id="s-normal" name="selection" checked="checked" value="normal">
            </td>
        </tr>
        <tr>
            <td>
                <label for="s-root">Set as Root </label>
            </td>
            <td>
                <input type="radio" id="s-root" name="selection" value="root">
            </td>
        </tr>
        </tbody></table>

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
            //init Spacetree
            //Create a new ST instance
            var st = new $jit.ST({
                //id of viz container element
                injectInto: 'infovis',
                //set duration for the animation
                duration: 500,
                //set animation transition type
                transition: $jit.Trans.Quart.easeInOut,
                //set distance between node and its children
                levelDistance: 20,
                //enable panning
                Navigation: {
                    enable:true,
                    panning:true
                },
                //set node and edge styles
                //set overridable=true for styling individual
                //nodes or edges
                Node: {
                    height: 40,
                    width: 120,
                    type: 'rectangle',
                    color: '#aaa',
                    overridable: true
                },

                Edge: {
                    type: 'bezier',
                    overridable: true
                },

                onBeforeCompute: function(node){
                    Log.write("loading " + node.name);
                },

                onAfterCompute: function(){
                    Log.write("done");
                },

                //This method is called on DOM label creation.
                //Use this method to add event handlers and styles to
                //your node.
                onCreateLabel: function(label, node){
                    label.id = node.id;
                    label.innerHTML = node.name;
                    label.onclick = function(){
                        if(normal.checked) {
                            st.onClick(node.id);
                        } else {
                            st.setRoot(node.id, 'animate');
                        }
                    };
                    //set label styles
                    var style = label.style;
                    style.width = 120 + 'px';
                    style.height = 37 + 'px';
                    style.cursor = 'pointer';
                    style.color = '#333';
                    style.fontSize = '0.9em';
                    style.textAlign= 'center';
                    style.paddingTop = '10px';
                },

                //This method is called right before plotting
                //a node. It's useful for changing an individual node
                //style properties before plotting it.
                //The data properties prefixed with a dollar
                //sign will override the global node style properties.
                onBeforePlotNode: function(node){
                    //add some color to the nodes in the path between the
                    //root node and the selected node.
                    if (node.selected) {
                        node.data.$color = "#08c";
                    }
                    else {
                        delete node.data.$color;
                        //if the node belongs to the last plotted level
                        if(!node.anySubnode("exist")) {
                            //count children number
                            var count = 0;
                            node.eachSubnode(function(n) { count++; });
                            //assign a node color based on
                            //how many children it has
                            node.data.$color = ['#f5f5f5', '#aab', '#aac', '#aad', '#aae', '#aaf'][count];
                        }
                    }
                },

                //This method is called right before plotting
                //an edge. It's useful for changing an individual edge
                //style properties before plotting it.
                //Edge data proprties prefixed with a dollar sign will
                //override the Edge global style properties.
                onBeforePlotLine: function(adj){
                    if (adj.nodeFrom.selected && adj.nodeTo.selected) {
                        adj.data.$color = "#08c";
                        adj.data.$lineWidth = 3;
                    }
                    else {
                        delete adj.data.$color;
                        delete adj.data.$lineWidth;
                    }
                }
            });
            //load json data
            st.loadJSON(json);
            //compute node positions and layout
            st.compute();
            //optional: make a translation of the tree
            st.geom.translate(new $jit.Complex(-200, 0), "current");
            //emulate a click on the root node.
            st.onClick(st.root);
            //end
            //Add event handlers to switch spacetree orientation.
            var top = $jit.id('r-top'),
                left = $jit.id('r-left'),
                bottom = $jit.id('r-bottom'),
                right = $jit.id('r-right'),
                normal = $jit.id('s-normal');


            function changeHandler() {
                if(this.checked) {
                    top.disabled = bottom.disabled = right.disabled = left.disabled = true;
                    st.switchPosition(this.value, "animate", {
                        onComplete: function(){
                            top.disabled = bottom.disabled = right.disabled = left.disabled = false;
                        }
                    });
                }
            };

            top.onchange = left.onchange = bottom.onchange = right.onchange = changeHandler;
            //end

        });
    })(jQuery);

</script>

<style>
    #center-container {
        width: 100%;
        left: 200px;
        background-color: #fff;
        color: #777;
    }
    #infovis {
        position: relative;
        width: 100%;
        height: 600px;
        margin: auto;
        overflow: hidden;
    }
    #right-container {
        display: none;
        right: 0;
        background: #CCCCCC;
        border-right: 1px solid #ddd;
    }
    #log {
        display: none;
        position: absolute;
        top: 10px;
        font-size: 1.0em;
        font-weight: bold;
        color: #23A4FF;
    }
</style>
