<?php

use Slince\CakePermission\Model\Entity\Role;

$id = $Auth['id'];
$role = Role::findOrCreate("admin $id");
?>

<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu" data-widget="tree">
            <li class="header">MAIN NAVIGATION</li>
            <!-- <ul class="list-inline customcss">
                <li><strong>2FA</strong>&nbsp;<span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Two-factor authentication provides an additional layer of security and makes it harder for attackers to gain access to your account."></span></li>
                <li><span class="text-danger">Off</span></li>
                <li>
                    <label class="switch" style="margin-bottom: -11px;">
                        <input type="checkbox" name="verification_checkbox" id="verification_checkbox"
                        <?php
            // $user = $this->User->getUserById($Auth["id"]);
            // if ($user->second_verification == "Y") {
            //     echo "checked";
            // }
            ?>>
                        <span class="switch_slider round"></span>
                    </label>
                </li>
                <li><span class="text-success">On</span></li>
                <br>
                <li style="margin-top: 12px;"><div id="return_msg"></div></li>
            </ul> -->
            <li class="<?php
            if ($this->request->controller == "Dashboard" && $this->request->action == "index") {
                echo "active";
            }
            ?>">
                <a href="/admin">
                    <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                </a>
            </li>

            <!-- <li class="<?php
            // if ($this->request->controller == "Referral" && $this->request->action == "index") {
            //     echo "active";
            // }
            ?>">
                <a href="/admin/referral">
                    <i class="fa fa-dashboard"></i> <span>Referral</span>
                </a>
            </li> -->
            <!--            <li class="<?php
            if ($this->request->controller == "Wallet") {
                echo "active";
            }
            ?>">
                    <?php
            echo $this->Html->link(
                $this->Html->tag('i', '', ["class" => "fa fa-cog", "aria-hidden" => true]) . $this->Html->tag('span', 'My Wallet'), '/admin/wallet', ['escape' => false]
            );
            ?>
            </li>-->


            <?php if ($role->hasPermission("Wallet")) { ?>
                <li class="treeview <?= ($this->request->controller == "Wallet") ? "menu-open active" : "" ?>">
                    <a href="#">
                        <i class="fa fa-money"></i>
                        <span>Wallet</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="<?= ($this->request->action == "index") ? "active" : "" ?>">
                            <a href="/admin/wallet">
                                <i class="fa fa-money"></i>Wallet to Wallet Transfer
                            </a>
                        </li>
                        <!-- <li class="<?= ($this->request->action == "userTokenTransfer") ? "active" : "" ?>">
                            <a href="/admin/user-transfer">
                                <i class="fa fa-users"></i>Transfer Token to user account
                            </a>
                        </li> -->
                    </ul>
                </li>
            <?php } ?>

            <?php if ($role->hasPermission("Stake")) { ?>
                <li class="treeview <?= ($this->request->controller == "Stake") ? "menu-open active" : "" ?>">
                    <a href="#">
                        <i class="fa fa-cog"></i>
                        <span>Stake</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="<?= ($this->request->action == "index") ? "active" : "" ?>">
                            <a href="/admin/stake">
                                <i class="fa fa-file"></i>Stake Record
                            </a>
                        </li>
                        <li class="<?= ($this->request->action == "duration") ? "active" : "" ?>">
                            <a href="/admin/stake-duration">
                                <i class="fa fa-file"></i>Stake Duration
                            </a>
                        </li>
                        <!-- <li class="<?= ($this->request->action == "userTokenTransfer") ? "active" : "" ?>">
                            <a href="/admin/user-transfer">
                                <i class="fa fa-users"></i>Transfer Token to user account
                            </a>
                        </li> -->
                    </ul>
                </li>
            <?php } ?>


            <?php if ($role->hasPermission("RegisteredUsers")) { ?>
                <li class="treeview <?= ($this->request->controller == "RegisteredUsers") ? "menu-open active" : "" ?>">
                    <a href="#">
                        <i class="fa fa-user"></i>
                        <span>Users</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="<?= ($this->request->action == "index") ? "active" : "" ?>">
                            <a href="/admin/users">
                                <i class="fa fa-users"></i>Users List
                            </a>
                        </li>
                        <li class="<?= ($this->request->action == "uploadUsers") ? "active" : "" ?>">
                            <a href="/admin/upload-users">
                                <i class="fa fa-users"></i>Upload Pre Sale Users
                            </a>
                        </li>
                        <li class="<?php echo ($this->request->action == "superdropUsers") ? "active" : ""; ?>">
                            <?php
                            echo $this->Html->link(
                                $this->Html->tag('i', '', ["class" => "fa fa-users", "aria-hidden" => true]) . $this->Html->tag('span', 'Superdrop Users'), 'admin/users/superdrop-participant', ['escape' => false]
                            );
                            ?>
                        </li>
                        <li class="<?php echo ($this->request->action == "airdropUsers") ? "active" : ""; ?>">
                            <?php
                            echo $this->Html->link(
                                $this->Html->tag('i', '', ["class" => "fa fa-users", "aria-hidden" => true]) . $this->Html->tag('span', 'Airdrop AUD Users'), 'admin//users/airdrop-participant', ['escape' => false]
                            );
                            ?>
                        </li>
                        <li class="<?php echo ($this->request->action == "airdropAudbUsers") ? "active" : ""; ?>">
                            <?php
                            echo $this->Html->link(
                                $this->Html->tag('i', '', ["class" => "fa fa-users", "aria-hidden" => true]) . $this->Html->tag('span', 'Airdrop AUDB Users'), 'admin//users/airdrop-audb-participant', ['escape' => false]
                            );
                            ?>
                        </li>
                    </ul>
                </li>
            <?php } ?>

            <?php if ($role->hasPermission("Users")) { ?>
                <li class="<?php echo ($this->request->controller == "Users") ? "active" : ""; ?>">
                    <?php
                    echo $this->Html->link(
                        $this->Html->tag('i', '', ["class" => "fa fa-btc", "aria-hidden" => true]) . $this->Html->tag('span', 'Burn Token'), '/admin/token-burn', ['escape' => false]
                    );
                    ?>
                </li>
            <?php } ?>

            <?php if ($role->hasPermission("Interest")) { ?>
                <li class="<?php
                if ($this->request->controller == "Interest" && $this->request->action == "index") {
                    echo "active";
                }
                ?>">
                    <?php
                    echo $this->Html->link(
                        $this->Html->tag('i', '', ["class" => "fa fa-cog", "aria-hidden" => true]) . $this->Html->tag('span', 'Interest Setting'), '/admin/interest', ['escape' => false]
                    );
                    ?>
                </li>
            <?php } ?>

            <?php if ($role->hasPermission("Ico")) { ?>
                <li class="<?php echo ($this->request->controller == "Ico") ? "active" : ""; ?>">
                    <?php
                    echo $this->Html->link(
                        $this->Html->tag('i', '', ["class" => "fa fa-btc", "aria-hidden" => true]) . $this->Html->tag('span', 'ICO'), '/admin/ico', ['escape' => false]
                    );
                    ?>
                </li>
            <?php } ?>

            <?php if ($role->hasPermission("Transaction")) { ?>
                <li class="treeview <?= ($this->request->controller == "Transaction") ? "menu-open active" : "" ?>">
                    <a href="#">
                        <i class="fa fa-money"></i>
                        <span>Transactions</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="<?= ($this->request->action == "index") ? "active" : "" ?>">
                            <a href="/admin/transactions">
                                <i class="fa fa-money"></i>Transactions History
                            </a>
                        </li>
                        <li class="<?= ($this->request->action == "claimTransactions") ? "active" : "" ?>">
                            <a href="/admin/claimed-transactions">
                                <i class="fa fa-money"></i>Claimed Token History
                            </a>
                        </li>
                    </ul>
                </li>
            <?php } ?>

            <?php if ($role->hasPermission("Tickets")) { ?>
                <li class="<?php echo ($this->request->controller == "Tickets") ? "active" : ""; ?>">

                    <a href="/admin/tickets">
                        <i class="fa fa-tag" aria-hidden="1"></i>
                        <span>Tickets</span>
                        <span class="pull-right-container">
                            <small class="badge pull-right bg-blue"><?php echo $this->User->getTotalOpenTicketCount(); ?> </small>
                        </span>
                    </a>
                </li>
            <?php } ?>

            <?php if ($role->hasPermission("Subjects")) { ?>
                <li class="<?php echo ($this->request->controller == "Subjects") ? "active" : ""; ?>">
                    <?php
                    echo $this->Html->link(
                        $this->Html->tag('i', '', ["class" => "fa fa-cog", "aria-hidden" => true]) . $this->Html->tag('span', 'Subject'), '/admin/subjects', ['escape' => false]
                    );
                    ?>
                </li>

            <?php } ?>

            <?php if ($role->hasPermission("News")) { ?>
                <li class="<?php echo ($this->request->controller == "News") ? "active" : ""; ?>">
                    <?php
                    echo $this->Html->link(
                        $this->Html->tag('i', '', ["class" => "fa fa-newspaper-o", "aria-hidden" => true]) . $this->Html->tag('span', 'News'), '/admin/news', ['escape' => false]
                    );
                    ?>
                </li>

            <?php } ?>

            <?php if ($role->hasPermission("ContactUs")) { ?>
                <li class="<?php echo ($this->request->controller == "ContactUs") ? "active" : ""; ?>">
                    <?php
                    echo $this->Html->link(
                        $this->Html->tag('i', '', ["class" => "fa fa-envelope", "aria-hidden" => true]) . $this->Html->tag('span', 'Queries/Feedback'), '/admin/contact-us', ['escape' => false]
                    );
                    ?>
                </li>
            <?php } ?>

            <?php if ($role->hasPermission("Setting")) { ?>
                <li class="treeview <?= ($this->request->controller == "Setting" and $this->request->action != 'countries') ? "menu-open active" : "" ?>">
                    <a href="#">
                        <i class="fa fa-cog"></i>
                        <span>Settings</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="<?= ($this->request->action == "affiliate") ? "active" : "" ?>">
                            <a href="/admin/setting/affiliate">
                                <i class="fa fa-users"></i>Affiliate Percentage
                            </a>
                        </li>
                        <li class="<?= ($this->request->action == "dailyPurchaseLimit") ? "active" : "" ?>">
                            <a href="/admin/setting/daily-purchase-limit">
                                <i class="fa fa-cog"></i>Daily Purchase Limit
                            </a>
                        </li>
                        <li class="<?= ($this->request->action == "stakeLimits") ? "active" : "" ?>">
                            <a href="/admin/setting/stake-limits">
                                <i class="fa fa-cog"></i>Stake Limits
                            </a>
                        </li>
                    </ul>
                </li>
            <?php } ?>

            <?php if ($role->hasPermission("SubAdmin")) { ?>
                <li class="<?php echo ($this->request->controller == "SubAdmin") ? "active" : ""; ?>">
                    <?php
                    echo $this->Html->link(
                        $this->Html->tag('i', '', ["class" => "fa fa-users", "aria-hidden" => true]) . $this->Html->tag('span', 'Sub Admin'), '/admin/sub-admin', ['escape' => false]
                    );
                    ?>
                </li>
            <?php } ?>
            <?php ?>
            <li class="<?php echo (($this->request->controller == "Setting") && ($this->request->action == "countries")) ? "active" : ""; ?>">
                <?php
                echo $this->Html->link(
                    $this->Html->tag('i', '', ["class" => "fa fa-users", "aria-hidden" => true]) . $this->Html->tag('span', 'Countries'), '/admin/countries', ['escape' => false]
                );
                ?>
            </li>
            <?php ?>

            <!--                        <li>
            <?php
            echo $this->Html->link(
                $this->Html->tag('i', '', ["class" => "fa fa-cog", "aria-hidden" => true]) . $this->Html->tag('span', 'Cms'), '/admin/cms', ['escape' => false]
            );
            ?>
                    </li>-->


        </ul>
    </section>
    <!-- /.sidebar -->
