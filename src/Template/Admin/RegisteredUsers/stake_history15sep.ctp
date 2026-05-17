<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
use Slince\CakePermission\Model\Entity\Role;

$id = $Auth['id'];
$role = Role::findOrCreate("admin $id");
$user_id_unique = $this->request->session()->read('user_id_unique');
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Stake History
        </h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Stake</li>
        </ol>
</section>

<section class="content">
	<div class="row">
        <div class="col-md-12">
        <div class="container box box-primary" style="margin-bottom:0px;">
            <div class="row stake-points">
                <div class="audBx col-md-3"> 
                    <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>" data-toggle="tooltip" title="This is the amount you have on stake."><img src="/images/stake/aud-icon.png" alt=""> </a>
                    <?php if($token_type == 'aud') { ?>
                        <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>">
                        <span style = "color:green">AUD History <span>
                        </a>
                    <?php }  else { ?>
                        <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>">
                        <span>AUD History <span>
                        </a>
                    <?php } ?>
                </div>
                  
                <div class="dgpBx col-md-3">
                    <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>?token=aude" data-toggle="tooltip" title="This is the amount you have on stake."><img src="/images/stake/dgp-icon.png" alt=""></a>

                    <?php if($token_type == 'aude') { ?>
                        <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>?token=aude">
                            <span style = "color:green">AUDE History <span>
                            </a>
                    <?php } else { ?>
                        <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>?token=aude">
                        <span>AUDE History <span></a>
                    <?php  } ?>

                </div>

                <div class="dgrBx col-md-3">
                    <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>?token=audb" data-toggle="tooltip" title="This is the amount you have on stake."><img src="/images/stake/dgr-icon.png" alt=""></a>
                    <?php if($token_type == 'audb') { ?>
                        <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>?token=audb">
                        <span style = "color:green">AUDB History <span>
                        </a>
                    <?php } else { ?>
                        <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>?token=audb">
                        <span>AUDB History <span>
                        </a>
                    <?php  } ?>
                </div>
            </div>
		<div class="container stakeHeight">
		<div class="row">
			<div class="col-md-12">
				<span>
					Passive Wallet: 
					<?php if($token_type == 'aud') { 
						echo $passive_tokens; 
					} ?>
					<?php if($token_type == 'audb') { 
						echo $passive_tokens_audb; 
					} ?>
					<?php if($token_type == 'aude') { 
						echo $passive_tokens_aude; 
					} ?>
					Purchased Token: <?php echo $purchased_token; ?>
				</span>
			</div>
			<div class="col-md-12">
				<span>
					Staking Wallet: $<?php if($token_type == 'aud') { ?> <?=round($active_tokens/100,2) ?> <?php } ?>
					<?php if($token_type == 'aude') { ?> <?=round($active_tokens_aude/100,2) ?> <?php } ?>
					<?php if($token_type == 'audb') { ?> <?=round($active_tokens_audb/100,2) ?> <?php } ?>
				</span>
			</div>
			<div class="col-md-12">
				<span>
				Approved Airdrop Tokens: <?php if($token_type == 'aud') { ?> <?='0' ?> <?php } ?>
					<?php if($token_type == 'aude') { ?> <?=$airdrop_token_approved?> <?php } ?>
					<?php if($token_type == 'audb') { ?> <?='0' ?> <?php } ?>
				</span>
			</div>
		
		</div>
        </div><br/>
		<div class="box-footer">
		<a href = "/admin/users"><button type ="button" class ="btn btn-primary btn-lg float-right backBtn">Back</button></a>
		</div>
       
		
        </div>
        </div>
        </div>
        
    </section>
    <section class="content">
        <div class="box-body stakeBx">
        <span class="float-right">
					 <a href="/admin/users/stake-history-archive/<?php echo $user_id_unique_id; ?>" class="btn btn-success">Stake History</a> 
					</span>
            <div class="stakeTable">
                <table width="100%" cellpadding="0" cellspacing="0" border="0" id="list">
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
                        <th>Action</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </section>
    <div class="modal fade" id="assign" role="dialog">
        <div class="modal-dialog" style="max-width: 500px;">

            <!-- Modal content-->
            <div class="modal-content" >
                <div class="modal-header" style="background-color: #00c0ef;color: #fff;">
                    <h4 class="modal-title ref-report-action">Stake Update</h4>
                </div>
                <div class="modal-body">
                <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">Amount Staked ($)</label>
                <input type="text" class="form-control" id="amount-staked" placeholder="Amount Staked">
                </div>

                <!-- <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">Maturity Value</label>
                <input type="text" class="form-control" id="maturity-value" placeholder="Maturity Value">
                </div> -->
                <input type="hidden" name="user_id" id="user-id" value=""> 

                <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">Maturity Interest($)</label>
                <input type="text" class="form-control" id="maturity-interest" placeholder="Maturity Interest">
                </div>
                <div class="mb-3 custom-control custom-checkbox" style="display:none;">
          <input
            type="checkbox"
            class="custom-control-input"
            id="change-status"
          />
          <label class="custom-control-label" for="change-status">Completed</label
          >
        </div>

                    
                    <input type="hidden" name="index" id="data-index-token">
                    <input type="hidden" name="key" id="data-key-token">
                    <button type="button" class="btn btn-success" id="assign-btn">Submit</button>

                </div>
                <div class="modal-footer" style="background-color: #00c0ef;color: #fff;">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                </div>
            </div>

        </div>
    </div>


