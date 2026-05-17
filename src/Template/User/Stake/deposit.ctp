<style>
    .stakeTable table{
        width: 100%;
    }
    .error{
        color: red !important;
    }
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
            <li class="active text-white">Deposit</li>
        </ol>
    </section>
    <section class="content">
        <div class="box-body stakeBx">
            <div class="alert alert-danger errorDanger" style="display: none;"></div>
            <div class="alert alert-success errorSuccess" style="display: none;"></div>


            <div class="clearfix"></div>
            <div class="sendWalletForm" style="margin-bottom: 50px;">
                <?php echo $this->Form->create("transfer_AUD_form", ['url' => '/user/stake-transfer', "id" => "transfer_AUD_form"]);

                use Cake\Core\Configure; ?>
                <div class="form-group">
                    <label class="control-label">To address</label>
                    <input name="wallet_address_aud" class="form-control" placeholder="Wallet Address" type="text" disabled="disabled" id="wallet_address_aud" value="<?=Configure::read('Wallet.Address'); ?>">
                </div>
                <div class="form-group">
                    <label class="control-label">Quantity in AUD</label>
                    <input name="quantity_aud" class="form-control" placeholder="Quantity in AUD" type="number" id="quantity_aud">

                </div>
                <div class="form-group">
                    <label class="control-label">Private Key</label>
                    <input name="private_key" class="form-control" placeholder="Enter your private key" type="text" id="private_key">
                </div>
                <div class="form-group">
                    <label class="control-label">Password</label>
                    <input name="password_aud" class="form-control" placeholder="Enter your password" type="password" id="password_aud">
                </div>

                <button type="submit" class="btn btn-primary send-bitcoin-submit">Submit</button>
                <i class="fa fa-spinner fa-spin" id="aud_transfer_spin" style="display: none;"></i>
                </form>
                <div id="aud_response_msg"></div>

            </div>


            <div class="intackingHd clearfix">Staking Deposits
                <span>Show Entries
                	<select name="listmenu" class="filter">
                    	<option>10</option>
                    </select>
                </span>
            </div>
            <div class="stakeTable">
                <table cellpadding="0" cellspacing="0" border="0" id="list">
                    <thead>
                    <tr>
                        <th>S.No.</th>
                        <th>Transaction Date</th>
                        <th>Transaction Type</th>
                        <th>Tokens</th>

                        <th>Status</th>
                    </tr>
                    </thead>

                </table>
            </div>



        </div>
    </section>
</div>
<script>
    /*$(function () {
        $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: false,
            processing: true,
            serverSide: true,
            ajax: "<?php //echo $this->Url->build(['controller' => 'Stake', 'action' => 'historyLoad']); ?>",
            fnDrawCallback: function (settings) {

                if (settings.fnRecordsDisplay() == 0) {
                    const api = new $.fn.dataTable.Api(settings);
                    const pageCount = api.page.info().pages;

                    const wrapper = $('#' + settings.sTableId).closest('.dataTables_wrapper');
                    const pagination = wrapper.find('.dataTables_paginate');
                    const info = wrapper.find('.dataTables_info');
                    const length = wrapper.find('.dataTables_length');

                    pagination.toggle(pageCount > 0);
                    info.toggle(pageCount > 0);
                    length.toggle(pageCount > 0);

                }
            }
        });

    });*/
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
    $.validator.addMethod("validateMint", function (value, element) {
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

    $("#transfer_AUD_form").validate({
        rules: {
            "quantity_aud" : {
                required: true,
                 number: true
            },
            "private_key" : {
                required: true
            },
            "password_aud" : {
                required: true
            }
        },
        submitHandler: function () {
            $(".mint-spinner").show();
            $.ajax({
                url: '<?php echo $this->Url->build(['controller' => 'Stake','action' => 'coinTransferToAdminForStake']); ?>',
                type: "post",
                data: $("#transfer_AUD_form").serialize(),
                dataType: 'json',
                beforeSend: function () {
                    $(".mint-spinner").show();
                    //$(".digi-balance").hide();
                },
                success: function (response) {
                    console.log(response);
                    console.log("==> ",response.status);
                    $(".mint-spinner").hide();

                    if (response.status) {

                        $(".errorSuccess").html(response["message"]).show();
                        $(".errorDanger").hide();

                    } else {
                        $(".errorDanger").html(response["message"]).show();
                        $(".errorSuccess").hide();
                    }
                }
            });
        }
    });

</script>
