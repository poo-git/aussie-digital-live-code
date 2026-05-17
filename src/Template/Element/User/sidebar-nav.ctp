<?php
use \Cake\Utility\Security;
use Cake\Core\Configure;


if (in_array($Auth['social_id'], ['facebook', 'twitter', 'telegram'])) { ?>

    <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
            <span class="tokensCount">
                Your AUD Tokens
                <br>
                <span  class="fixtures">
                    <?php if ($Auth['social_id'] == 'facebook') { ?>
                        5000
                    <?php } elseif ($Auth['social_id'] == 'twiter') { ?>
                        2500
                    <?php } elseif ($Auth['social_id'] == 'telegram') { ?>
                        2500
                    <?php } ?>
                </span>
            </span>
            

            <ul class="sidebar-menu" data-widget="tree">
                <li class="header">MAIN NAVIGATION
                </li>
                <li class="<?php
                if ($this->request->controller == "Dashboard" && $this->request->action == "index") {
                    echo "active";
                }
                ?>">
                    <a href="/user"><i class="fa fa-dashboard"></i><span>Dashboard</span></a>
                </li>
              <!--   <li class="<?php
                if ($this->request->controller == "LoginLogs" && $this->request->action == "index") {
                    echo "active";
                }
                ?>">
                    <a href="/user/login-logs"><i class="fa fa-users"></i><span>Login Logs</span></a>
                </li> -->

                <li class="treeview <?php
                if ($this->request->controller == "Users") {
                    echo "menu-open active";
                }
                ?>">
                    <a href="#">
                        <i class="fa fa-wrench"></i>
                        <span>Tools </span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu" <?php
                    if ($this->request->controller == "Users") {
                        echo "style='display: block;'";
                    }
                    ?>>
                        <li class="<?php
                        if ($this->request->action == "profile") {
                            echo "active";
                        }
                        ?>"><a href="/user/profile"><i class="fa fa-user"></i>My Profile</a></li>
                        <li class="<?php
                        if ($this->request->action == "changePassword") {
                            echo "active";
                        }
                        ?>">
                            <a href="/user/change-password"><i class="fa fa-lock"></i> Change Password</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </section>
    </aside>
<?php } else { ?>
    <!-- Left side column. contains the logo and sidebar -->
    <div class="sideB"><span class="spImg"><a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button"><img src="/images/white_arrow.png"></a></span></div>
    <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar" style="margin-top: -58px;">
            <!-- sidebar menu: : style can be found in sidebar.less -->


            <!-- <span class="tokensCount" >
                <a href="#" data-toggle="tooltip" title="" data-original-title="This is the sum of your Purchased, Earned and Airdrop Tokens and will go up and down as you put Tokens on Stake or receive more Tokens."><img src="/images/stake/info-icon.png"></a>
                <span class="greenColor">Passive Wallet</span>
            <br>
            <span  class="fixtures" id = "passive_wallet" style="width: 195px;">
                    <?= $this->User->getPassiveWallet($Auth['id']) ?>
                </span>


            <a href="javascript::void(0);">
                <button class="btn-sidebar col-sm-5" data-toggle="modal" data-target="#stake-modal">Stake</button>
            </a>     -->
        <!--     <a href="#">
                <button class="btn-sidebar col-sm-5" type="button" disabled>Claim</button>
            </a> -->
 
                <br/>

<!-- 
            <span class="tokensCount" >
                <a href="#" data-toggle="tooltip" title="" data-original-title="These are the tokens that you have purchased"><img src="/images/stake/info-icon.png"></a>
                <span class="greenColor">Purchased Tokens</span>
            <br>
            <span  class="fixtures" id = "purchased_token" style="width: 195px;">
                    <?= $this->User->getPurchasedTokens($Auth['id']) ?>
                </span>


            <a href="javascript::void(0);">
                <button class="btn-sidebar col-sm-5" data-toggle="modal" data-target="#stake-modal">Stake</button>
            </a>    
            <a href="#">
                <button class="btn-sidebar col-sm-5" type="button" disabled>Claim</button>
            </a>
 
                <br/> -->
           <!--  <a href="#" data-toggle="tooltip" title="" data-original-title="These are the tokens that you have earned through your referrals and approved airdrop."><img src="/images/stake/info-icon.png"></a> -->
                <!--                <span class="yellowSpan"><span class="fa fa-info-circle" data-toggle="tooltip" title="These are the tokens that you have earned through your referrals." data-placement="bottom" style="color: #00C187"> </span>-->
            <!-- <span class="greenColor"> Earned tokens</span>
            <i class="fixtures" id = "earned_token"><?=$this->User->getReferralComissionTokens($Auth['id'],$returnArray = false,$approved = true);//$this->User->getEarnedTokensFromRefferal($Auth['id'])  ?></i> -->
                <!--            </span>-->  

            <!-- <a href="javascript::void(0);">
                <button class="btn-sidebar col-sm-5" data-toggle="modal" data-target="#stake-modal-earn">Stake</button>
            </a>
            <a href="#"> <button class="btn-sidebar col-sm-5" disabled>Claim</button> </a> -->

        

            </span>
            <!-- <?php 
            $user = $this->User->getUserById($Auth["id"]);
            if($user->is_stake == '0'){ ?>
                
            <?php } else { ?>
                <div id="return_msg" class="alert" style="background : #0cbdf1;margin-top: 15px;">Eligible for Staking  <?php echo $is_stake; ?></div>
            <?php } ?> -->
            <ul class="sidebar-menu" data-widget="tree">
                <!-- <li class="header">MAIN NAVIGATION</li> -->
                <ul class="list-inline customcss">
                    <li><strong>2FA</strong>&nbsp;<span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Two-factor authentication provides an additional layer of security and makes it harder for attackers to gain access to your account."></span></li>
                    <li><span class="text-danger">Off</span></li>
                    <li>
                        <label class="switch" style="margin-bottom: -11px;">
                            <input type="checkbox" name="verification_checkbox" id="verification_checkbox" <?php
                            $user = $this->User->getUserById($Auth["id"]);
                            if ($user->second_verification == "Y") {
                                echo "checked";
                            }
                            ?>>
                            <span class="switch_slider round"></span>
                        </label>
                    </li>
                    <li><span class="text-success">On</span></li>
                    <br>
                    <li style="margin-top: 12px;"><div id="return_msg"></div></li>
                </ul>
                <!-- added by niraj lal rahi for delete account-->

                <ul class="list-inline customcss">
                    <li><strong>Delete Account</strong>&nbsp;<span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Delete your account"></span></li>

                    <li>
                        <label class="switch" style="margin-bottom: -11px;">
                            <input type="checkbox" name="delete_account" id="delete_account">
                            <span class="switch_slider round"></span>
                        </label>
                    </li>

                </ul>
                <br>
                <!-- end here -->
                <!-- <li class="header">Account Actions</li>-->

                <li class="<?php
                if ($this->request->controller == "Dashboard" && $this->request->action == "index") {
                    echo "active";
                }
                ?>">
                    <a href="/user"><i class="fa fa-dashboard"></i><span>Dashboard</span></a>
                </li>
			<li class="treeview <?= ($this->request->controller == "Tradedo") ? "menu-open active" : "" ?>">
                    <a href="#">
                        <i class="fa fa-hourglass-start"></i>
                        <span>Vesting</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
				<ul class="treeview-menu">
                <li class="<?php echo ($this->request->controller == "Tradedo" && $this->request->action == "claimTokenTradedo") ? "active" : "" ?>">
                    <a href="/user/claim-token-tradedo"><i class="fa fa-hourglass-start"></i><span>Vesting Distribution</span></a>
                </li>

                <li class="<?php echo ($this->request->controller == "Tradedo" && $this->request->action == "claimTokenTradedoHistory") ? "active" : "" ?>">
                    <a href="/user/claim-token-tradedo-history"><i class="fa fa-hourglass-start"></i><span>Vesting Distribution History</span></a>
                </li>
				</ul>
				</li>
                
              <!--   <li class="<?php
                if ($this->request->controller == "Wallet" && $this->request->action == "index") {
                    echo "active";
                }
                ?>">
                    <a href="#"><i class="fa fa-money"></i><span>Wallet</span></a>
                </li> -->

                <li class="<?php echo ($this->request->controller == "PurchaseTokens" && $this->request->action == "index") ? "active" : "" ?>">
                    <a href="buy-tokens"><i class="fa fa-money"></i><span>Buy Tokens</span></a>
                </li>

                <!-- <li class="<?php //echo ($this->request->controller == "Stake") ? "active" : ""; ?>">
                    <?php
                // echo $this->Html->link(
                //         $this->Html->tag('i', '', ["class" => "fa fa-cog", "aria-hidden" => true]) . $this->Html->tag('span', 'Stake'), '/user/stake', ['escape' => false]
                // );
                ?>
                </li> -->

                <li class="treeview <?= ($this->request->controller == "Stake") ? "menu-open active" : "" ?>">
                    <a href="#">
                        <i class="fa fa-database"></i>
                        <span>Stake</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>

                    <ul class="treeview-menu">

                        <li class="<?= ($this->request->action == "indexNew") ? "active" : "" ?>">
                            <a href="stake-new">
                                <i class="fa fa-database"></i> Initiate Staking
                            </a>
                        </li>

                        <li class="<?= ($this->request->action == "historyNew") ? "active" : "" ?>">
                            <a href="stake-history-new">
                                <i class="fa fa-database"></i> Stake History
                            </a>
                        </li>
                        <!--<li class="<?= ($this->request->action == "deposit") ? "active" : "" ?>">
                            <a href="stake-deposits">
                                <i class="fa fa-file"></i> Stake Deposit
                            </a>
                        </li>
                        <li class="<?=($this->request->action == "stakeGraph") ? "active" : "" ?>">
                            <a href="stake-graph">
                                <i class="fa fa-file"></i> Stake Graph
                            </a>
                        </li>-->

                    </ul>
                </li>

                <?php /* ?>
                  <li class="<?php echo ($this->request->controller == "InternalExchange" && $this->request->action == "index") ? "active" : "" ?>">
                  <a href="/user/internal-exchange"><i class="fa fa-stack-exchange"></i><span>Internal Exchange</span></a>
                  </li>
                  <?php */ ?>
                <li class="<?php echo ($this->request->controller == "ReferralTransactions" && $this->request->action == "index") ? "active" : "" ?>">
                    <a href="/user/referral-transactions"><i class="fa fa-link"></i><span>Referral Transactions</span></a>
                </li>


                <li class="<?php echo ($this->request->controller == "Team" && $this->request->action == "index") ? "active" : "" ?>">
                    <a href="/user/team"><i class="fa fa-group"></i><span>Referral Team</span></a>
                </li>

                <!-- <li class="<?php
                if ($this->request->controller == "LoginLogs" && $this->request->action == "index") {
                    echo "active";
                }
                ?>">
                    <a href="/user/login-logs"><i class="fa fa-users"></i><span>Login Logs</span></a>
                </li> -->

                <li class="<?php echo ($this->request->controller == "Transaction") ? "active" : ""; ?>">
                    <?php
                    echo $this->Html->link(
                        $this->Html->tag('i', '', ["class" => "fa fa-exchange", "aria-hidden" => true]) . $this->Html->tag('span', 'Transactions'), '/user/transactions', ['escape' => false]
                    );
                    ?>
                </li>

                

                <li class="treeview <?= ($this->request->controller == "Tickets") ? "menu-open active" : "" ?>">
                    <a href="#">
                        <i class="fa fa-ticket"></i>
                        <span>Support Tickets</span>
                        <span class="pull-right-container">
                            <small class="badge pull-right bg-blue"><?php echo $this->User->getUserOpenTicketCount($Auth['id']); ?></small>
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>

                    <ul class="treeview-menu">

                        <li class="<?= ($this->request->action == "index") ? "active" : "" ?>">
                            <a href="/user/view-all-tickets">
                                <i class="fa fa-exchange"></i> View All Tickets
                            </a>
                        </li>

                        <li class="<?= ($this->request->action == "create") ? "active" : "" ?>">
                            <a href="/user/create-new-ticket">
                                <i class="fa fa-upload"></i> Raise New Ticket
                            </a>
                        </li>

                    </ul>
                </li>

                <li class="treeview <?php
                if (($this->request->controller == "Users" and in_array($this->request->action ,['profile','changePassword']))) {
                    echo "menu-open active";
                }
                ?>">
                    <a href="#">
                        <i class="fa fa-wrench"></i>
                        <span>Tools </span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>

                    <ul class="treeview-menu" <?php
                    if (($this->request->controller == "Users" and in_array($this->request->action ,['profile','changePassword']))) {
                        echo "style='display: block;'";
                    }
                    ?>>
                        <li class="<?php
                        if ($this->request->action == "profile") {
                            echo "active";
                        }
                        ?>"><a href="/user/profile"><i class="fa fa-user"></i>My Profile</a></li>
                        <li class="<?php
                        if ($this->request->action == "changePassword") {
                            echo "active";
                        }
                        ?>">
                            <a href="/user/change-password"><i class="fa fa-lock"></i> Change Password</a>
                        </li>
                        <li class="<?php
                        if ($this->request->action == "changePassword") {
                            echo "active";
                        }
                        ?>">
                            <!-- <a href="/user/token-report"><i class="fa fa-lock"></i> Token Report</a> -->
                        </li>
                    </ul>
                </li>
 
               <!--  <li class="<?php //echo ($this->request->controller == "UsersController" && $this->request->action == "MarketingBanner") ? "active" : "" ?>">
                    <a href="/user/marketing-banner"><i class="fa fa-money"></i><span>Marketing Tools</span></a>
                </li> -->

                <li class="<?php
              if ($this->request->action == "tokenEntries") {
                  echo "active";
              }
              ?>">
              <a href="/user/token-entries" class="uselock"><i class="fa fa-user"></i><i class="fa fa-lock"></i> Submit Airdrop Entries</a></li>

              <li class="<?php
              if ($this->request->action == "tokenReport") {
                  echo "active";
              }
              ?>">
              <a href="/user/token-report" class="uselock"><i class="fa fa-user"></i><i class="fa fa-lock"></i> AUDB Airdrop Report</a></li>

                <li class="<?php
                if ($this->request->action == "superDropReport") {
                    echo "active";
                }
                ?>">

            
                <!-- <a href="/user/superdrop-report"><i class="fa fa-lock"></i> Superdrop Report</a></li> -->


                <!--<li class="<?php
                /*                if ($this->request->controller == "Users" and $this->request->action == "audTransactionHistory") {
                                    echo "active";
                                }
                                */?>"><a href="/user/aud-transactions"><i class="fa fa-lock"></i> AUD Transaction History</a></li>-->

            </ul>
        </section>
        <!-- /.sidebar -->
    </aside>
<?php } ?>
<div class="modal fade" id="myModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">2-step verification enabled</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                Please download "Google Authenticator" application on your mobile and scan the code.
                <br>
                <p id="authKey"></p>
                <div style="text-align: center;">

                    <img src="#" id="authQrCode">
                </div>
            </div>
            <div class="modal-footer"></div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<script>
    $("document").ready(function () {
        $("#verification_checkbox").change(function () {
            if ($(this).is(":checked")) {
                var boxVal = "Y";
            } else {
                var boxVal = "N";
            }

            jQuery.ajax({
                url: '<?php echo $this->Url->build(['controller' => 'Users', 'action' => 'changeSecondVerification']); ?>',
                type: 'post',
                dataType: "json",
                data: {"verification_status": boxVal},
                success: function (data) {
                    $("#return_msg").removeClass("alert alert-success alert-danger");
                    if (data.success == 1) {

                        $("#authKey").html("Note down the key in case you lost your phone :"+data.key);
                        $("#authQrCode").attr("src", data.qr);
                        $('#myModal').modal({
                            backdrop: "static",
                            show: true
                        });
                    }
                    if (boxVal == "N") {
                        $("#return_msg").addClass("alert alert-danger").html("2-Step verification disabled").show();
                    }
                    setTimeout('$("#return_msg").fadeOut();', 7000);
                }
            });
        });
        $("#delete_account").click(function(){
            bootbox.confirm({
                title: "Destroy User?",
                message: "Do you want to delete the User?",
                buttons: {
                    cancel: {
                        label: '<i class="fa fa-times"></i> Cancel'
                    },
                    confirm: {
                        label: '<i class="fa fa-check"></i> Confirm'
                    }
                },
                callback: function (result) {
                    if(result){
                        $.ajax({
                            url : '<?php echo $this->Url->build(['controller' => 'Users', 'action' => 'delete_account']); ?>',
                            method: 'POST',
                            data : {
                                user : 'user'
                            },
                            success : function(response){
                                if(response)
                                    window.location.href = '/user/logout';
                                else
                                    window.location.reload();
                            }
                        });
                    }else{
                        $("#delete_account").prop("checked",false);
                    }

                }
            });
            // if(confirm('Are you sure, do you want to delete your account?')){
            //
            // }else{
            //   return false;
            // }
        });
    });
</script>
<style>

.treeview-menu li a span{margin-left:0px!important;}
</style>