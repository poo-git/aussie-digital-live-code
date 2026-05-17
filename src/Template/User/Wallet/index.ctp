<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Wallet
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="/user"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">Wallet</li>
        </ol>
    </section>

    <section class="content"> 

        <div class="box box-primary">
            <div class="box-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="recieveWallet">
                            <h3 class="walletHdin">Receive AUD, DGP & DGR</h3>
                            <?php if ($user['wallet_id']) { ?>
                            <p class="walletPara">Address to accept AUD, DGP & DGR payments</p>
                            <?php } else { ?>
                            <p class="walletPara">Get address to accept AUD, DGP & DGR payments</p>
                            <?php } ?>
                            <div class="recieveWalletBtnWrap">
                                <?php if ($user['wallet_id']) { ?>
                                    <input type="text" value="<?php echo $user['wallet_id']; ?>" id="user_wallet_address" readonly="true" style="width: 350px;border: none;background-color: #c7c7c7;">
                                <?php } else { ?>
                                    <button type="button" class="recieveWalletBtn btn btn-success">Deposit AUD, DGP & DGR</button><i class="fa" style="font-size:20px;" id="wallet_loader"></i>
                                    <input style="display: none;width: 350px;border: none;background-color: #c7c7c7;" type="text" value="" id="user_wallet_address" readonly="true">
                                <?php } ?>
                            </div>
                            <div class="note">
                                Note: We will not refund an incorrect withdrawal/ Deposit.
                            </div>

                           <!--  <div class="row">
                                <div class="col-md-6">
                                    <div class="recieveWalletTbl">

                                        <div class="bokinTp">
                                            Incoming AUD Transactions <i class="fa fa-question-circle"></i>
                                        </div>
                                        <div class="bokinBot">
                                            <table class="table table-striped table-hover table-condensed text-black " id="incoming-bitcoin-transaction-table" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>Address</th>
                                                        <th>AUD</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center" colspan="3">No Incoming Bitcoin transactions found.</td>
                                                    </tr>
                                                </tbody>
                                            </table>                 	
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="recieveWalletTbl">

                                        <div class="bokinTp">
                                            Incoming DIGI Transactions <i class="fa fa-question-circle"></i>
                                        </div>
                                        <div class="bokinBot">
                                            <table class="table table-striped table-hover table-condensed text-black " id="incoming-bitcoin-transaction-table" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>Address</th>
                                                        <th>DIGI</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center" colspan="3">No Incoming Bitcoin transactions found.</td>
                                                    </tr>
                                                </tbody>
                                            </table>                 	
                                        </div>
                                    </div>
                                </div>
                            </div> -->

                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="sendWallet">
                            <ul class="nav nav-tabs justify-content-center" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active show" id="home-tab" data-toggle="tab" href="#tab1" role="tab" aria-controls="tab1" aria-selected="true">AUD</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="profile-tab" data-toggle="tab" href="#tab2" role="tab" aria-controls="tab2" aria-selected="false">DGP</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="profile-tab" data-toggle="tab" href="#tab3" role="tab" aria-controls="tab3" aria-selected="false">DGR</a>
                                </li>
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade active show" id="tab1" role="tabpanel" aria-labelledby="tab1">
                                    <h3 class="walletHdin">Send AUD</h3>
                                    <p class="walletPara">Your AUD wallet balance: <strong><?php echo $AUDbalance; ?></strong> AUD</p>

                                    <div class="sendWalletForm">
                                        <?php echo $this->Form->create("transfer_AUD_form", ['url' => '/user/wallet-transfer', "id" => "transfer_AUD_form"]); ?>
                                            <div class="form-group">
                                                <label class="control-label">To address</label>
                                                <input name="wallet_address_aud" class="form-control" placeholder="Wallet Address" type="text" id="wallet_address_aud">
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label">Quantity in AUD</label>
                                                <input name="quantity_aud" class="form-control" placeholder="Quantity in AUD" type="number" id="quantity_aud">
                                                
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label">Password</label>
                                                <input name="password_aud" class="form-control" placeholder="Enter your password" type="password" id="password_aud">
                                            </div>

                                            <button type="submit" class="btn btn-primary send-bitcoin-submit">Submit</button>
                                            <i class="fa fa-spinner fa-spin" id="aud_transfer_spin" style="display: none;"></i>
                                        </form>
                                        <div id="aud_response_msg"></div>
                                        <!-- <div class="walletOverlay">
                                            <div style="" class="ls-verification">
                                                <div id="login-guard-verification" class="p20 text-center pn-h-small">
                                                    <h3 class="text-white">Browser verification required</h3>
                                                    <a href="javascript:void(0)" class="btn btn-warning mt10 mb10 btn-sm"> click here to send verification e-mail</a>
                                                    <div class="mt10 text-white"><b class="mt10">This verification process is mandatory for trading activity and sending coin from your wallet</b>.</div>
                                                </div>
                                            </div>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab2">
                                    <h3 class="walletHdin">Send DGP</h3>
                                    <p class="walletPara">Your DGP wallet balance: <strong><?php echo $DIGIbalance; ?></strong> DGP</p>

                                    <div class="sendWalletForm">
                                        <?php echo $this->Form->create("transfer_DGP_form", ['url' => '/user/wallet-transfer', "id" => "transfer_DGP_form"]); ?>
                                            <div class="form-group">
                                                <label class="control-label">To address</label>
                                                <input name="wallet_address_dgp" class="form-control" placeholder="Wallet Address" type="text" id="wallet_address_dgp">
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label">Quantity in DGP</label>
                                                <input name="quantity_dgp" class="form-control" placeholder="Quantity in DGP" type="number" id="quantity_dgp">
                                                
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label">Password</label>
                                                <input name="password_dgp" class="form-control" placeholder="Enter your password" type="password" id="password_dgp">
                                            </div>

                                            <button type="submit" class="btn btn-primary send-bitcoin-submit">Submit</button>
                                            <i class="fa fa-spinner fa-spin" id="dgp_transfer_spin" style="display: none;"></i>
                                        </form>
                                        <div id="dgp_response_msg"></div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="tab3">
                                    <h3 class="walletHdin">Send DGR</h3>
                                    <p class="walletPara">Your DGR wallet balance: <strong><?php echo $DGRbalance; ?></strong> DGR</p>

                                    <div class="sendWalletForm">
                                        <?php echo $this->Form->create("transfer_DGR_form", ['url' => '/user/wallet-transfer', "id" => "transfer_DGR_form"]); ?>
                                            <div class="form-group">
                                                <label class="control-label">To address</label>
                                                <input name="wallet_address_dgr" class="form-control" placeholder="Wallet Address" type="text" id="wallet_address_dgr" autofocus>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label">Quantity in DGR</label>
                                                <input name="quantity_dgr" class="form-control" placeholder="Quantity in DGR" type="number" id="quantity_dgr">
                                                
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label">Password</label>
                                                <input name="password_dgr" class="form-control" placeholder="Enter your password" type="password" id="password_dgr">
                                            </div>

                                            <button type="submit" class="btn btn-primary send-bitcoin-submit">Submit</button>
                                            <i class="fa fa-spinner fa-spin" id="dgr_transfer_spin" style="display: none;"></i>
                                        </form>
                                        <div id="dgr_response_msg"></div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<script>
    $(document).ready(function () {

        //Transfer AUD
    $("#transfer_AUD_form").validate({
            rules: {
                wallet_address_aud: {
                    required: true,
                },
                password_aud: {
                    required: true,
                },
                quantity_aud: {
                    required: true,
                    min: 1
                }
            },
            submitHandler: function (form) {
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: {
                        'quantity':$("#quantity_aud").val(),
                        'user_wallet':$("#wallet_address_aud").val(),
                        'token_type':'AUD',
                        'user_password':$("#password_aud").val(),
                    },
                    dataType: 'json',
                    beforeSend: function () {
                        $("#aud_transfer_spin").show();
                    },
                    success: function (response) {
                        $("#aud_response_msg").fadeIn();
                        $("#aud_transfer_spin").hide();
                        if (response.success) {
                            $("#aud_response_msg").addClass("alert alert-success");
                            $("#aud_response_msg").html(response.message);
                            $("#transfer_AUD_form")[0].reset();
                        } else {
                            $("#aud_response_msg").addClass("alert alert-danger");
                            $("#aud_response_msg").html(response.message);
                            setTimeout(function () {
                                $("#aud_response_msg").fadeOut();
                            }, 10000);
                        }
                    }
                });
            }

        });


    //Transfer DGP
    $("#transfer_DGP_form").validate({
            rules: {
                wallet_address_dgp: {
                    required: true,
                },
                password_dgp: {
                    required: true,
                },
                quantity_dgp: {
                    required: true,
                    min: 1
                }
            },
            submitHandler: function (form) {
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: {
                        'quantity':$("#quantity_dgp").val(),
                        'user_wallet':$("#wallet_address_dgp").val(),
                        'token_type':'DGP',
                        'user_password':$("#password_dgp").val(),
                    },
                    dataType: 'json',
                    beforeSend: function () {
                        $("#dgp_transfer_spin").show();
                    },
                    success: function (response) {
                        $("#dgp_response_msg").fadeIn();
                        $("#dgp_transfer_spin").hide();
                        if (response.success) {
                            $("#dgp_response_msg").addClass("alert alert-success");
                            $("#dgp_response_msg").html(response.message);
                            $("#transfer_DGP_form")[0].reset();
                        } else {
                            $("#dgp_response_msg").addClass("alert alert-danger");
                            $("#dgp_response_msg").html(response.message);
                            setTimeout(function () {
                                $("#dgp_response_msg").fadeOut();
                            }, 10000);
                        }
                    }
                });
            }

        });

        //Transfer DGP
    $("#transfer_DGR_form").validate({
            rules: {
                wallet_address_dgr: {
                    required: true,
                },
                password_dgr: {
                    required: true,
                },
                quantity_dgr: {
                    required: true,
                    min: 1
                }
            },
            submitHandler: function (form) {
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: {
                        'quantity':$("#quantity_dgr").val(),
                        'user_wallet':$("#wallet_address_dgr").val(),
                        'token_type':'DGR',
                        'user_password':$("#password_dgr").val(),
                    },
                    dataType: 'json',
                    beforeSend: function () {
                        $("#dgr_transfer_spin").show();
                    },
                    success: function (response) {
                        $("#dgr_response_msg").fadeIn();
                        $("#dgr_transfer_spin").hide();
                        if (response.success) {
                            $("#dgr_response_msg").addClass("alert alert-success");
                            $("#dgr_response_msg").html(response.message);
                            $("#transfer_DGR_form")[0].reset();
                        } else {
                            $("#dgr_response_msg").addClass("alert alert-danger");
                            $("#dgr_response_msg").html(response.message);
                            setTimeout(function () {
                                $("#dgr_response_msg").fadeOut();
                            }, 10000);
                        }
                    }
                });
            }

        });


        $(document).on("click", ".recieveWalletBtn", function () {
            $.ajax({
                url: '<?php echo $this->Url->build(['controller' => 'Users', 'action' => 'etherWallet']); ?>',
                dataType: 'json',
                beforeSend: function () {
                    $("#wallet_loader").addClass("fa-spinner fa-spin");
                    $(".recieveWalletBtn").attr("disabled", true);
                },
                success: function (response) {
                    if (response.status) {
                        $("#wallet_loader").removeClass("fa-spinner fa-spin");
                        $("#wallet_loader").css("display", "none");
                        $(".recieveWalletBtn").css("display", "none");
                        $("#user_wallet_address").val(response.data['wallet_address']);
                        $("#user_wallet_address").css("display", "block");
                    }
                }
            });
        });


    });
</script>
<style>
.error{
    color: red !important;
}
</style>