<?php defined('_JEXEC') or die();?>
<style>
.cpbut a:hover {
    background-color:#f5f5f5;
    text-decoration:none;
}
.cpbut a {
    display:block;
    border:1px solid #e9e9e9;
    background-color:#ffffff;
    margin-bottom:10px!important;
    background-repeat:no-repeat;
    background-position:center 15px;
    text-align:center;
    padding-top:70px;
    height:30px;
    font-weight:bold;
    border-radius: 5px;
    -moz-border-radius: 5px;
    -webkit-border-radius: 5px;
}
.cpt{
    display:block;
    border:1px solid #e9e9e9;
    background-color:#ffffff;
    padding: 15px;
    min-height:30px;
    border-radius: 5px;
    -moz-border-radius: 5px;
    -webkit-border-radius: 5px;
}
.subscr-date {
    color:purple;
}
.table-subscr small {
    color:darkgrey;
}
ul.unstyled {
    list-style:none;
}
</style>
<div class="page-header">
    <h1>
        <img src="<?php echo JUri::root(true); ?>/components/com_ferrit/assets/img/dashboard.png" />
        <strong><?php echo JText::_('COM_FERRIT_DASHBOARD_TITLE'); ?></strong>
    </h1>
</div>
<div class="row-fluid">
    <div class="span12">
        <h3 class="uk-panel-title"><?php echo JText::sprintf('COM_FERRIT_DASHBOARD_USER', $this->user->name ); ?></h3>
        <div class="row-fluid">
            <div class="cpbut span3">
                <a style="background-image: url(<?php echo JUri::root(true); ?>/components/com_ferrit/assets/img/structure.png)" href="<?php echo
JRoute::_('index.php?option=com_ferrit&view=mygraphs') ?>">
                    <?php echo JText::_('COM_FERRIT_DASH_NET') ?>
                </a>
            </div>
            <div class="cpbut span3">
                <a style="background-image: url(<?php echo JUri::root(true); ?>/components/com_ferrit/assets/img/abacus.png)" href="<?php echo
JRoute::_('index.php?option=com_ferrit&view=mywithdraws') ?>">
                    <?php echo JText::_('COM_FERRIT_DASH_HISTORY') ?>
                </a>
            </div>
            <div class="cpbut span3">
                <a style="background-image: url(<?php echo JUri::root(true); ?>/components/com_ferrit/assets/img/wallet.png)" href="<?php echo
JRoute::_('index.php?option=com_ferrit&view=profile') ?>">
                    <?php echo JText::_('COM_FERRIT_DASH_WALLETS') ?>
                </a>
            </div>
            <div class="cpbut span3">
                <a style="background-image: url(<?php echo JUri::root(true); ?>/components/com_ferrit/assets/img/megaphone.png)" href="<?php echo
JRoute::_('index.php?option=com_ferrit&view=mywithdrawform&layout=edit') ?>">
                    <?php echo JText::_('COM_FERRIT_DASH_REQUEST') ?>
                </a>
            </div>
        </div>
        <div class="row-fluid">
            <div class="cpt span6">
<?php if (!empty($this->levels)){ ?>
    <ul class="unstyled">
<?php if ($this->parent){ ?>
    <li><?php echo JText::sprintf('COM_FERRIT_FERRIT_YOUR_PARENT_IS', $this->parent->name ); ?></li>
<?php } ?>    
        <?php foreach ($this->levels as $v ){ ?>
            <li><?php echo JText::sprintf('COM_FERRIT_FERRIT_NUM_USERS_BY_LEVEL', ($v->level - $this->ref->level), $v->numbylevel); ?></li>
        <?php } ?>
    </ul>
<?php } ?>            
            </div>
            <?php if ($this->payments->beneficiary || $this->payments->partners) {?>
            <div class="cpt span6">
                <!--<h3><?php echo JText::_('COM_FERRIT_FERRIT_PAYMENTS'); ?></h3>-->
                <ul class="unstyled">
                    <li><?php echo JText::sprintf('COM_FERRIT_FERRIT_BENEFICAIRY_PAYMENTS', $this->payments->beneficiary ); ?></li>
                    <li><?php echo JText::sprintf('COM_FERRIT_FERRIT_PARTNERS_PAYMENTS', $this->payments->partners ); ?></li>
                    <li><?php echo JText::sprintf('COM_FERRIT_WAGES_TOTAL_REGISTRATION_BONUS', $this->payments->registration_bonus ); ?></li>        
                </ul>
            </div>
            <?php } ?>
            
        </div>
        <hr />    
        <h3 class="uk-panel-title"><?php echo JText::_('COM_FERRIT_DASHBOARD_ADMIN'); ?></h3>
        <div class="row-fluid">
            <div class="cpbut span3">
                <a style="background-image: url(<?php echo JUri::root(true); ?>/components/com_ferrit/assets/img/groups.png)" href="<?php echo
JRoute::_('index.php?option=com_ferrit&view=usergroups') ?>">
                    <?php echo JText::_('COM_FERRIT_DASH_GROUPS') ?>
                </a>
            </div>
            <div class="cpbut span3">
                <a style="background-image: url(<?php echo JUri::root(true); ?>/components/com_ferrit/assets/img/suit.png)" href="<?php echo
JRoute::_('index.php?option=com_ferrit&view=users') ?>">
                    <?php echo JText::_('COM_FERRIT_DASH_USERS') ?>
                </a>
            </div>
            <div class="cpbut span3">
                <a style="background-image: url(<?php echo JUri::root(true); ?>/components/com_ferrit/assets/img/campaigns.png)" href="<?php echo
JRoute::_('index.php?option=com_ferrit&view=campaigns') ?>">
                    <?php echo JText::_('COM_FERRIT_DASH_CAMPAIGNS') ?>
                </a>
            </div>
            <div class="cpbut span3">
                <a style="background-image: url(<?php echo JUri::root(true); ?>/components/com_ferrit/assets/img/light.png)" href="<?php echo
JRoute::_('index.php?option=com_ferrit&view=withdraws') ?>">
                    <?php echo JText::_('COM_FERRIT_DASH_REQUESTS') ?>
                </a>
            </div>
        </div>
    </div>
<!--    <div class="span12">


<div class="well">
<h3><?php echo JText::_('COM_FERRIT_FERRIT_PYMENT_SYSTEMS_ACCOUNTS'); ?></h3>
<ul class="unstyled">
    <?php foreach ($this->accounts as $v) {?>
    <li><?php echo $v->label ?>: <?php echo($v->account) ?></li>
    <?php }?>
    <li><button onclick="location.href='<?php echo JRoute::_('index.php?option=com_ferrit&view=profile'); ?>'" class="btn btn-small">Изменить</button></li>
</ul>
</div>

    </div>
    -->
</div>

