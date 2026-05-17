<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
use Cake\Core\Configure;
?>

<div class="content-wrapper stake-main" >
    <section class="content-header">
        <h1 style="color: white;">
            Staking
        </h1>
        <ol class="breadcrumb">
            <li >
                <a href="/user" class="text-white"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active text-white">Staking</li>
        </ol>
    </section>
    <hr class="stake-hr">
    <section class="content">
    <div class="alert alert-success successClaim" style="display:none;"></div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-4 col-md-4 col-lg-4 mt-4">
                    <div class="card bg-light mb-3 stake-box" >
                        <div class="card-header text-white text-center">AUD Stake Wallet</div>
                        <div class="card-body">
                            <span class="tokensCount">
                                <span class="yellowSpan" style="text-align: left !Important;">Active Stake <span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total number of locked tokens."></span>
                                    <div class="row">
                                        <div class="col-lg-6"><i class="fixtures"><?php echo $active_tokens;?></i></div>
                                        <div class="col-lg-6"><button class="btn btn-disabled btn-sm btn-danger pull-right" disabled=""><i class="fa fa-lock"></i> Locked Tokens</button></div>
                                    </div>
                                </span>
                            </span>
                            <span class="tokensCount">
                                <span class="yellowSpan" style="text-align: left !Important;">Passive Stake <span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total number of tokens to claim."></span>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <i class="fixtures"><?php echo $passive_tokens;?></i>
                                        </div>
                                        <div class="col-lg-6">
                                            <button class="btn btn-sm btn-success pull-right" onclick="$('#claim_token_fm').toggle()">
                                                <i class="fa fa fa-hand-o-down"></i> Claim Tokens
                                            </button>
                                        </div>
                                    </div>
                                </span>
                            </span>
                            <span class="tokensCount" id="claim_token_fm" style="display:none;">
                                <span class="yellowSpan"><h5>Claim Tokens</h5></span>
                                    <div class="row">
                                        <form  class="form-inline" id="claim_tokens">
                                            <div class="col-lg-8">
                                                <input type="text" name="claim" id="claim" autofocus placeholder="-Number of tokens to Claim-" required>
                                            </div>
                                            <div class="col-lg-4 pull-right">
                                                <button class="btn btn-sm btn-primary pull-right"><i class="fa fa-check"></i> Submit</button>
                                            </div>
                                        </form>
                                    </div>

                                     <span class="yellowSpan errorClaim"></span>

                                </span>
                            </span>
                        </div>

                    </div>
                </div>
                <!-- <div class="col-sm-4 col-md-4 col-lg-4 mt-4">
                    <div class="card bg-light mb-3 stake-box" >
                        <div class="card-header text-white text-center">DGP Stake</div>
                        <div class="card-body">
                            <span class="tokensCount">
                                <span class="yellowSpan">Active Stake <span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total number of claimed tokens by you."></span>
                                    <i class="fixtures"><?php echo $this->User->getTokensInStake($Auth['id']);?></i>
                                </span>
                            </span>
                            <span class="tokensCount">
                                <span class="yellowSpan">Passive Stake <span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total number of claimed tokens by you."></span>
                                    <i class="fixtures"><?php echo $TokensToBeStake;?></i>
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4 col-md-4 col-lg-4 mt-4">
                    <div class="card bg-light mb-3 stake-box" >
                        <div class="card-header text-white text-center">DGR Stake</div>
                        <div class="card-body">
                            <span class="tokensCount">
                                <span class="yellowSpan">Active Stake <span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total number of claimed tokens by you."></span>
                                    <i class="fixtures"><?php echo $this->User->getTokensInStake($Auth['id']);?></i>
                                </span>
                            </span>
                            <span class="tokensCount">
                                <span class="yellowSpan">Passive Stake <span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total number of claimed tokens by you."></span>
                                    <i class="fixtures"><?php echo $TokensToBeStake;?></i>
                                </span>
                            </span>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>

        <div class="box stake-main">
            <div class="box-header">
                <h3 class="box-title stake-title">Staking</h3>
                <br>
                <small>
                    <i class="stake-main-text">
                        In order to start the minting you can check the coinage for any ethereum wallet.
                        In order to check the coinage enter the address of your ethereum wallet and hit the "Submit Button". Please note that the coinage must be greater than 0 in order to mint the tokens.
                    </i>
                </small>
            </div>
            <!-- /.box-header -->
            <div class="box-body">

                <?php echo $this->Flash->render() ?>

                <div class="alert alert-danger errorDanger" style="display: none;"></div>
                <div class="alert alert-success errorSuccess" style="display: none;"></div>

                <div class="alert alert-success coinage-success" role="alert" style="display: none">
                    Coinage of tokens for the wallet address : <span id="coinage-wallet"></span> is <span id="coinage-of-wallet"></span>.
                </div>

                <div class="alert alert-success mint-success" role="alert" style="display: none">
                    Your minting transaction has been generated successfully. Please check the status of the transaction at <span class="transaction-url"></span>
                    <br>
                    <span class="digi" style="display: none;">Your current DIGI balance is : <span class="digi-balance"></span></span>
                </div>

                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12" id="timer_div" style="display:none;">
                        <div class="alert stake-box">
                            <h4 style="color: white;">Time Left to Stake Again
                                <span id="timer_t"  class="text-white" style="float: right;">
                                    <div class="hr-block-green"><p style="text-align: center;">SEC</p></div>
                                    <div class="hr-block-green" ><p id="seconds" style="text-align: center;"></p></div>
                                    <div class="timer-dot">:</div>
                                    <div class="hr-block-red"><p style="text-align: center;">MIN</p></div>
                                    <div class="hr-block-red" ><p id="minutes" style="text-align: center;"></p></div>
                                    <div class="timer-dot">:</div>
                                    <div class="hr-block-blue"><p style="text-align: center;">HR</p></div>
                                    <div class="hr-block-blue" ><p id="hours" style="text-align: center;"></p></div>
                                </span>
                            </h4>

                        </div>
                    </div>
                    <!-- Mint Tokens -->
                    <div class="col-sm-12 col-md-12 col-lg-12 mt-4">
                        <div class="card bg-light mb-3 stake-box" >
                            <div class="card-header text-white">
                                Initiate Staking <i class="fa fa-refresh fa-spin mint-spinner" style="font-size:24px;float:right;display: none;"></i><span class="qIcon"><img src="/images/q_mark.png" alt=""> <span class="qtooltip">In order to start the minting you can check the coinage for any ethereum wallet. In order to check the coinage enter the address of your ethereum wallet and hit the "Submit Button".  Please note that the coinage must be greater than 0 in order to mint the tokens.</span></span>
                            </div>

                            <div class="card-body">
                                <?php if($minStakeLimit && $minStakeLimit->setting_value > 0) { ?>
                                    <div class="alert alert-info">
                                        <i class="fa fa-info-circle"></i> Minimum Stake Limit is : <strong> <?php echo $minStakeLimit->setting_value; ?></strong>
                                        <br/>
                                        <?php if($maxStakeLimit && $maxStakeLimit->setting_value > 0) { ?>

                                            <i class="fa fa-info-circle"></i> Maximum Stake Limit is : <strong> <?php echo $maxStakeLimit->setting_value; ?></strong>

                                        <?php } ?>
                                    </div>
                                <?php } ?>

                                <h5 class="card-title stake-box-text">Staking Information</h5>
                                <form id="stake">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-3 col-lg-3">
                                            <div class="form-group">
                                                <input type="text" id="type" name="type" class="form-control stake-input borInput" readonly placeholder="AUD" >
                                                <!-- <select id="duration" name="duration" class="form-control stake-input borInput">
                                                    <option value="">--Select Token Type--</option>
                                                    <option value="AUD" selected>AUD</option>
                                                    <option value="DGP">DGP</option>
                                                    <option value="DGR">DGR</option>
                                                </select> -->
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-sm-3 col-lg-3">
                                            <div class="form-group">
                                                <input type="text" id="tokens" name="tokens" class="form-control stake-input borInput" placeholder="Number of coins to be Stake" >
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-sm-3 col-lg-3">
                                            <div class="form-group">
                                                <select id="duration" name="duration" class="form-control stake-input borInput" >
                                                    <option value="">--Duration of Staking--</option>
                                                    <?php
                                                        foreach($stake_duration as $duration){
                                                    ?>
                                                        <option value="<?php echo $duration->duration;?>"><?php echo $duration->duration;?> days</option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-sm-3 col-lg-3">
                                            <div class="form-group">
                                                <button id="mint_btn" onclick="return confirm('Once you confirm you tokens will be stake for that duration. Do you Confirm Staking?');" type="submit" class="btn btn-success stake-btn" >Put on Stake</button>
                                            </div>
                                        </div>
                                    </div>


                                </form>
                                <!-- <form id="mint">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-6 col-lg-6">
                                            <div class="form-group">
                                                <select id="token" name="token" class="form-control stake-input borInput" >
                                                    <option value="">--Select Token To be Minted--</option>
                                                    <option value="AUD" selected="selected">AUD</option>
                                                    <option value="DIGI">DIGI</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-sm-6 col-lg-6">
                                            <div class="form-group">
                                                <input type="text" id="wallet-mint" name="wallet" class="form-control stake-input borInput" placeholder="Token Holder Ethereum Wallet" >
                                            </div>
                                        </div>
                                    </div>
                                    <button id="mint_btn" type="submit" class="btn btn-success stake-btn" >Mint()</button>

                                </form> -->

                            </div>
                        </div>
                    </div>
                    <!-- Mint Tokens -->

                    <!-- Check Coinage -->
                    <!-- <div class="col-sm-3 col-md-3 col-lg-3 mt-4">
                        <div class="card bg-light mb-3 stake-box" >
                            <div class="card-header text-white">Get Coin Age <i class="fa fa-refresh fa-spin coinage-spinner" style="font-size:24px;float:right;display: none;"></i></div>
                            <div class="card-body">
                                <h5 class="card-title stake-box-text">Enter Ethereum wallet</h5>
                                <form id="coinage">
                                    <div class="form-group">
                                        <input type="text" id="wallet" name="wallet" class="form-control stake-input borInput" placeholder="Token Holder Ethereum Wallet">
                                    </div>

                                    <button type="submit" class="btn btn-success stake-btn" >Submit</button>
                                </form>
                            </div>
                        </div>
                    </div> -->
                    <!-- Check coinage -->
                </div>

                <div class="coingBGimg"><img id="coin_img" src="/images/audicoin_img.jpg" alt=""></div>
            </div>
            <!-- /.box-body -->
        </div>
    </section>

</div>

<script>
    $(document).ready(function () {
        var distance = 0;
<?php if ($userMint) { ?>
            var mint_time = '<?php echo $userMint->created; ?>';
            var date = new Date(mint_time);
            var mint_time9 = (date.getTime() + (9 * 60 * 60 * 1000));
            var php_date = '<?php echo date("Y/m/d h:i:s"); ?>';
            // Get todays date and time
            var now = new Date(php_date).getTime();
            // Find the distance between now an the count down date
            var distance = mint_time9 - now;

            // Update the count down every 1 second
            var x = setInterval(function () {


                // Time calculations for days, hours, minutes and seconds
                var days = Math.floor(distance / (1000 * 60 * 60 * 24));
                var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                // Display the result in the element with id="demo"
                document.getElementById("hours").innerHTML = hours;
                document.getElementById("minutes").innerHTML = minutes;
                document.getElementById("seconds").innerHTML = seconds;
                $("#mint_btn").css("display", "none");
                $("#timer_div").css("display", "block");
                // If the count down is finished, write some text
                if (distance < 0) {
                    clearInterval(x);
                    document.getElementById("hours").innerHTML = 0;
                    document.getElementById("minutes").innerHTML = 0;
                    document.getElementById("seconds").innerHTML = 0;
                    $("#mint_btn").css("display", "block");
                    $("#timer_div").css("display", "none");
                }
                distance = distance - 1000;
            }, 1000);

<?php } ?>

        $.validator.addMethod("validateMint", function (value, element) {
            if (distance > 0) {
                return false;
            } else {
                return true;
            }
        }, "Sorry! Can't mint at this time.");


        $("#stake").validate({
            rules: {
                tokens: {
                    required: true,
                    validateMint: true
                },
                duration: {
                    required: true
                }
            },
            errorPlacement: function (error, element) {
                if (element.attr("name") == "tokens") {
                    $("#tokens").addClass("error");
                    $("input#tokens").after(error);
                }
                if (element.attr("name") == "duration") {
                    $("#duration").addClass("error");
                    $("select#token").after(error);
                }
            },

            submitHandler: function () {

                $.ajax({
                    url: '<?php echo $this->Url->build('/user/stake-tokens') ?>',
                    type: "post",
                    data: $("#stake").serialize(),
                    dataType: 'json',
                    beforeSend: function () {
                        $(".mint-spinner").show();
                        $(".digi-balance").hide();
                    },
                    success: function (response) {

                        $(".mint-spinner").hide();

                        if (response['status']) {

                            $(".errorSuccess").html(response["message"]).show();
                            $(".errorDanger").hide();

                            window.location.reload();

                         /*
                            $(".transaction-url").text('<?php //echo Configure::read('Web3.claim_txn_url') ?>/' + response['hash']);
                            $(".mint-success").show();
                            //ajax call to show the user latest DIGI balance
                            $.ajax({
                                url: '<?php //echo $this->Url->build("/user/get-wallet-balance") ?>',
                                data: {
                                    wallet: $("#wallet-mint").val(),
                                    token: 'DIGI'
                                },
                                dataType: 'json',
                                success: function (response) {
                                    $(".digi").show();
                                    $(".digi-balance").text(response['balance']);
                                    $(".digi-balance").show();

                                    setTimeout(function () {
                                        // $(".mint-success").hide();
                                    }, 3000);
                                }
                            });
                        */

                        }else {
                            $(".errorDanger").html(response["message"]).show();
                            $(".errorSuccess").hide();
                        }
                    }
                });
            }
        });

        $("#claim_tokens").validate({
            rules: {
                claim: {
                    required: true,
                    validateMint: true
                },
            },
            errorPlacement: function (error, element) {
                if (element.attr("name") == "claim") {
                    $("#claim").addClass("error");
                    $("input#tokens").after(error);
                }
            },
            submitHandler: function () {
                $.ajax({
                    url: '<?php echo $this->Url->build('/user/stake-claim') ?>',
                    type: "post",
                    data: $("#claim_tokens").serialize(),
                    dataType: 'json',
                    success: function (response) {
                        if (response['status']) {
                            setTimeout(function()
                            {
                                $(".successClaim").html(response["message"]).show();
                                $(".errorClaim").hide();
                                window.location.href = window.location.href
                            },500)

                        }else {
                            $(".errorClaim").html(response["message"]).show();
                            $(".successClaim").hide();
                        }
                    }
                });
            }
        });

        $("#mint").validate({
            rules: {
                wallet: {
                    required: true,
                    validateMint: true
                },
                token: {
                    required: true
                }
            },
            errorPlacement: function (error, element) {
                if (element.attr("name") == "wallet") {
                    $("#wallet-mint").addClass("error");
                    $("input#wallet-mint").after(error);
                }
                if (element.attr("name") == "token") {
                    $("#token").addClass("error");
                    $("select#token").after(error);
                }
            },

            submitHandler: function () {

                $.ajax({
                    url: '<?php echo $this->Url->build('/user/mint-tokens') ?>',
                    type: "post",
                    data: $("#mint").serialize(),
                    dataType: 'json',
                    beforeSend: function () {
                        $(".mint-spinner").show();
                        $(".digi-balance").hide();
                    },
                    success: function (response) {
                        $(".mint-spinner").hide();
                        if (response['status']) {
                            if (response['status']) {
                                $(".transaction-url").text('<?php echo Configure::read('Web3.claim_txn_url') ?>/' + response['hash']);
                                $(".mint-success").show();
                                //ajax call to show the user latest DIGI balance
                                $.ajax({
                                    url: '<?php echo $this->Url->build("/user/get-wallet-balance") ?>',
                                    data: {
                                        wallet: $("#wallet-mint").val(),
                                        token: 'DIGI'
                                    },
                                    dataType: 'json',
                                    success: function (response) {
                                        $(".digi").show();
                                        $(".digi-balance").text(response['balance']);
                                        $(".digi-balance").show();

                                        setTimeout(function () {
                                            // $(".mint-success").hide();
                                        }, 3000);
                                    }
                                });
                            }
                        } else {
                            $(".errorDanger").html(response["message"]).show();
                        }
                    }
                });
            }
        });

        $("#coinage").validate({
            rules: {
                wallet: {
                    required: true
                }
            },
            errorPlacement: function (error, element) {
                if (element.attr("name") == "wallet") {
                    $("#wallet").addClass("error");
                    $("input#wallet").after(error);
                }
            },
            submitHandler: function () {
                $.ajax({
                    url: '<?php echo $this->Url->build('/user/coin-age') ?>',
                    data: $("#coinage").serialize(),
                    dataType: 'json',
                    beforeSend: function () {
                        $(".coinage-spinner").show();
                    },
                    success: function (response) {
                        $(".coinage-spinner").hide();
                        if (response['status']) {
                            if (response['status']) {
                                $("#coinage-wallet").text($("#wallet").val());
                                $("#coinage-of-wallet").text(response['coinage']);
                                $(".coinage-success").show();
                                setTimeout(function () {
                                    $(".coinage-success").hide();
                                }, 3000);
                            }
                        } else {
                            $(".errorDanger").html(response["message"]).show();
                        }
                    }
                });
            }
        });

        $(document).on("change", "#token", function () {
            var select_coin = $("#token").val();
            if (select_coin == "AUD") {
                $("#coin_img").attr("src", "/images/audicoin_img.jpg");
            }
            else if(select_coin == "DIGI"){
                $("#coin_img").attr("src", "/images/digicoin_img.jpg");
            }
        });

        function showClaimForm(){

        }
    });
</script>
