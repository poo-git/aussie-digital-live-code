<style>
    .stake-points{width: 100%; }
	.user-stakeTable .table tr td{color:#fff;}
</style>
<div class="content-wrapper stake-main" >
    <section class="content-header stakeHdr clearfix">
        <h1 style="color: white;">
            Staking
        </h1>

        <ol class="breadcrumb">
            <li>
                <a href="/user" class="text-white"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active text-white">Staking</li>
        </ol>
    </section>
    <section class="content">
    <div class="row">
                <div class="headingMid stake-points">
                    <span>History on Stake:</span>
					<div class="audBx">
                        <a href="<?php echo $this->Url->build('/user/stake-history-new') ?>" data-toggle="tooltip" title="This is the amount you have on stake."><img src="/images/stake/aud-icon.png" alt=""> </a>
                        <?php if($token_type == 'aud') { ?>
                            <a href="<?php echo $this->Url->build('/user/stake-history-new') ?>">
                            <span class ="audfirst" style="color:green">AUD History <span>
                            </a>
                        <?php }  else { ?>
                            <a href="<?php echo $this->Url->build('/user/stake-history-new') ?>">
                            <span>AUD History <span>
                            </a>
                        <?php } ?>
                    </div>
                  
                    <div class="audBx dgpBx">
                        <a href="<?php echo $this->Url->build('/user/stake-history-new') ?>?token=aude" data-toggle="tooltip" title="This is the amount you have on stake."><img src="/images/stake/dgp-icon.png" alt=""></a>

                        <?php if($token_type == 'aude') { ?>
                            <a href="<?php echo $this->Url->build('/user/stake-history-new') ?>?token=aude">
                                <span class="audfirst" style="color:green">AUDE History <span>
                                </a>
                        <?php } else { ?>
                            <a href="<?php echo $this->Url->build('/user/stake-history-new') ?>?token=aude">
                            <span>AUDE History <span></a>
                        <?php  } ?>

                    </div>

                    <div class="audBx dgrBx">
                        <a href="<?php echo $this->Url->build('/user/stake-history-new') ?>?token=audb" data-toggle="tooltip" title="This is the amount you have on stake."><img src="/images/stake/dgr-icon.png" alt=""></a>
                        <?php if($token_type == 'audb') { ?>
                            <a href="<?php echo $this->Url->build('/user/stake-history-new') ?>?token=audb">
                            <span class="audfirst" style="color:green">AUDB History <span>
                            </a>
                        <?php } else { ?>
                            <a href="<?php echo $this->Url->build('/user/stake-history-new') ?>?token=audb">
                            <span>AUDB History <span>
                            </a>
                        <?php  } ?>
                    </div>
                    </div>
                    </div>
        <div class="alert alert-success successClaim" style="display:none;"></div>
        <div class="box-body stakeBx">
            <div class="balanceList audBoxWrap">
                <ul class="clearfix">
                    <li>
                        <div class="balancehd"><img src="/images/stake/aud-icon.png"> &nbsp; <?php echo strtoupper($token_type) ?></div>
                        <div class="accountBalanceBx">
                            <div class="balanceAmount">
                                <!--<label>AUD Account Balance</label>-->
                                <?php $per = $token_type.'_amount'; ?>
                                <label><?php echo strtoupper($token_type) ?> Account Balance</label>
                                <?php if($token_type == 'aud') { ?>
                                <span><?=round($aud_tokens,2) ?> / $<?=round($aud_tokens*$data->$per,2) ?></span>
                                <?php } elseif($token_type == 'aude') { ?>
                                <span><?=round($aude_tokens,2) ?> / $<?=round($aude_tokens*$data->$per,2) ?></span>
                                <?php } else { ?>
                                <span><?=round($audb_tokens,2) ?> / $<?=round($audb_tokens*$data->$per,2) ?></span>
                                <?php } ?>
                            </div>
                            <div class="tokenBx">
                                <!-- <label>This token can be put on stake or claimed</label> -->
                                <label>These token can be put on stake</label>
                                <?php if($token_type == 'aud') { ?>
                                    <a href = "stake-new" style="display: flex; justify-content: center;"><button type="submit" name="button" class="claimBtn rgt">Stake Tokens</button></a>
                                <?php } else { ?>
                                    <a href = "stake-new?token=<?php echo $token_type ?>" style="display: flex; justify-content: center;"><button type="submit" name="button" class="claimBtn rgt">Stake Tokens</button></a>
                                <?php } ?>
                                <!--<a href = "stake-new" style="display: flex; justify-content: center;"><button type="submit" name="button" class="claimBtn rgt">Stake Tokens</button></a>-->
                                <!--<span class="clearfix " style="margin: 10px;">
                                    <form  class="form-inline" id="claim_tokens">
                                        <input type="text" class="claimInp lft" name="claim" id="claim" placeholder="Tokens">
                                        &nbsp;
                                        &nbsp;<button type="button" name="button" class="claimBtn rgt" onclick="alert('This feature is disabled.');"><img src="/images/stake/claim-icon.png" alt=""> Claim Tokens</button>
                                    </form>
                                </span>-->
                                <span class="yellowSpan errorClaim" style="color:red;"></span>
                            </div>

                        </div>
                    </li>
                </ul>
            </div>
            <div class="alert alert-success errorSuccess" style="display: none;"></div>
            <div class="intackingHd clearfix">Staking History

            </div>
            <div class="user-stakeTable">
			<div class="my-tables clearfix">
                <table id="list" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No.</th>
                        <th>Start Date</th>
                        <th>Amount Staked</th>
                        <th>Duration</th>
                        <th>Maturity Date</th>
                        <th>Current Value</th>
                        <th>Maturity Value</th>
                        <th>Maturity Interest</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                </table>
            </div>
            </div>
        </div>
    </section>
</div>
<style>
    #list_info{
        color: #fff;
    }
    #list_length{
        color: #fff;
    }
