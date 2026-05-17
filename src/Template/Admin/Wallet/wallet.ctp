<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
use Cake\Core\Configure;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            My wallet
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="/admin"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">My wallet</li>
        </ol>
    </section>
    <section class="content">
        <div class="card">
            <div class="card-header">
                <div class="alert alert-primary" role="alert">
                    Address:- <strong><?php echo Configure::read('Wallet.Address'); ?></strong>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="card-body" style="min-height: 500px;">
                <div class="row">
                    <div class="col-sm-4 text-center">
                        <label><b> AUD Balance: </b></label>
                        <h5><span id="aud_balance"></span></h5>
                        <button class="btn btn-info btn-sm" id="get_aud_balance">Get balance</button><span id="aud_balance"></span>
                        <i class="fa fa-spinner fa-spin" id="aud_spin" style="display: none;"></i>
                    </div>
                    <div class="col-sm-4 text-center">
                        <label><b>DGP Balance:</b></label>
                        <h5><span id="digi_balance"></span></h5>
                        <button class="btn btn-info btn-sm" id="get_digi_balance">Get balance</button>
                        <i class="fa fa-spinner fa-spin" id="digi_spin" style="display: none;"></i>
                    </div>
                    <div class="col-sm-4 text-center">
                        <label><b>DGR Balance:</b></label>
                        <h5><span id="dgr_balance"></span></h5>
                        <button class="btn btn-info btn-sm" id="get_dgr_balance">Get balance</button>
                        <i class="fa fa-spinner fa-spin" id="dgr_spin" style="display: none;"></i>
                    </div>
                </div>
                <div class="clearfix" style="margin-top: 30px;"></div>
                <div class="row">
                  
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <h1 class="card-title">Transfer Token</h1>
                            </div>
                            <div class="card-body">
<div class="row">
<div class="col-md-4">
                                <div class="form-group">
                                    <label for="user_wallet">Select User</label>
                                    <input type="text" class="form-control" id="user_search_wallet" placeholder="User Name" name="user_search_wallet">
                                    <div id="user_search_wallet_div"></div>
                                </div>
                                <?php echo $this->Form->create("transfer_form", ['url' => '/admin/wallet-transfer', "id" => "wallet_transfer_form"]); ?>
								</div>
								<div class="col-md-4">
                                <div class="form-group">
                                    <label for="user_wallet">User Wallet Address</label>
                                    <input type="text" class="form-control" id="user_wallet" placeholder="User Wallet Address" name="user_wallet">
                                </div>
								</div>
								<div class="col-md-4">
                                <div class="form-group">
                                    <label for="exampleFormControlSelect1">Select Type</label>
                                    <select class="form-control" id="token_type" name="token_type">
                                        <option value="">--Select type--</option>
                                        <option value="AUD">AUD</option>
                                        <option value="DGP">DGP</option>
                                        <option value="DGR">DGR</option>
                                    </select>
                                </div>
								</div>
								<div class="col-md-4">
                                 <div class="form-group">
                                    <label for="quantity">Amount pay by user (In USD)</label>
                                    <input type="number" class="form-control" id="amount_usd" placeholder="Amount (In USD)" name="amount_usd">
                                </div>
								</div>
								<div class="col-md-4">
                                <div class="form-group">
                                    <label for="quantity">Tokens</label>
                                    <input type="number" class="form-control" id="quantity" placeholder="Quantity" name="quantity">
                                </div>
								</div>
								<div class="col-md-4">
                                <div class="form-group">
                                    <label for="admin_password">Password</label>
                                    <input type="password" class="form-control" id="admin_password" placeholder="Password" name="admin_password">
                                </div>
								</div>
								<div class="col-md-4">
                                <div class="form-group">
                                    <?= $this->Recaptcha->display(); ?>
                                </div>
								</div>
								<div class="col-md-4">
                                <div class="form-group">
                                    <input type="submit" value="Transfer" class="btn btn-success"><i class="fa fa-spinner fa-spin" id="transfer_spin" style="display: none;"></i>
                                </div>
								</div>
								</div>
                                </form>
                                <div id="response_msg"></div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
        </div>
    </section>