</div>
<style>
	.stake-points{background: #dee2e6;margin-bottom:10px;padding:6px 0px;}
    #list_info{ color: #000;}
    #list_lengtah{ color: #fff;}
	
</style>
<script type="text/javascript">
    $('.back').on('click',function(){
        localStorage.setItem("search_user", "search_user");
        window.location.href  = "/admin/users";
    });
    $(document).ready(function(){
        $(document).on("click",".edit-token",function () {
            var key = $(this).attr("data-key");
            var id = $(this).attr("data-index");
            var dataToken = $(this).attr("data-token");
            var dataMaturity = $(this).attr("data-maturity");
            var currentDate = $(this).attr("data-current-date");
            var maturityDate = $(this).attr("data-maturity-date");
            var maturityStatus = $(this).attr("data-maturity-status");
           // $(".custom-checkbox").css('display','none');
            var checkStatus=1;
          //  $("#change-status").val(1);
            //alert(maturityStatus)
            
            if(currentDate>maturityDate){ //alert('hello');
                $(".custom-checkbox").css('display','block');
                if(maturityStatus=='false'){
                //$('#change-status').attr('checked',true);
                $("#change-status").val('0');
                $(".custom-checkbox").css('display','none');
            }
            }
           var finalMatru = dataMaturity;
            if(dataMaturity=='undefined' || dataMaturity==0)
            {
                finalMatru=0;
            }
            $("#maturity-interest").val(finalMatru);

            $("#amount-staked").val(dataToken);
            
            $("#user-id").val(id);
            //$("#data-key-token").val(key);
            //$("#data-index-token").val(id);
            $("#assign").modal();

        });

        $(document).on("click",".del-token1",function () {
            var key = $(this).attr("data-key");
            var id = $(this).attr("data-index");
            var result = confirm("Do you want to delete?");
            if (result) {
                $.ajax({
                url: "<?php echo $this->Url->build(['controller' => 'RegisteredUsers', 'action' => 'stakeHistoryLoadDelete']); ?>",
                cache: false,
                success: function(html){
                    $("#results").append(html);
                }
                });
            }
                        //$("#data-key-token").val(key);
            //$("#data-index-token").val(id);
           // $("#assign").modal();

        });

        $(document).on("click",".del-token",function () {

            var checkedArray = $(this).attr("data-index");
        if(checkedArray.length > 0 ){
    bootbox.confirm({
        title: "Delete Stake?",
        message: "Do you want to delete? This cannot be undone.",
        buttons: {
            cancel: {
                label: '<i class="fa fa-times"></i> Cancel'
            },
            confirm: {
                label: '<i class="fa fa-check"></i> Confirm'
            }
        },
        callback: function (result) {
            if (result) {
                $.ajax({
                    type: "POST",
                    url: '<?php echo $this->Url->build(['controller' => 'RegisteredUsers', 'action' => 'stakeHistoryLoadDelete']); ?>',
                    data: {
                        ids: checkedArray
                    },
                    dataType:'json',
                    success: function (response) {
                        console.log(response);
                        if (response.status) {
                            alert('Stake has been deleted successfully!');
                            location.reload();

                            // var flash = "<div class='alert alert-success alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>User deleted successfully</div>";
                            // $("#flash_msg").html(flash);
                            // $("#flash_msg").fadeIn();
                            // setTimeout(function () {
                            //     $("#flash_msg").fadeOut();
                            // }, 5000);
                        } else {
                           // alert('Token has been deleted successfully! not delted');
                            // var flash = "<div class='alert alert-danger alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>User deleted successfully</div>";
                            // $("#flash_msg").html(flash);
                            // $("#flash_msg").fadeIn();
                            // setTimeout(function () {
                            //     $("#flash_msg").fadeOut();
                            // }, 5000);
                            // location.reload();
                        }
                      //  t.draw();
                    }
                })
            }
        }
    });
}else{
    alert("Please select checkbox to delete users.");
}
});

            $('#change-status').click(function() {
                if($("#change-status").prop('checked') == true){
                    $('#change-status').val(0);
                }else{
                    $('#change-status').val(1);
                }
                
            });

        $(document).on("click","#assign-btn",function () {
           // var key = $("#data-key-token").val();
            var id = $("#user-id").val();
           // var token = $("#data-token").val();
           var amountStaked = $("#amount-staked").val();
           var maturityInterest = $("#maturity-interest").val();
           var checkedStatus = $("#change-status").val();

           
           // var regex = /^[0-9]+$/;

            $.ajax({
                url : '<?php echo $this->Url->build(['controller' => 'RegisteredUsers', 'action' => 'stakeTokenUpdate']); ?>',
                method : "POST",
                data : {
                    data_id : id,
                    amountStaked : amountStaked,
                    maturityInterest : maturityInterest,
                    status:checkedStatus,
                },
                success:function (response) {
                    if(response){
                        alert("Successfully update token.");
                        location.reload();
                    }else{
                        alert("Sorry! Something went wrong. Please try again.");
                    }
                    console.log(response);
                }
            });

        });


        
    })

   

</script>
<script>
    $(function () {

        var token = 'aud';
        var tokenvalue;
        var tokenMaturity;
        if('<?php echo $_GET['token']; ?>' == 'aude')
            token = 'aude';
        if('<?php echo $_GET['token']; ?>' == 'audb')
            token = 'audb';

        $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: false,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'RegisteredUsers', 'action' => 'stakeHistoryLoad']); ?>?token="+token,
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
                    "data" : "tokens",
                    sortable : true,
                    render: function (data, type, row, meta) {
                        tokenvalue=parseFloat(row['tokens']).toFixed(2)*0.01;
                        return parseFloat(row['tokens']).toFixed(2)*0.01;
                    },
                },
                {
                    "data" : "duration"
                },
                {
                    "data" : "mature_date",sortable: false
                },
                {
                    "data" : "current_value",sortable: false,
                    render: function (data, type, row, meta) {
                        var data = "";
                        if(row['status'] != '0')
                            data =  parseFloat(row['current_value']).toFixed(2)*0.01;
                        else
                            data =  parseFloat(row['tokens']+row['mature_intrest']).toFixed(2)*0.01;
                        return '$'+data.toFixed(2);
                    }
                },
                {
                    "data" : "total_value",sortable: false,
                    render: function (data, type, row, meta) {
                        var data = "";
                        if(row['total_value'] != '-') {
                            data = parseFloat(row['total_value']).toFixed(2) * 0.01;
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
                            data = parseFloat(row['mature_intrest']).toFixed(2) * 0.01;
                             tokenMaturity=data.toFixed(2);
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
                },
                {
                    "data" : "action",
                    sortable: false,
                    render: function (data, type, row, meta) {
                        status = '<td><a href="javascript:void(0)" data-current-date="<?php echo date('m-d-Y') ?>" data-maturity-date="'+row['mature_date']+'" data-maturity-status="'+row['status']+'" data-maturity="'+tokenMaturity+'" data-token="'+tokenvalue+'" id="edit_'+row['id']+'" class="status-change edit-token" data-index="'+row['id']+'" data-key="reddit" data-status="approve"> Edit </a>|<a href="javascript:void(0)" id="del_'+row['id']+'" class="status-change del-token" data-index="'+row['id']+'" data-key="reddit" data-status="reject">Delete <a></td>';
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

    <!-- Modal for referal details and action-->

</div>

