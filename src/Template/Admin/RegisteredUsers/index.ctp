<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
use Slince\CakePermission\Model\Entity\Role;

$id = $Auth['id'];
$role = Role::findOrCreate("admin $id");
?>

<style>
    .button-toggle{display: none;position: absolute;top: 40px;width: 257px;right: 0;background: #fff;
        padding: 10px;box-shadow: 0px 0px 3px 1px #ececec;left: auto;z-index:10}
    .actionCl{display:block;}
    .button-toggle a{display:inline-block;padding: 0 11px;}
    .dataTable tbody tr td:last-child{position;relative;}
    .last-column {
        position: relative;
    }
    #list_processing{
        height: 15%;
    }
    .shift-left{
        margin-right:62px;
    }
    .shift-right{
        margin-right:-150px !important;
    }

</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Users
        </h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Users</li>
        </ol>
    </section>
    <div class="loading" style="display: none;">Loading&#8230;</div>
    <section class="content">
        <!-- Modal -->
        <div class="modal fade" id="myModal" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                    <h4 class="modal-title header_txt">Modal1 Header</h4>
                    </div>
                    <div class="modal-body">
                    <label>Token Type</label>
                    <select name = "token_type" id = "token_type" class="form-control">
                        <option value = "aud">AUD</option>
                        <option value = "aude">AUDE</option>
                        <option value = "audb">AUDB</option>
                    </select>
                    <br>
                    <input type="hidden" name="user_id" class="form-control hidden">
                    <label>Number of tokens</label>
                    <input type="text" name="tokens" class="form-control">
                    </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-primary save">Save</button>
                    <button type="button" class="btn btn-danger closediv" data-dismiss="modal">Close</button>

                    </div>
                </div>

            </div>
        </div>

        <!-- Modal for referal details-->
        <div class="modal fade" id="refModal" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                    <h4 class="modal-title ref-report">Modal1 Header</h4>
                    </div>
                    <div class="modal-body">
                    <table class="table-bordered col-md-12" cellpadding="5px">
                    <tr>
                    <th>Source</th>
                    <th>Number</th>

                    </tr>
                    <tbody class="table-body">
                    </tbody>
                    </table>
                    </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </div>

            </div>
        </div>
        <!-- end here -->

         <!-- Modal for referal details and action-->
         <div class="modal fade" id="refModalaction" role="dialog">
            <div class="modal-dialog" style="max-width: 1000px;">

                <!-- Modal content-->
                <div class="modal-content" >
                    <div class="modal-header">
                    <h4 class="modal-title ref-report-action">Modal1 Header</h4>
                    </div>
                    <div class="modal-body">
                    <table class="table-bordered col-md-12 " cellpadding="5px">
                    <tr>
                    <th>Source</th>
                    <th>Number</th>
                    <th>Action</th>
                    </tr>
                    <tbody class="table-body-action">
                    </tbody>
                    </table>
                    </div>
                    <div class="modal-footer">
                   <input type="hidden" name="user_id" id="user_id" value="">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>

                    </div>
                </div>

            </div>
        </div>
        <!-- end here -->
        <!-- Modal for superdrop details and action-->
        <div class="modal fade" id="superdrop" role="dialog">
            <div class="modal-dialog" style="max-width: 1000px;">

                <!-- Modal content-->
                <div class="modal-content" >
                    <div class="modal-header">
                        <h4 class="modal-title ref-report-action">Modal1 Header</h4>
                    </div>
                    <div class="modal-body">
                        <table class="table-bordered col-md-12" cellpadding="5px">
                            <tr>
                                <th>Source</th>
                                <th>Number</th>
                                <th>Distributed</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            <tbody class="table-body-action">
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="data_id" id="data_id" value="">
                        <input type="text" style="display: none;"  id="data_token_value" value="" placeholder="Enter token">
                        <button type="button" id="assign-token" style="display: none;" class="btn hidden" >Assign</button>

                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>

                    </div>
                </div>

            </div>
        </div>
        <!-- end here -->
        <div class="box box-info">
            <div class="box-header">
                <h3 class="box-title">List of Users</h3>
                <span class="pull-right">
                    <?php
                    echo $this->Html->link(
                            'Add User', '/admin/users/create-user', ['escape' => false, "class" => "btn btn-success"]
                    );
                    ?>
                </span>
                <span class="pull-right">
                <a href="javascript:void(0)" class="btn btn-danger delete_checked">
                                    Delete Users
                                </a>
                </span>
                
            </div>

            <span id="flash_msg"><?php echo $this->Flash->render() ?></span>
            <!-- /.box-header -->
            <div class="box-body boxpd">
                <div class="my-tables clearfix">
                <table id="list" class="table table-bordered table-striped text-center">
                    <thead>
                        <tr>
                            <th><span href="javascript:void(0)"  class="">
                                    Delete
                                </span>
                                <input type="checkbox" name="select_all" value=""> </th>
                            <th>S.No.</th>
                            <th>User Name</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone No.</th>
                            <th>Staking Status</th>
                            <th>Date of Registration</th>
                            <!--commented by nitaj rahi @ 09-04-2019-->
                            <!--<th>Is Allowed Pre Sale</th>-->
                            <th>Transferred token</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>


                </table>
                </div>
            </div>
            <!-- /.box-body -->
        </div>
    </section>
   

  
  <!-- The Modal -->
