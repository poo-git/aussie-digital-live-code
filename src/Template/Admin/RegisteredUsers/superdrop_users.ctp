<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
use Slince\CakePermission\Model\Entity\Role;

$id = $Auth['id'];
$role = Role::findOrCreate("admin $id");
?>
<style>
    #filter_by_two_factor {
        border-radius: 0px;
        border: 1px solid #d2d6de;
        padding: .23rem .5rem;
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
    <!-- Modal for referal details and action-->
    <div class="modal fade" id="refModalaction" role="dialog">
        <div class="modal-dialog" style="max-width: 1000px;">

            <!-- Modal content-->
            <div class="modal-content" >
                <div class="modal-header" style="background-color: #00c0ef;color: #fff;">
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
                <div class="modal-footer" style="background-color: #00c0ef;color: #fff;">
                    <input type="hidden" name="user_id" id="user_id" value="">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                </div>
            </div>

        </div>
    </div>
    <section class="content">

        <div class="box box-info">
            <div class="box-header">
                <h3 class="box-title">List of Superdrop Users</h3>
            </div>

            <span id="flash_msg"><?php echo $this->Flash->render() ?></span>
            <!-- /.box-header -->
            
                <div class="my-tables clearfix">
				<div class="box-body">
                    <div class="filter-heading2">
                    Filter by 2FA : <select id="filter_by_two_factor">
                        <option value="All" selected> All</option>
                        <option value="Y">Enabled</option>
                        <option value="N">Disabled</option>
                    </select>
                    </div>
					</div>
                    <table id="list" class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th class = "sorting_disabled">S.No.</th>
                            <th>User Name</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone No.</th>
                            <th>Date of Registration</th>
                            <!--commented by nitaj rahi @ 09-04-2019-->
                            <!--<th>Is Allowed Pre Sale</th>-->
                            <th>Staking status</th>
                            <th>User status</th>
                            <th style="width:100px!important;">Action</th>
                        </tr>
                        </thead>

                     
                    </table>
                
            </div>
            <!-- /.box-body -->
        </div>
    </section>

</div>

<script>

    $(function () {
        var t = $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: true,
            processing: true,
            serverSide: true,
            ajax: {
                'url' : "<?php echo $this->Url->build(['controller' => 'RegisteredUsers', 'action' => 'superdropUsersList']); ?>",
                'data': function(data){
                    // Read values
                    var two_factor = $('#filter_by_two_factor').val();
                    data.filter_by_two_factor= two_factor;

                }
            },
            "columns": [
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {"data": "username",sortable: false},
                {"data": "name",sortable: false},
                {"data": "email",sortable: false},
                {"data": "phone_number",sortable: false},
                {"data": "joining_date",
                    sortable: false

                },
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        var status = "";
                        if (row['is_stake'] == '1') {
                            status = "<span class='badge badge-success'>Approved</span>";
                        } else {
                            status = "<span class='badge badge-danger'>Pending</span>";
                        }
                        return status;
                    }
                },
                {"data": "enabled",
                    sortable: false,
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
                        //actions = "&nbsp;<a href = 'javaScript:void(0);' class = 'btn btn-info btn-sm view-social' data-index='" + row['id'] + "' data-name='"+row['name']+"'><i class = 'fa fa-upload'></i> View Social Data</a><br/>";
                        var  actions = "<a href = '<?php echo $this->Url->build('/admin/users/superdrop') ?>/?id="+row['id']+"' title='View SuperDrop Data' class = 'btn btn-info btn-sm view-social-superdrop1' data-index='" + row['id'] + "' data-name='"+row['name']+"'><i class = 'fa fa-eye'></i> </a>";
                        if (row['is_stake'] == '0' && row['second_verification'] == 'Y')
                            actions += "&nbsp; <a href = 'javaScript:void(0);' title='Approve for staking' class = 'btn btn-info btn-sm approve' data-index='" + row['id'] + "' data-name='"+row['name']+"'><i class = 'fa fa-upload'></i> </a>";

                        return actions;
                    }
                },
            ]
        });
        $(document).on("change","#filter_by_two_factor",function(){
            t.draw();
        });
        $(document).on("click",".approve",function () {
            // alert($(this).attr("data-index"));
            var data_id = $(this).attr("data-index");
            bootbox.confirm({
                message: "Are you sure? Do you really want to approve this user for staking?",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'btn-success'
                    },
                    cancel: {
                        label: 'No',
                        className: 'btn-danger'
                    }
                },
                callback: function (result) {
                    if (result){
                        $.ajax({
                            url : "<?php echo $this->Url->build(['controller' => 'RegisteredUsers', 'action' => 'approveForStaking']); ?>",
                            method: "post",
                            data : {
                                data_id :data_id
                            },
                            success : function (response) {
                                response = JSON.parse(response);

                                if(response.status){
                                    t.draw();
                                    bootbox.alert({
                                        message: response.message,
                                        backdrop: true
                                    });
                                }else{
                                    bootbox.alert({
                                        message: response.message,
                                        backdrop: true
                                    });
                                }
                            }
                        });
                    }
                    console.log('This was logged in the callback: ' + result);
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
                        if(response.detail.personal_wallet)
                            html += "<td><a href='javaScript:void(0);' data-key='personal_wallet' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Bitcoin Talk</td>";
                        html += "<td>"+response.detail.bitcointalk+"</td>";
                        if(response.detail.bitcointalk)
                            html += "<td><a href='javaScript:void(0);' data-key='bitcointalk' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Telegram</td>";
                        html += "<td>"+response.detail.telegram_group+"</td>";
                        if(response.detail.telegram_group)
                            html += "<td><a href='javaScript:void(0);' data-key='telegram_group' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Blogger</td>";

                        html += "<td>"+response.detail.blogger+"</td>";
                        if(response.detail.blogger)
                            html += "<td><a href='javaScript:void(0);' data-key='blogger' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Facebook</td>";

                        html += "<td>"+response.detail.facebook+"</td>";
                        if(response.detail.facebook)
                            html += "<td><a href='javaScript:void(0);' data-key='facebook' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Twitter</td>";

                        html += "<td>"+response.detail.twitter+"</td>";
                        if(response.detail.twitter)
                            html += "<td><a href='javaScript:void(0);' data-key='twitter' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Instagram</td>";

                        html += "<td>"+response.detail.instagram+"</td>";
                        if(response.detail.instagram)
                            html += "<td><a href='javaScript:void(0);' data-key='instagram' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Linkedin</td>";

                        html += "<td>"+response.detail.linkedin+"</td>";
                        if(response.detail.linkedin)
                            html += "<td><a href='javaScript:void(0);' data-key='linkedin' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Medium</td>";

                        html += "<td>"+response.detail.medium+"</td>";
                        if(response.detail.medium)
                            html += "<td><a href='javaScript:void(0);' data-key='medium' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Embed code</td>";

                        html += "<td>"+response.detail.sharing_embed_code+"</td>";
                        if(response.detail.sharing_embed_code)
                            html += "<td><a href='javaScript:void(0);' data-key='sharing_embed_code' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";


                        html += "<tr>";
                        html += "<td>Video</td>";

                        html += "<td>"+response.detail.video_for_us+"</td>";
                        if(response.detail.video_for_us)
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
    });


</script>