</div>

<script>
    $(document).ready(function () {
        $(document).on('change keyup', '#amount_usd', function(){
            var amount = parseFloat($('#amount_usd').val());
            if(amount > 0){
                var total_token = parseFloat(amount/0.01);
                $("#quantity").val(total_token);
            }
        });


        $("#wallet_transfer_form").validate({
            rules: {
                user_wallet: {
                    required: true,
                },
                token_type: {
                    required: true,
                },
                admin_password: {
                    required: true,
                },
                amount_usd: {
                  required: true,
                },
                quantity: {
                    required: true,
                    min: 1
                }
            },
            submitHandler: function (form) {
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    dataType: 'json',
                    beforeSend: function () {
                        $("#transfer_spin").show();
                    },
                    success: function (response) {
                        $("#response_msg").fadeIn();
                        $("#transfer_spin").hide();
                        if (response.success) {
                            $("#response_msg").addClass("alert alert-success");
                            $("#response_msg").html(response.message);
                            $("#wallet_transfer_form")[0].reset();

                        } else {
                            $("#response_msg").addClass("alert alert-danger");
                            $("#response_msg").html(response.message);
                            setTimeout(function () {
                                $("#response_msg").fadeOut();
                            }, 10000);
                        }
                    }
                });
            }

        });

        $(document).on("click", "#get_aud_balance", function () {
            $.ajax({
                url: '<?php echo $this->Url->build(["controller" => "Wallet", "action" => "fetchAudBalance"]) ?>',
                type: 'POST',
                dataType: 'json',
                beforeSend: function () {
                    $("#aud_spin").show();
                },
                success: function (response) {
                    $("#aud_spin").hide();
                    if (response.success) {
                        $("#get_aud_balance").hide();
                        $("#aud_balance").html(response.balance);
                    } else {
                        $("#aud_balance").html(response.balance);
                    }
                }
            });
        });

        $(document).on("click", "#get_digi_balance", function () {
            $.ajax({
                url: '<?php echo $this->Url->build(["controller" => "Wallet", "action" => "fetchDigiBalance"]) ?>',
                type: 'POST',
                dataType: 'json',
                beforeSend: function () {
                    $("#digi_spin").show();
                },
                success: function (response) {
                    $("#digi_spin").hide();
                    if (response.success) {
                        $("#get_digi_balance").hide();
                        $("#digi_balance").html(response.balance);
                    } else {
                        $("#digi_balance").html(response.balance);
                    }
                }
            });
        });

        $(document).on("click", "#get_dgr_balance", function () {
            $.ajax({
                url: '<?php echo $this->Url->build(["controller" => "Wallet", "action" => "fetchDgrBalance"]) ?>',
                type: 'POST',
                dataType: 'json',
                beforeSend: function () {
                    $("#dgr_spin").show();
                },
                success: function (response) {
                    $("#dgr_spin").hide();
                    if (response.success) {
                        $("#get_dgr_balance").hide();
                        $("#dgr_balance").html(response.balance);
                    } else {
                        $("#dgr_balance").html(response.balance);
                    }
                }
            });
        });

        $(document).on("keyup", "#user_search_wallet", function () {
            var keyword = $("#user_search_wallet").val();
            $.ajax({
                url: '<?php echo $this->Url->build(["controller" => "Wallet", "action" => "userSearch"]) ?>',
                type: 'POST',
                data: {keyword: keyword},
                success: function (response) {
                    $(".user_search_dropdown").show();

                    $("#user_search_wallet_div").html(response);
                    console.log(response);
                    return false;
                }
            });
        });

        $(document).on("click", ".user_search_fill", function () {
            var clicke_val = $(this).attr("usrname");
            var clicke_wallet_val = $(this).attr("wallet");
            if (clicke_wallet_val) {
                $("#user_search_wallet").val(clicke_val);
                $("#user_wallet").val(clicke_wallet_val);
                $(".user_search_dropdown").hide();
            } else {
                alert("Wallet address not found.");
            }
        });
    });

</script>