<div class="modal" id="myModalToken">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Token Transfer Details</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
          <table class="table table-striped">
    <thead>
      <tr>
        <th>AUD</th>
        <th>AUDE</th>
        <th>AUDB</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td id="aud-token">0</td>
        <td id="aude-token">0</td>
        <td id="audb-token">0</td>
      </tr>
     
    </tbody>
  </table>
  </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>


<script>

function getTokens(token, tokenaude, tokenaudb){
$("#aud-token").html(token);
$("#aude-token").html(tokenaude);
$("#audb-token").html(tokenaudb);
}

    $(function () {




        var t = $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: true,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'RegisteredUsers', 'action' => 'usersList']); ?>",
            "columns": [
                {
                    "data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        var check = "";
                        return check = "<input type='checkbox' name='users' value='" + row['id'] + "'>";

                    }
                },
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {"data": "username"},
                {"data": "name"},
                {"data": "email"},
                {"data": "phone_number"},
                {"data": "is_stake",
                    sortable: true,
                    render: function (data, type, row, meta) {
                        var staking_status = "";
                        if (row['is_stake'] == 1) {
                            staking_status = "<span class='badge badge-success'>Approved</span>";
                        } else {
                            staking_status = "<span class='badge badge-danger'>Pending</span>";
                        }
                        return staking_status;
                    }
                },
                {"data": "joining_date",
                    sortable: true
                    // render: function (data, type, row, meta) {
                        // var monthNames = [
                        //     "Jan", "Feb", "Mar",
                        //     "Apr", "May", "Jun", "Jul",
                        //     "Aug", "Sep", "Oct",
                        //     "Nov", "Dec"
                        // ];
                        // console.log(row['created']);
                        // var d = new Date(row['created']);
                        // var day = d.getDate();
                        // var monthIndex = d.getMonth();
                        // var year = d.getFullYear();
                        // console.log(monthIndex);
                        //return day + ', ' + monthNames[monthIndex] + ' ' + year;
                    //     return  joining_date;
                    // }
                },
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        var status = "";
                        if (row['tokens'] != null) {
                            status = "<span style='cursor: pointer;' data-toggle='modal' data-target='#myModalToken' onclick='getTokens("+ row['tokens']+","+ row['token_aude']+","+ row['token_audb']+")' class='badge badge-success'>Yes ("+row['tokens']+")</span>";
                        } else if (row['token_aude'] != null) {
                            status = "<span style='cursor: pointer;' data-toggle='modal' data-target='#myModalToken' onclick='getTokens("+ row['tokens']+","+ row['token_aude']+","+ row['token_audb']+")' class='badge badge-success'>Yes ("+row['token_aude']+")</span>";
                        }else if (row['token_audb'] != null) {
                            status = "<span style='cursor: pointer;' data-toggle='modal' data-target='#myModalToken' onclick='getTokens("+ row['tokens']+","+ row['token_aude']+","+ row['token_audb']+")' class='badge badge-success'>Yes ("+row['token_audb']+")</span>";
                        }  
                        else {
                            status = "<span class='badge badge-danger'>No</span>";
                        }
                        return status;
                    }
                },
                {"data": "enabled",
                    sortable: true,
                    render: function (data, type, row, meta) {
                        var status = "";
                        if (row['enabled'] == "Y") {
                            status = "<span class='badge badge-success'>Active</span>";
                        } else {
                            status = "<span class='badge badge-danger'>Inactive</span>";
                        }
                        return status;
                    }
                },
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                      if(row['enabled'] == "Y"){
                          var actions = "<div class='actionCl'><i class='fa fa-hand-pointer-o' title='Click for actions'></i></div><div class='button-toggle'><a href = '<?php echo $this->Url->build('admin/users/edit'); ?>/" + row['id'] + "' class = ''><i class = 'fa fa-pencil' title='Edit'></i></a>&nbsp;";
                          actions += "<a href = '<?php echo $this->Url->build('admin/users/stake-history'); ?>/" + row['id'] + "' class = 'deletes-btn' data-index='" + row['id'] + "'><i class ='fa fa-exchange' title='View Token Report'></i></a>";
                          actions += "<a href = '<?php echo $this->Url->build('admin/users/team'); ?>/" + row['id'] + "' class = 'deletes-btn' data-index='" + row['id'] + "'><i class ='fa fa-exchange' title='View Team'></i></a>";
                            actions += "<a href = 'javaScript:void(0);' class = 'delete-btn' data-index='" + row['id'] + "'><i class ='fa fa-trash' title='Delete'></i></a>";
                          // if (row['pre_sale'] == 'Y') {
                          //     actions += "&nbsp;<a href = 'javaScript:void(0);' class = 'resend-mail' data-index='" + row['id'] + "'><i class = 'fa fa-upload' title='Transfer token'></i></a>";
                          // }
                          <?php if ($role->hasPermission("TransferToken")) { ?>
                          actions += "&nbsp;<a href = 'javaScript:void(0);' class = 'transfer-token' data-index='" + row['id'] + "' data-name='"+row['name']+"'><i class = 'fa fa-exchange'  title='Transfer token'></i> </a>";
                          <?php } ?>
                          actions += "&nbsp;<a href = 'javaScript:void(0);' class = 'view-token' data-index='" + row['id'] + "' data-name='"+row['name']+"'><i class = 'fa fa-eye' title='View Airdrop report'></i></a>";
                          actions += "&nbsp;<a href = 'javaScript:void(0);' class = 'view-social' data-index='" + row['id'] + "' data-name='"+row['name']+"'><i class = 'fa fa-share-square-o' title='View Social data'></i></a>";
                          actions += "&nbsp;<a href = 'users/superdrop/?id="+row['id']+"' class = 'view-social-superdrop1' data-index='" + row['id'] + "' data-name='"+row['name']+"'><i class = 'fa fa-dropbox' title='View Superdrop data'></i></a>";
                          actions += "</div>";
                          return actions;
                        }else{
                          return actions = "&nbsp;<a href = 'javaScript:void(0);' class = 'activation-link' data-index='" + row['id'] + "' data-name='"+row['name']+"'><i class = 'fa fa-upload'></i></a>";;
                        }
                    }
                },
            ],
            "columnDefs": [
                {
                    targets: -1,
                    className: 'last-column'
                }
            ]
        });


         $(document).on("keyup", "#list_filter input",function(e){
         var search_text = $('#list_filter input').val();
         localStorage.setItem("search_text", search_text);
        });

        if(localStorage.getItem('search_user') == "search_user"){
            var search_input_box_value = localStorage.getItem('search_text');
            $('#list_filter input').val(search_input_box_value);
            $('#list_filter input').keyup();
            localStorage.removeItem("search_user");
        }

        /*
        * multiple delete user with checkbox
        * */



        $(document).on("click","input[name='select_all']",function () {

            if($(this).is(":checked"))
                $("input[name='users']").prop("checked",true);
            else
                $("input[name='users']").prop("checked",false);
        });
        $(document).on("click","input[name='users']",function () {
            var all_checked = true;
            $.each($("input[name='users']"),function () {
                if(!($(this).is(":checked")))
                    all_checked = false;
            });
            if(!all_checked)
                $("input[name='select_all']").prop("checked",false);
            else
                $("input[name='select_all']").prop("checked",true);
        });

        $(document).on("click",".delete_checked",function () {

            var checkedArray = [];
            $.each($("input[name='users']:checked"),function () {
                checkedArray.push($(this).val());
            });
            if(checkedArray.length > 0 ){
                bootbox.confirm({
                    title: "Destroy User?",
                    message: "Do you want to delete this User?",
                    buttons: {
                        confirm: {
                            label: '<i class="fa fa-check"></i> Confirm',
                            className: 'btn-success'
                        },
                        cancel: {
                            label: '<i class="fa fa-times"></i> Cancel',
                            className: 'btn-danger'
                        }
                    },
                    callback: function (result) {
                        if (result) {
                            $.ajax({
                                type: "POST",
                                url: '<?php echo $this->Url->build('/admin/users/delete/0000') ?>',
                                data: {
                                    ids: checkedArray
                                },
                                success: function (response) {
                                    if (response.status) {

                                        var flash = "<div class='alert alert-success alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>User has been deleted successfully</div>";
                                        $("#flash_msg").html(flash);
                                        $("#flash_msg").fadeIn();
                                        setTimeout(function () {
                                            $("#flash_msg").fadeOut();
                                        }, 5000);
                                    } else {
                                        var flash = "<div class='alert alert-danger alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>User has been deleted successfully</div>";
                                        $("#flash_msg").html(flash);
                                        $("#flash_msg").fadeIn();
                                        setTimeout(function () {
                                            $("#flash_msg").fadeOut();
                                        }, 5000);
                                    }
                                    t.draw();
                                }
                            })
                        }
                    }
                });
            }else{
                alert("Please select checkbox to delete users.");
            }
        });
        $(document.body).on("click",".activation-link",function () {
          var current_index = $(this).attr("data-index");

            bootbox.confirm({
                title: "Are you sure?",
                message: "Do you want to send activation link?",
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
                            url: '<?php echo $this->Url->build('/admin/users/send-action-link') ?>',
                            dataType: 'json',
                            type: 'post',
                            data : {
                              id :current_index
                            },
                            success: function (response) {
                                  if (response.status) {
                                    var flash = "<div class='alert alert-success alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>"+response.message+"</div>";
                                    $("#flash_msg").html(flash);
                                    $("#flash_msg").fadeIn();
                                    setTimeout(function () {
                                        $("#flash_msg").fadeOut();
                                    }, 5000);
                                } else {
                                    var flash = "<div class='alert alert-danger alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>"+response.message+"</div>";
                                    $("#flash_msg").html(flash);
                                    $("#flash_msg").fadeIn();
                                    setTimeout(function () {
                                        $("#flash_msg").fadeOut();
                                    }, 5000);
                                }
                                t.draw();
                            }
                        });
                    }
                }
            });
        });

        $(document.body).on("click", ".delete-btn", function () {
            var current_index = $(this).attr('data-index');
            bootbox.confirm({
                title: "Destroy User?",
                message: "Do you want to delete this User?",
                buttons: {
                    confirm: {
                        label: '<i class="fa fa-check"></i> Confirm',
                        className: 'btn-success'
                    },
                    cancel: {
                        label: '<i class="fa fa-times"></i> Cancel',
                        className: 'btn-danger'
                    }
                },
                callback: function (result) {
                    if (result) {
                        $.ajax({
                            url: '<?php echo $this->Url->build('/admin/users/delete') ?>/' + current_index,
                            dataType: 'json',
                            type: 'post',
                            success: function (response) {
                                if (response.status) {
                                    var flash = "<div class='alert alert-success alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>User has been deleted successfully</div>";
                                    $("#flash_msg").html(flash);
                                    $("#flash_msg").fadeIn();
                                    setTimeout(function () {
                                        $("#flash_msg").fadeOut();
                                    }, 5000);
                                } else {
                                    var flash = "<div class='alert alert-danger alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>User has been deleted successfully</div>";
                                    $("#flash_msg").html(flash);
                                    $("#flash_msg").fadeIn();
                                    setTimeout(function () {
                                        $("#flash_msg").fadeOut();
                                    }, 5000);
                                }
                                t.draw();
                            }
                        });
                    }
                }
            });
        });
        $(document.body).on("click", ".resend-mail", function () {
            var current_index = $(this).attr('data-index');
            bootbox.confirm({
                title: "Email Login Details?",
                message: "Do you want to re-send login detail to the User?",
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
                            url: '<?php echo $this->Url->build('/admin/users/mail') ?>/' + current_index,
                            dataType: 'json',
                            type: 'post',
                            success: function (response) {
                                if (response.status) {
                                    var flash = "<div class='alert alert-success alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>Mail send successfully.</div>";
                                    $("#flash_msg").html(flash);
                                    $("#flash_msg").fadeIn();
                                    setTimeout(function () {
                                        $("#flash_msg").fadeOut();
                                    }, 5000);
                                } else {
                                    var flash = "<div class='alert alert-danger alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>Oops! Some error occured</div>";
                                    $("#flash_msg").html(flash);
                                    $("#flash_msg").fadeIn();
                                    setTimeout(function () {
                                        $("#flash_msg").fadeOut();
                                    }, 5000);
                                }
                            }
                        });
                    }
                }
            });
        });
        $(document.body).on("click", ".transfer-token", function () {
            $('#myModal').modal({
                show: true
            });
            $(".header_txt").html("Set token for "+$(this).attr("data-name"))
            $("input[name='user_id']").val($(this).attr("data-index"));

        });
        $(document.body).on("click", ".save", function () {
            if($("input[name='tokens']").val().trim() == ""){
                alert("Please enter tokens");
                return;
            }
            $.ajax({
                url: '<?php echo $this->Url->build('/admin/users/token/add') ?>',
                type: 'post',
                data:{
                    user_id : $("input[name='user_id']").val(),
                    token : $("input[name='tokens']").val(),
                    token_type: $('#token_type').val()
                },
                dataType: 'json',
                success: function (response) {
                    console.log(response);
                    if (response.status) {
                        var flash = "<div class='alert alert-success alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>Token successfully added.</div>";
                        $("#flash_msg").html(flash);
                        $("#flash_msg").fadeIn();
                        setTimeout(function () {
                            $("#flash_msg").fadeOut();
                        }, 5000);
                        $("input[name='tokens']").val('');
                        t.draw();
                    } else {
                        var flash = "<div class='alert alert-danger alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>Oops! Some error occured</div>";
                        $("#flash_msg").html(flash);
                        $("#flash_msg").fadeIn();
                        setTimeout(function () {
                            $("#flash_msg").fadeOut();
                        }, 5000);

                    }
                    $(".closediv").click();

                }
            });

        });
        $(document.body).on("click", ".view-token", function () {
            $(".loading").css("display","block");
            var name = "Report of "+$(this).attr("data-name");
            $.ajax({
                url: '<?php echo $this->Url->build('/admin/users/refferal/detail') ?>',
                type: 'post',
                data:{
                    user_id : $(this).attr("data-index"),
                },
                dataType: 'json',
                success: function (response) {
                    //console.log(response);
                    if(response.status){
                        var html = "";
                        var txt = "";
                        var level1= counter = 0;
                        var first_level = second_level = third_level = false;
                        var first_leveltxt = second_leveltxt = third_leveltxt = "";
                        $(".ref-report").html(name);
                        if(response.detail){
                            $.each(response.detail,function(key,val){
                                if(key == 'user_level'){

                                    //if(val.detail){

                                        //if(val.detail.telegram_group){
                                            html += "<tr>";
                                            html += "<td>Join Aussie Digital Telegram Channel<b>[aussiedigital]</b></td>";
                                            if(val.detail != null && val.detail.telegram_username )
                                                html += "<td>200</td>";
                                            else
                                                html += "<td>0</td>";
                                            html += "</tr>";

                                            html += "<tr>";
                                            html += "<td>Join Aussie Digital TelegramGroup <b>[AUDOfficialGroup]</b></td>";
                                            if(val.detail != null && val.detail.telegram_group )
                                                html += "<td>200</td>";
                                            else
                                                html += "<td>0</td>";
                                            html += "</tr>";

                                            html += "<tr>";
                                            html += "<td>Join Chatezy and make an engaging post!! No spam!!<b>[www.chatezy.io]</b></td>";
                                            if(val.detail != null && val.detail.engaging_post)
                                                html += "<td>200</td>";
                                            else
                                                html += "<td>0</td>";
                                            html += "</tr>";
                                        //}
                                        //if(val.detail.blogger){
                                            html += "<tr>";
                                            html += "<td>Register on Aussie Digital Website<b>[www.aussiedigital.io]</b></td>";
                                            if(val.detail != null && val.detail.blogger )
                                                html += "<td>400</td>";
                                            else
                                                html += "<td>0</td>";
                                            html += "</tr>";
                                        //}
                                        //if(val.detail.facebook){
                                            html += "<tr>";
                                            html += "<td>Like & Follow Aussie Digital Facebook Page<b>[AussieDigital]</b></td>";
                                            if(val.detail != null && val.detail.facebook )
                                                html += "<td>200</td>";
                                            else
                                                html += "<td>0</td>";
                                            html += "</tr>";
                                        //}

                                        //if(val.detail.twitter){
                                            html += "<tr>";
                                            html += "<td>Follow Aussie Digital Twitter<b>[Aussie_Digital]</b></td>";
                                            if(val.detail != null && val.detail.twitter )
                                                html += "<td>200</td>";
                                            else
                                                html += "<td>0</td>";
                                            html += "</tr>";
                                        //}

                                        html += "<tr>";
                                            html += "<td>Subscribe Aussie Digital Youtube Channel<b>[Aussie Digital]</b></td>";
                                            if(val.detail != null && val.detail.video_for_us)
                                                html += "<td>300</td>";
                                            else
                                                html += "<td>0</td>";
                                            html += "</tr>";

                                        //if(val.detail.instagram){
                                            html += "<tr>";
                                            html += "<td>Follow Aussie Digital Instagram<b>[AussieDigital.io]</b> </td>";
                                            if(val.detail != null && val.detail.instagram)
                                                html += "<td>200</td>";
                                            else
                                                html += "<td>0</td>";
                                            html += "</tr>";
                                       // }

                                        //if(val.detail.linkedin){
                                            // html += "<tr>";
                                            // html += "<td>Linkedin</td>";
                                            // if(val.detail != null && val.detail.linkedin)
                                            //     html += "<td>500</td>";
                                            // else
                                            //     html += "<td>0</td>";
                                            // html += "</tr>";
                                       // }

                                        ///if(val.detail.medium){
                                            // html += "<tr>";
                                            // html += "<td>Medium</td>";
                                            // if(val.detail != null && val.detail.medium)
                                            //     html += "<td>500</td>";
                                            // else
                                            //     html += "<td>0</td>";
                                            // html += "</tr>";
                                        //}

                                        //if(val.detail.sharing_embed_code){
                                            html += "<tr>";
                                            html += "<td>Join Aussie Digital Reddit Channel<b>[aussiedigital_25b]</b></td>";
                                            if(val.detail != null && val.detail.sharing_embed_code)
                                                html += "<td>200</td>";
                                            else
                                                html += "<td>0</td>";
                                            html += "</tr>";
                                        //}

                                        //if(val.detail.video_for_us){
                                            

                                            html += "<tr>";
                                            html += "<td>Use Your Real Name/Verify your Profile on Chatezy<b>[www.chatezy.io]</b></td>";
                                            if(val.detail != null && val.detail.chatezy)
                                                html += "<td>200</td>";
                                            else
                                                html += "<td>0</td>";
                                            html += "</tr>";

                                            html += "<tr>";
                                            html += "<td>Follow Chatezy Facebook page and share the last post<b>[Chatezy]</b></td>";
                                            if(val.detail != null && val.detail.chatezy_facebook_share)
                                                html += "<td>100</td>";
                                            else
                                                html += "<td>0</td>";
                                            html += "</tr>";


                                            html += "<tr>";
                                            html += "<td>Follow Tradezy Twitter page, tag two people, and Retweet the pinned message<b>[www.twitter.com/tradezy]</b>/td>";
                                            if(val.detail != null && val.detail.tradezy_on_twitter)
                                                html += "<td>100</td>";
                                            else
                                                html += "<td>0</td>";
                                            html += "</tr>";

                                            html += "<tr>";
                                            html += "<td>Follow Tradezy Facebook page and share the last post <b>[www.facebook.com/Tradezy.io/]</b></td>";
                                            if(val.detail != null && val.detail.tradezy_on_facebook)
                                                html += "<td>100</td>";
                                            else
                                                html += "<td>0</td>";
                                            html += "</tr>";


                                            html += "<tr>";
                                            html += "<td>Follow Chatezy Twitter page, tag 2 people, and Retweet the pinned message  </td>";
                                            if(val.detail != null && val.detail.chatezy_on_twitter)
                                                html += "<td>100</td>";
                                            else
                                                html += "<td>0</td>";
                                            html += "</tr>";
                                           

                                                   //}

                                   // }
                                }
                                // if(key == 'first_level'){
                                //     first_level = true;
                                //     level1 = 0;
                                //     first_leveltxt  += "<tr>";
                                //     first_leveltxt += "<td>First Level</td>";
                                //     $.each(val,function(key1,val1){

                                //         level1 = (level1+val1.percentage);
                                //         counter++;
                                //     });

                                //     first_leveltxt += "<td>"+counter+" ("+parseFloat(level1)+")"+"</td>";
                                // }
                                // if(key == 'second_level'){
                                //     second_level = true;
                                //     level1 = counter = 0;
                                //     second_leveltxt += "<tr>";
                                //     second_leveltxt += "<td>Second Level</td>";
                                //     $.each(val,function(key1,val1){
                                //         level1 = (level1+val1.percentage);
                                //         counter++;
                                //     });

                                //     second_leveltxt += "<td>"+counter+" ("+parseFloat(level1)+")"+"</td>";
                                // }
                                // if(key == 'third_level'){
                                //     third_level =  true;
                                //     level1 = counter = 0;
                                //     third_leveltxt += "<tr>";
                                //     third_leveltxt += "<td>Third Level</td>";
                                //     $.each(val,function(key1,val1){
                                //         level1 = (level1+val1.percentage);
                                //         counter++;

                                //     });

                                //    third_leveltxt += "<td>"+counter+" ("+parseFloat(level1)+")"+"</td>";
                                // }
                                //html = level+html;
                            });

                            html +="<tr> <th>Total</th><th>"+response.detail.total_token+"</th></tr>";
                        }else{
                            html +="<tr> <td colspan ='2'>Total</td><td>No records found</td></tr>";
                        }
                        // if(!first_level){
                        //     first_leveltxt  += "<tr>";
                        //     first_leveltxt += "<td>First Level</td>";
                        //     first_leveltxt += "<td>0</td>";
                        // }
                        // if(!second_level){
                        //     second_leveltxt  += "<tr>";
                        //     second_leveltxt += "<td>Second Level</td>";
                        //     second_leveltxt += "<td>0</td>";
                        // }
                        // if(!third_level){
                        //     third_leveltxt  += "<tr>";
                        //     third_leveltxt += "<td>Third Level</td>";
                        //     third_leveltxt += "<td>0</td>";
                        // }

                        $(".table-body").html(first_leveltxt+second_leveltxt+third_leveltxt+html);
                        $(".loading").css("display","none");
                        $('#refModal').modal({
                            show: true
                        });
                    }
                }
            });

        });
        $(document.body).on("click", ".view-social", function () {
            $(".loading").css("display","block");
            var html ="";
            var name = "Social detail of "+$(this).attr("data-name");
            $.ajax({
                url: '<?php echo $this->Url->build('/admin/referral-data') ?>',
                type: 'post',
                data:{
                    user_id : $(this).attr("data-index"),
                },
                dataType: 'json',
                success: function (response) {
                    $(".ref-report-action").html(name);
                    if(response.status && response.detail != null){
                        html += "<tr>";
                        html += "<td>Personal/Ether wallet</td>";
                        html += "<td>"+response.detail.personal_wallet+"</td>";
                        if(response.detail.personal_wallet && response.detail.personal_wallet.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='personal_wallet' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Bitcoin Talk</td>";
                        html += "<td>"+response.detail.bitcointalk+"</td>";
                        if(response.detail.bitcointalk && response.detail.bitcointalk.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='bitcointalk' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Telegram</td>";
                        html += "<td>"+response.detail.telegram_group+"</td>";
                        if(response.detail.telegram_group && response.detail.telegram_group.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='telegram_group' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Blogger</td>";

                        html += "<td>"+response.detail.blogger+"</td>";
                        if(response.detail.blogger && response.detail.blogger.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='blogger' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Facebook</td>";

                        html += "<td>"+response.detail.facebook+"</td>";
                        if(response.detail.facebook && response.detail.facebook.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='facebook' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Twitter</td>";

                        html += "<td>"+response.detail.twitter+"</td>";
                        if(response.detail.twitter && response.detail.twitter.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='twitter' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Instagram</td>";

                        html += "<td>"+response.detail.instagram+"</td>";
                        if(response.detail.instagram && response.detail.instagram.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='instagram' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Linkedin</td>";

                        html += "<td>"+response.detail.linkedin+"</td>";
                        if(response.detail.linkedin && response.detail.linkedin.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='linkedin' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Medium</td>";

                        html += "<td>"+response.detail.medium+"</td>";
                        if(response.detail.medium && response.detail.medium.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='medium' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Embed code</td>";

                        html += "<td>"+response.detail.sharing_embed_code+"</td>";
                        if(response.detail.sharing_embed_code && response.detail.sharing_embed_code.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='sharing_embed_code' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";


                        html += "<tr>";
                        html += "<td>Video</td>";

                        html += "<td>"+response.detail.video_for_us+"</td>";
                        if(response.detail.video_for_us && response.detail.video_for_us.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='video_for_us' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";
                    }else{
                        html += "<tr><td colspan='3' style='text-align: center;'>No record(s) found</td></tr>";
                    }
                    $(".table-body-action").html(html);
                    $('#refModalaction').modal({
                        show: true
                    });
                    $(".loading").css("display","none");
                }
            })
        });
        $(document.body).on("click", ".table-body-action .delete-btn-action", function () {
            var id = $(this).attr("data-index");
            var type = $(this).attr("data-key");
            bootbox.confirm({
                title: "Are you sure?",
                message: "Do you want to delete the User social data? This cannot be undone.?",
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
                            url: '<?php echo $this->Url->build('/admin/referal-delete') ?>/',
                            dataType: 'json',
                            type: 'post',
                            data : {
                                id : id,
                                field : type
                            },
                            success: function (response) {
                                if (response.status) {
                                    var flash = "<div class='alert alert-success alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>User data updated successfully.</div>";
                                    $("#flash_msg").html(flash);
                                    $("#flash_msg").fadeIn();
                                    setTimeout(function () {
                                        $("#flash_msg").fadeOut();
                                    }, 5000);
                                } else {
                                    var flash = "<div class='alert alert-danger alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>Oops! Some error occured</div>";
                                    $("#flash_msg").html(flash);
                                    $("#flash_msg").fadeIn();
                                    setTimeout(function () {
                                        $("#flash_msg").fadeOut();
                                    }, 5000);
                                }
                                $('#refModalaction').modal('toggle');
                                // $('#refModalaction').removeAttr("style");
                                // $('.modal-backdrop').removeClass("show");
                            }
                        });
                    }
                }
            });
        });
        $(document.body).on("click", ".view-social-superdrop", function () {
            //$(".loading").css("display","block");
            var html ="";
            var name = "Super Air Drop detail of "+$(this).attr("data-name").toUpperCase();
            $.ajax({
                url: '<?php echo $this->Url->build('/admin/superdrop-data') ?>',
                type: 'post',
                data:{
                    user_id : $(this).attr("data-index"),
                },
                dataType: 'json',
                success: function (response) {
                    // console.log(response);

                    $(".ref-report-action").html(name);
                    $.each(response,function (key, val) {
                        var data1 = JSON.parse(val.source_data);
                        if(val.source == 'FB'){

                            html += "<tr>";
                            html += "<td>Facebook</td>";
                            html += "<td>"+data1.friends+" [Friends]</td>";
                            if(val.token > 0)
                                html += "<td> Distributed </td>";
                            else
                                html += "<td> Pending </td>";

                            if(val.status == '2')
                                html += "<td> Pending </td>";
                            else if(val.status == '1')
                                html += "<td> Approved </td>";
                            else
                                html += "<td> Rejected </td>";

                            html += "<td><a href='javaScript:void(0);' data-key='personal_wallet' class='approve'  data-index='"+val.id+"'> Approve </a>| <a href='javaScript:void(0);' data-key='personal_wallet' class='reject' data-index='"+val.id+"'>Reject </a> | <a href='javaScript:void(0);' data-key='personal_wallet' class='assign-token' data-index='"+val.id+"'>Assign Token</a></td>";
                            html += "</tr>";
                        }
                        if(val.source == 'LINKEDIN'){
                            html += "<tr>";
                            html += "<td>LinkedIn</td>";
                            html += "<td>"+data1.firstName+" "+data1.lastName+" [Name]</td>";
                            if(val.token > 0)
                                html += "<td> Distributed </td>";
                            else
                                html += "<td> Pending </td>";

                            if(val.status == '2')
                                html += "<td> Pending </td>";
                            else if(val.status == '1')
                                html += "<td> Approved </td>";
                            else
                                html += "<td> Rejected </td>";
                            html += "<td><a href='javaScript:void(0);' data-key='personal_wallet' class='approve' data-index='"+val.id+"'> Approve </a>| <a href='javaScript:void(0);' data-key='personal_wallet' class='reject' data-index='"+val.id+"'>Reject </a> | <a href='javaScript:void(0);' data-key='personal_wallet' class='assign-token' data-index='"+val.id+"'>Assign Token</a></td>";
                            html += "</tr>";
                        }

                        if(val.source == 'REDIT'){
                            html += "<tr>";
                            html += "<td>Reddit</td>";
                            html += "<td>"+data1.comment_karma+" [Comment karma]</td>";
                            if(val.token > 0)
                                html += "<td> Distributed </td>";
                            else
                                html += "<td> Pending </td>";

                            if(val.status == '2')
                                html += "<td> Pending </td>";
                            else if(val.status == '1')
                                html += "<td> Approved </td>";
                            else
                                html += "<td> Rejected </td>";
                            html += "<td><a href='javaScript:void(0);' data-key='personal_wallet' class='approve'  data-index='"+val.id+"'>Approve </a>| <a href='javaScript:void(0);' data-key='personal_wallet' class='reject' data-index='"+val.id+"'>Reject </a>| <a href='javaScript:void(0);' data-key='personal_wallet' class='assign-token' data-index='"+val.id+"'>Assign Token</a></td>";
                            html += "</tr>";
                        }
                        if(val.source == 'YOUTUBE'){
                            html += "<tr>";
                            html += "<td>Youtube</td>";
                            html += "<td>"+data1.channelName+" [Channel]</td>";
                            if(val.token > 0)
                                html += "<td> Distributed </td>";
                            else
                                html += "<td> Pending </td>";

                            if(val.status == '2')
                                html += "<td> Pending </td>";
                            else if(val.status == '1')
                                html += "<td> Approved </td>";
                            else
                                html += "<td> Rejected </td>";
                            html += "<td><a href='javaScript:void(0);' data-key='personal_wallet' class='approve' data-index='"+val.id+"'>Approve </a>| <a href='javaScript:void(0);' data-key='personal_wallet' class='reject' data-index='"+val.id+"'>Reject </a>|<a href='javaScript:void(0);' data-key='personal_wallet' class='assign-token' data-index='"+val.id+"'> Assign Token</a></td>";
                            html += "</tr>";
                        }

                    });

                    $(".table-body-action").html(html);
                    $('#superdrop').modal({
                        show: true
                    });
                    $(".loading").css("display","none");
                }
            })
        });
        //
        $(document).on("click",".assign-token",function(){
            var dataId = $(this).attr("data-index");

            $("#data_id").val(dataId);
            $("#data_token_value").show();
            $("#assign-token").show();

        });
        $(document).on("click","#assign-token",function () {

            var dataId =  $("#data_id").val();
            var token = $("#data_token_value").val();
            $.ajax({
                url: '<?php echo $this->Url->build('/admin/assign-token-airdrop') ?>',
                type: 'post',
                data: {
                    id : dataId,
                    token : token

                },
                dataType: 'json',
                success: function (response) {
                    if(response) {
                        alert("Token Assigned successfully");
                        $("#data_token_value").hide();
                        $("#assign-token").hide();
                    }
                    else {
                        alert("Sorry! Please try again.");
                    }
                }
            });
        });
        $(document).on("click",".approve",function () {
            var dataId = $(this).attr("data-index");
            $.ajax({
                url: '<?php echo $this->Url->build('/admin/status-airdrop') ?>',
                type: 'post',
                data: {
                    id : dataId,
                    type: '1'
                },
                dataType: 'json',
                success: function (response) {
                    if(response)
                        alert("Approved successfully");
                    else
                        alert("Sorry! Please try again.")
                }
            });


        });
        $(document).on("click",".reject",function () {
            var dataId = $(this).attr("data-index");
            $.ajax({
                url: '<?php echo $this->Url->build('/admin/status-airdrop') ?>',
                type: 'post',
                data: {
                    id : dataId,
                    type: '0'
                },
                dataType: 'json',
                success: function (response) {
                    if(response)
                        alert("Rejected successfully");
                    else
                        alert("Sorry! Please try again.")
                }
            });


        })

    })


    $(document).on('click',".actionCl" ,function(){
        $(this).next(".button-toggle").slideToggle();
        // $(".button-toggle").slideToggle();
    })



</script>