</aside>
<script>
    $("document").ready(function () {
        $("#verification_checkbox").change(function () {
            if ($(this).is(":checked")) {
                var boxVal = "Y";
            } else {
                var boxVal = "N";
            }

            bootbox.confirm({
                title: "Are you sure?",
                message: "Do you want to activate two factor authentication?",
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
                        jQuery.ajax({
                            url: '<?php echo $this->Url->build(['controller' => 'Users', 'action' => 'changeSecondVerification']); ?>',
                            type: 'post',
                            dataType: "json",
                            data: {"verification_status": boxVal},
                            success: function (data) {
                                $("#return_msg").removeClass("alert alert-success alert-danger");
                                if (data.success == 1) {
                                    $("#return_msg").addClass("alert alert-success").html("2-Step verification enabled").show();
                                }
                                if (boxVal == "N") {
                                    $("#return_msg").addClass("alert alert-danger").html("2-Step verification disabled").show();
                                }
                                setTimeout('$("#return_msg").fadeOut();', 7000);
                            }
                        });
                    }else{
                        if(boxVal == 'N')
                            $("#verification_checkbox").prop("checked",true);
                        else
                            $("#verification_checkbox").prop("checked",false);
                    }

                }
            });


        });
        $("#delete_account").click(function(){
            bootbox.confirm({
                title: "Destroy User?",
                message: "Do you want to delete the User? This cannot be undone.",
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
                                user : '<?php echo $Auth['id']; ?>'
                            },
                            success : function(response){
                                console.log(response);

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

        });
    });
</script>