</style>
<script>
    $(function () {
            var token = 'aud';
            var token_amount = '<?php echo $data->aud_amount; ?>';
        if('<?php echo $_GET['token']; ?>' == 'aude'){

            token = 'aude';
            var token_amount = '<?php echo $data->aude_amount; ?>';

        }
            
        if('<?php echo $_GET['token']; ?>' == 'audb'){

            token = 'audb';
            var token_amount = '<?php echo $data->audb_amount; ?>';

        }


        $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: false,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'Stake', 'action' => 'historyLoadNew']); ?>?token="+token,
            "columns": [
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    "data" : "created_date",
                    sortable:true
                },
                {
                    "data" : "tokens_in_dollar",
                    sortable : true,
                    render: function (data, type, row, meta) {
                        //return '$'+parseFloat(row['tokens']).toFixed(2)*token_amount;
                        return '$'+parseFloat(row['tokens_in_dollar']).toFixed(2);
                    }
                },
                {
                    "data" : "duration"
                },
                {
                    "data" : "mature_date",sortable: false
                },
                {

                    "data" : "current_val",sortable: false,
                    render: function (data, type, row, meta) {
                        var data = "";
                        if(row['status'] != '0')
                            data =  parseFloat(row['current_val']+row['tokens_in_dollar']).toFixed(2);
                        else
                            data =  parseFloat(row['tokens_in_dollar']+row['mature_intrest']*.01).toFixed(2);
                        return '$'+data;
                    }
                    
                },
                {
                    "data" : "total_value",sortable: false,
                    render: function (data, type, row, meta) {
                        var data = "";
                        if(row['total_value'] != '-') {
                            data = parseFloat(row['total_value']).toFixed(2) *token_amount;
                            return '$' + data.toFixed(2);
                        }
                        return row['total_value'];
                    }
                },
                {
                    "data" : "mature_intrest",sortable: false,
                    render: function (data, type, row, meta) {
                        var data = "";
                        if(row['total_value'] != '-') {
                            data = parseFloat(row['mature_intrest']).toFixed(2) *token_amount;
                            return '$' + data.toFixed(2);
                        }
                        return row['total_value'];
                    }
                },
                {
                    "data" : "status",
                    sortable: false,
                    render: function (data, type, row, meta) {
                        var status = "";
                        if (row['status']) {
                            status = "<span class='runningBtn'>Running...</span>";
                        } else {
                            status = "<span class='completeBtn'>Completed</span>";
                        }
                        return status;
                    }
                }
            ]
        });

    });
</script>

<script>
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
    /*$.validator.addMethod("validateMint", function (value, element) {
        if (distance > 0) {
            return false;
        } else {
            return true;
        }
    }, "Sorry! Can't mint at this time.");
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
                url: '<?php //echo $this->Url->build('/user/stake-claim') ?>',
                type: "post",
                data: $("#claim_tokens").serialize(),
                dataType: 'json',
                success: function (response) {
                    if (response['status']) {
                        setTimeout(function()
                        {
                            $(".successClaim").html(response["message"]).show();
                            $(".errorClaim").hide();
                            //window.location.href = window.location.href
                        },500)

                    }else {
                        $(".errorClaim").html(response["message"]).show();
                        $(".successClaim").hide();
                    }
                }
            });
        }
    });*/

</script>
