<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
use Slince\CakePermission\Model\Entity\Role;

$id = $Auth['id'];
$role = Role::findOrCreate("admin $id");
$user_id_unique = $this->request->session()->read('user_id_unique');
?>

<style>

	
  
.stake-points{background: #222838;margin-bottom:10px;padding:6px 0px; width:100%}
    #list_info{ color: #000;}
    #list_lengtah{ color: #fff;}
	.stake-points .audBx a span{position: relative;top: 5px;}
@media screen and (max-width: 768px){
.headingMid span { display: block;text-align: center; margin: 0 auto;}
.headingMid .audBx .audfirst { width: 150px;}
.audBx { margin-bottom: 15px;}
.headingMid .audBx .audfirst { margin-top: 2px;}
.stake-points .audBx a span { position: relative; top: 2px;}
.box-footer {padding: 10px 5px 0px 15px;  margin-bottom: 15px;
    margin-top: 20px;  border-top: 1px solid #f4f4f4;}
	}
</style>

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
        <div class="box-body stakeBx" style="margin-bottom:0px;">
		<div class="headingMid stake-points">
            <div class="row">
                <div class="audBx col-md-3"> 
                    <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>" data-toggle="tooltip" title="This is the amount you have on stake."><img src="/images/stake/aud-icon.png" alt=""> </a>
                    <?php if($token_type == 'aud') { ?>
                        <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>">
                        <span class="audfirst" style="color:green">AUD History <span>
                        </a>
                    <?php }  else { ?>
                        <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>">
                        <span>AUD History <span>
                        </a>
                    <?php } ?>
                </div>
                  
                <div class="audBx dgpBx col-md-3">
                    <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>?token=aude" data-toggle="tooltip" title="This is the amount you have on stake."><img src="/images/stake/dgp-icon.png" alt=""></a>

                    <?php if($token_type == 'aude') { ?>
                        <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>?token=aude">
                            <span class="audfirst" style="color:green">AUDE History <span>
                            </a>
                    <?php } else { ?>
                        <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>?token=aude">
                        <span>AUDE History <span></a>
                    <?php  } ?>

                </div>

                <div class="audBx dgrBx col-md-3">
                    <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>?token=audb" data-toggle="tooltip" title="This is the amount you have on stake."><img src="/images/stake/dgr-icon.png" alt=""></a>
                    <?php if($token_type == 'audb') { ?>
                        <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>?token=audb">
                        <span class="audfirst" style="color:green">AUDB History <span>
                        </a>
                    <?php } else { ?>
                        <a href="<?php echo $this->Url->build('/admin/users/stake-history/').$user_id_unique ?>?token=audb">
                        <span>AUDB History <span>
                        </a>
                    <?php  } ?>
                </div>
            </div>
            </div>
	<div class="box-footer">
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
                    
					Staking Wallet: $<?php if($token_type == 'aud') { ?> <?=round($active_tokens*$data->aud_amount,2) ?> <?php } ?>
					<?php if($token_type == 'aude') { ?> <?=round($active_tokens_aude*$data->aude_amount,2) ?> <?php } ?>
					<?php if($token_type == 'audb') { ?> <?=round($active_tokens_audb*$data->audb_amount,2) ?> <?php } ?>
				</span>
			</div>
			<div class="col-md-12">
				<span>
               

				 <?php if($token_type == 'aud') { echo 'Airdrop Tokens :';  ?> <?='0' ?> <?php } ?>
					<?php if($token_type == 'aude') { echo 'Approved AUDE Airdrop Tokens: '; ?>  <?=$airdrop_token_approved_aude?> <?php } ?>
					<?php if($token_type == 'audb') { echo 'Approved AUDB Airdrop Tokens: '; ?> <?=$airdrop_token_approved ?> <?php } ?>
				</span>
			</div>
			<div class="col-md-12">
			<div class="box-footer" style="margin-top:12px;">
		<a href = "/admin/users"><button type ="button" class ="btn btn-primary btn-lg float-right backBtn">Back</button></a>
		</div>
			</div>
		</div>
        </div>
		
        </div>
        </div>
        </div>
        </div>
        
		
		
        <div class="box-body boxpd">
		<div class="stakHistory">
		<div class="row">
		<div class="col-md-12">
		<span class="float-right sthistory" style="top: 28px;">
		 <a href="/admin/users/stake-history-archive/<?php echo $user_id_unique_id; ?>" class="btn btn-success">Stake History</a> 
		</span>
		</div>
		</div>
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
                        <th style="width:78px!important;">Action</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
        </div>
   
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
                <input type="text" class="form-control" id="maturity-interest" placeholder="Maturity Interest" readonly>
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
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>

                </div>
            </div>

        </div>
    </div>
 </section>

</div>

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
        message: "Do you want to delete this stake?",
        buttons: {
            cancel: {
                label: '<i class="fa fa-times"></i> Cancel',
                className: 'btn-danger'
            },
            confirm: {
                label: '<i class="fa fa-check"></i> Confirm',
                className: 'btn-success'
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
        var token_amount = '<?php echo $data->aud_amount; ?>';

        if('<?php echo $_GET['token']; ?>' == 'aude'){

            token = 'aude';
            var token_amount = '<?php echo $data->aude_amount; ?>';

        }
            
        if('<?php echo $_GET['token']; ?>' == 'audb'){

            token = 'audb';
            var token_amount = '<?php echo $data->audb_amount; ?>';

        }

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
                        data =  parseFloat(row['tokens']).toFixed(2)*token_amount;
                        // tokenvalue = parseFloat(row['tokens']).toFixed(2);
                        tokenvalue = data;
                        return '$' + data.toFixed(2);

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
                            data =  parseFloat(row['current_value']).toFixed(2)*token_amount;
                        else
                            data =  parseFloat(row['tokens']+row['mature_intrest']).toFixed(2)*token_amount;
                        return '$'+data.toFixed(2);
                    }
                },
                {
                    "data" : "total_value",sortable: false,
                    render: function (data, type, row, meta) {
                        var data = "";
                        if(row['total_value'] != '-') {
                            data = parseFloat(row['total_value']).toFixed(2) * token_amount;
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
                            // data = parseFloat(row['mature_intrest']).toFixed(2) * token_amount;
                             tokenMaturity=parseFloat(row['mature_intrest']).toFixed(2)/100;
                            // tokenMaturity=data;
                            // return '$' + data.toFixed(2);
                             return '$' + tokenMaturity;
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
                        status = '<td><a href="javascript:void(0)" data-current-date="<?php echo date('m-d-Y') ?>" data-maturity-date="'+row['mature_date']+'" data-maturity-status="'+row['status']+'" data-maturity="'+tokenMaturity+'" data-token="'+tokenvalue+'" id="edit_'+row['id']+'" title="Edit" class="btn btn-info btn-sm status-change edit-token" data-index="'+row['id']+'" data-key="reddit" data-status="approve"><i class="fa fa-pencil"></i> </a>&nbsp;<a href="javascript:void(0)" id="del_'+row['id']+'" title="Delete" class="btn btn-danger btn-sm delete-btn status-change del-token" data-index="'+row['id']+'" data-key="reddit" data-status="reject"><i class="fa fa-trash"></i><a></td>';

                        status1 = '<td><a href="javascript:void(0)" id="del_'+row['id']+'" title="Delete" class="btn btn-danger btn-sm delete-btn status-change del-token" data-index="'+row['id']+'" data-key="reddit" data-status="reject"><i class="fa fa-trash"></i><a></td>';
                        if (row['status']) {
                            return status1;
                        }
                        else{
                            return status;
                        }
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

<script type="text/javascript">
    $(document).ready(function(){
        $('#amount-staked').keyup(function(){
            var amount = this.value;
            var token = 'aud';
            var id = $("#user-id").val();
       
            if('<?php echo $_GET['token']; ?>' == 'aude'){
                token = 'aude';
            }
            
            if('<?php echo $_GET['token']; ?>' == 'audb'){
                token = 'audb';
            }

            $.ajax({
                    type: "POST",
                    url: '<?php echo $this->Url->build(['controller' => 'RegisteredUsers', 'action' => 'updateMatureInterest']); ?>',
                    data: {
                        amount: amount,
                        token: token,
                        id: id,
                    },
                    dataType:'json',
                    success: function (response) {
                        console.log(response);
                        if (response.status) {
                            $('#maturity-interest').val('');
                            $('#maturity-interest').val(response.interest);
                        } else {
                        }
                   
                    }
                })
        })
    });
</script>

</div>

