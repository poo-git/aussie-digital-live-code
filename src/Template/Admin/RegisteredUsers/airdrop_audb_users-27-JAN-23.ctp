<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
use Slince\CakePermission\Model\Entity\Role;

$id = $Auth['id'];
$role = Role::findOrCreate("admin $id");

?>
<style>
.disabled{pointer-events: none;}
.btn-margin{margin-bottom: 10px;}
#filter_by_two_factor { border-radius: 0px;border: 1px solid #d2d6de; padding: .23rem .5rem;}

.airdropModel{max-width:1200px}
.airdropModel table{width:100%;}
.airdropModel .btn_close{background: #7fabfd; border: 0;}
.airdropModel .btn_close:hover{background: #7fabfd; border: 0;}
.airdropModel .btn_close .fa-times{font-size:22px!important;}
.airdropModel table tbody tr th{background-color:#ddd;} 
.airdropModel table tbody tr td{font-size: 14px; word-break: break-all;padding: 2px 5px;} 
@media(max-width:768px){
.airdropModel{max-width:100%;}
.airdropModel table tbody tr td:nth-child(1), .airdropModel table tbody tr td:nth-child(2){word-break: normal;}
.modal-title{font-size:20px;}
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
        <div class="modal-dialog airdropModel">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header" style="background-color: #8caafd;color: #fff;">
                    <h4 class="modal-title ref-report-action">Modal1 Header</h4>
					 <button type="button" class="btn btn-default btn_close" data-dismiss="modal"><i class="fa fa-times" aria-hidden="true"></i></button>
                </div>
                <div class="modal-body">
				<div class="table-responsive">
                    <table class="table-bordered" cellpadding="5px">
                        <tr>
                            <th>Source</th>
                            <th>Username/Link</th>
                            <th style="width:178px!important;">Action</th>
                        </tr>
                        <tbody class="table-body-action">
                        </tbody>
                    </table>
                </div>
				</div>
                <div class="modal-footer" style="background-color: #8caafd;color: #fff;">
                    <input type="hidden" name="user_id" id="user_id" value="">
                   <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                </div>
            </div>

        </div>
    </div>
    <section class="content">
        <div class="box box-info">
            <div class="box-header">
                <h3 class="box-title">List of Airdrop AUBD Users</h3>
            </div>

            <span id="flash_msg"><?php echo $this->Flash->render() ?></span>
            <!-- /.box-header -->
            <div class="box-body">
                
                    <div class="filter-heading2">
                    Filter by 2FA : <select id="filter_by_two_factor">
                        <option value="All" selected> All</option>
                        <option value="Y">Enabled</option>
                        <option value="N">Disabled</option>
                    </select>
                    </div>
					</div>
					<div class="my-tables clearfix">
                    <table id="list" class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>User Name</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone No.</th>
                            <th>Date of Registration</th>
                            <!--commented by nitaj rahi @ 09-04-2019-->
                            <!--<th>Is Allowed Pre Sale</th>-->
                            <th>Staking status</th>
                            <th>User status</th>
                            <th style="width:88px!important;">Action</th>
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
                'url' : "<?php echo $this->Url->build(['controller' => 'RegisteredUsers', 'action' => 'airdropAudbUsersList']); ?>",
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
                        var actions = "&nbsp;<a href = 'javaScript:void(0);' title='View Airdrop AUDB Data' class = 'btn btn-info btn-sm view-social btn-margin' data-index='" + row['id'] + "' data-name='"+row['name']+"'><i class = 'fa fa-eye'></i> </a>";
                        //actions += "&nbsp;<a href = '<?php echo $this->Url->build('/admin/users/superdrop') ?>/?id="+row['id']+"' class = 'btn btn-info btn-sm view-social-superdrop1 btn-margin' data-index='" + row['id'] + "' data-name='"+row['name']+"'><i class = 'fa fa-upload'></i> View SuperDrop Data</a>";
                        if (row['is_stake'] == '0' && row['second_verification'] == 'Y')
                            actions += "&nbsp; <a href = 'javaScript:void(0);' title='Approve for staking' class = 'btn btn-info btn-sm approve btn-margin' data-index='" + row['id'] + "' data-name='"+row['name']+"'><i class = 'fa fa-upload'></i> </a>";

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
                    console.log(response.detail.personal_wallet_status);

                    $(".ref-report-action").html(name);
                    if(response.status && response.detail != null){
                        // var add_class = '';
                        // var text = '';

                        if(response.detail.personal_wallet_status == false){

                            var add_class_personal_wallet = "btn btn-danger btn-sm approve-btn-action";
                            var text_personal_wallet = "Request For Approve";
                        }else{

                            var add_class_personal_wallet = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_personal_wallet = "Approve";
                        }
// return false;
                        if(response.detail.bitcointalk_status == false){
                            var add_class_bitcointalk = "btn btn-danger btn-sm approve-btn-action";
                            var text_bitcointalk = "Request For Approve";
                        }else{
                            var add_class_bitcointalk = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_bitcointalk = "Approve";
                        }

                        if(response.detail.telegram_group_status == false){
                            var add_class_telegram_group = "btn btn-danger btn-sm approve-btn-action";
                            var text_telegram_group = "Request For Approve";
                        }else{
                            var add_class_telegram_group = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_telegram_group = "Approve";
                        }
                        if(response.detail.telegram_username_status == false){
                            var add_class_telegram_username = "btn btn-danger btn-sm approve-btn-action";
                            var text_telegram_username = "Request For Approve";
                        }else{
                            var add_class_telegram_username = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_telegram_username = "Approve";
                        }

                        
                        if(response.detail.blogger_status == false){
                            var add_class_blogger = "btn btn-danger btn-sm approve-btn-action";
                            var text_blogger = "Request For Approve";
                        }else{
                            var add_class_blogger = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_blogger = "Approve";
                        }

                        if(response.detail.facebook_status == false){
                            var add_class_facebook = "btn btn-danger btn-sm approve-btn-action";
                            var text_facebook = "Request For Approve";
                        }else{
                            var add_class_facebook = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_facebook = "Approve";
                        }

                         if(response.detail.twitter_status == false){
                            var add_class_twitter = "btn btn-danger btn-sm approve-btn-action";
                            var text_twitter = "Request For Approve";
                        }else{
                            var add_class_twitter = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_twitter = "Approve";
                        }

                        if(response.detail.instagram_status == false){
                            var add_class_instagram = "btn btn-danger btn-sm approve-btn-action";
                            var text_instagram = "Request For Approve";
                        }else{
                            var add_class_instagram = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_instagram = "Approve";
                        }

                        if(response.detail.linkedin_status == false){
                            var add_class_linkedin = "btn btn-danger btn-sm approve-btn-action";
                            var text_linkedin = "Request For Approve";
                        }else{
                            var add_class_linkedin = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_linkedin = "Approve";
                        }

                         if(response.detail.medium_status == false){
                            var add_class_medium = "btn btn-danger btn-sm approve-btn-action";
                            var text_medium = "Request For Approve";
                        }else{
                            var add_class_medium = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_medium = "Approve";
                        }


                         if(response.detail.sharing_embed_code_status == false){
                            var add_class_sharing_embed_code = "btn btn-danger btn-sm approve-btn-action";
                            var text_sharing_embed_code = "Request For Approve";
                        }else{
                            var add_class_sharing_embed_code = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_sharing_embed_code = "Approve";
                        }

                        if(response.detail.video_for_us_status == false){
                            var add_class_video_for_us = "btn btn-danger btn-sm approve-btn-action";
                            var text_video_for_us = "Request For Approve";
                        }else{
                            var add_class_video_for_us = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_video_for_us = "Approve";
                        }

                        if(response.detail.chatezy_status == false){
                            var add_class_chatezy_status_code = "btn btn-danger btn-sm approve-btn-action";
                            var text_chatezy_status_code = "Request For Approve";
                        }else{
                            var add_class_chatezy_status_code = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_chatezy_status_code = "Approve";
                        }

                        if(response.detail.chatezy_facebook_share_status == false){
                            var add_class_chatezy_facebook_share_status_code = "btn btn-danger btn-sm approve-btn-action";
                            var text_chatezy_facebook_share_status_code = "Request For Approve";
                        }else{
                            var add_class_chatezy_facebook_share_status_code = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_chatezy_facebook_share_status_code = "Approve";
                        }

                        if(response.detail.tradezy_on_twitter_status == false){
                            var add_class_tradezy_on_twitter_status_code = "btn btn-danger btn-sm approve-btn-action";
                            var text_tradezy_on_twitter_status_code = "Request For Approve";
                        }else{
                            var add_class_tradezy_on_twitter_status_code = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_tradezy_on_twitter_status_code = "Approve";
                        }

                        if(response.detail.tradezy_on_facebook_status == false){
                            var add_class_tradezy_on_facebook_status_code = "btn btn-danger btn-sm approve-btn-action";
                            var text_tradezy_on_facebook_status_code = "Request For Approve";
                        }else{
                            var add_class_tradezy_on_facebook_status_code = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_tradezy_on_facebook_status_code = "Approve";
                        }
                        if(response.detail.chatezy_on_twitter_status == false){
                            var add_class_chatezy_on_twitter_status_code = "btn btn-danger btn-sm approve-btn-action";
                            var text_chatezy_on_twitter_status_code = "Request For Approve";
                        }else{
                            var add_class_chatezy_on_twitter_status_code = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_chatezy_on_twitter_status_code = "Approve";
                        }
                        

                        

                        if(response.detail.engaging_post_status == false){
                            var add_class_engaging_post_status_code = "btn btn-danger btn-sm approve-btn-action";
                            var text_engaging_post_status_code = "Request For Approve";
                        }else{
                            var add_class_engaging_post_status_code = "btn btn-success btn-sm approve-btn-action disabled";
                            var text_engaging_post_status_code = "Approve";
                        }


                        // html += "<tr>";
                        // html += "<td>Personal/Ether wallet</td>";
                        // html += "<td>"+response.detail.personal_wallet+"</td>";
                        // if(response.detail.personal_wallet && response.detail.personal_wallet.trim()){
                        //     html += "<td><a href='javaScript:void(0);' data-key='personal_wallet' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i>  </a>&nbsp;<span id = 'personal_wallet'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_personal_wallet+"' data-index='"+response.detail.id+"' column-name = 'personal_wallet'>"+text_personal_wallet+"</a></span></td>";
                        // }
                        // else
                        //     html += "<td></td>";
                        // html += "</tr>";

                       /* html += "<tr>";
                        html += "<td>Bitcoin Talk</td>";
                        html += "<td>"+response.detail.bitcointalk+"</td>";
                        if(response.detail.bitcointalk && response.detail.bitcointalk.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='bitcointalk' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a>&nbsp;<span id = 'bitcointalk'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_bitcointalk+"' data-index='"+response.detail.id+"' column-name = 'bitcointalk'>"+text_bitcointalk+"</a></span></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";
*/
                        html += "<tr>";
                        html += "<td>Join Aussie Digital Telegram Channel<b>[aussiedigital]</b></td>";
                        html += "<td>"+response.detail.telegram_username+"</td>";
                        if(response.detail.telegram_username && response.detail.telegram_username.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='telegram_username' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> </a>&nbsp;<span id = 'telegram_username'><a href='javaScript:void(0);' data-key='personal_wallet' title='Approved' class='"+add_class_telegram_username+"' data-index='"+response.detail.id+"' column-name = 'telegram_username'>"+text_telegram_username+"</a></span></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Join Aussie Digital TelegramGroup<b>[AUDOfficialGroup]</b></td>";
                        html += "<td>"+response.detail.telegram_group+"</td>";
                        if(response.detail.telegram_group && response.detail.telegram_group.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='telegram_group' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> </a>&nbsp;<span id = 'telegram_group'><a href='javaScript:void(0);' data-key='personal_wallet' title='Approved' class='"+add_class_telegram_group+"' data-index='"+response.detail.id+"' column-name = 'telegram_group'>"+text_telegram_group+"</a></span></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Join Chatezy and make an engaging post!! No spam!!<b>[www.chatezy.io]</b></td>";

                        html += "<td>"+response.detail.engaging_post+"</td>";
                        if(response.detail.engaging_post && response.detail.engaging_post.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='engaging_post' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> </a>&nbsp;<span id = 'engaging_post'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_engaging_post_status_code+"' data-index='"+response.detail.id+"' column-name = 'engaging_post'>"+text_engaging_post_status_code+"</a></span></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";
        

                        html += "<tr>";
                        html += "<td>Register on Aussie Digital Website<b>[www.aussiedigital.io]</b></td>";

                        html += "<td>"+response.detail.blogger+"</td>";
                        if(response.detail.blogger && response.detail.blogger.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='blogger' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> </a>&nbsp;<span id = 'blogger'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_blogger+"' data-index='"+response.detail.id+"' column-name = 'blogger'>"+text_blogger+"</a></span></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        

                        html += "<tr>";
                        html += "<td>Like & Follow Aussie Digital Facebook Page<b>[AussieDigital]</b></td>";

                        html += "<td>"+response.detail.facebook+"</td>";
                        if(response.detail.facebook && response.detail.facebook.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='facebook' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> </a>&nbsp;<span id = 'facebook'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_facebook+"' data-index='"+response.detail.id+"' column-name = 'facebook'>"+text_facebook+"</a></span></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        

                        html += "<tr>";
                        html += "<td>Follow Aussie Digital Twitter<b>[Aussie_Digital]</b></td>";

                        html += "<td>"+response.detail.twitter+"</td>";
                        if(response.detail.twitter && response.detail.twitter.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='twitter' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> </a>&nbsp;<span id = 'twitter'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_twitter+"' data-index='"+response.detail.id+"' column-name = 'twitter'>"+text_twitter+"</a></span></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Subscribe Aussie Digital Youtube Channel<b>[Aussie Digital]</b></td>";

                        html += "<td>"+response.detail.video_for_us+"</td>";
                        if(response.detail.video_for_us && response.detail.video_for_us.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='video_for_us' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> </a>&nbsp;<span id = 'video_for_us'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_video_for_us+"' data-index='"+response.detail.id+"' column-name = 'video_for_us'>"+text_video_for_us+"</a></span></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Follow Aussie Digital Instagram<b>[AussieDigital.io]</b>  </td>";

                        html += "<td>"+response.detail.instagram+"</td>";
                        if(response.detail.instagram && response.detail.instagram.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='instagram' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> </a>&nbsp;<span id = 'instagram'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_instagram+"' data-index='"+response.detail.id+"' column-name = 'instagram'>"+text_instagram+"</a></span></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        // html += "<tr>";
                        // html += "<td>Linkedin</td>";

                        // html += "<td>"+response.detail.linkedin+"</td>";
                        // if(response.detail.linkedin && response.detail.linkedin.trim())
                        //     html += "<td><a href='javaScript:void(0);' data-key='linkedin' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> </a>&nbsp;<span id = 'linkedin'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_linkedin+"' data-index='"+response.detail.id+"' column-name = 'linkedin'>"+text_linkedin+"</a></span></td>";
                        // else
                        //     html += "<td></td>";
                        // html += "</tr>";

                        // html += "<tr>";
                        // html += "<td>Medium</td>";
                        //
                        // html += "<td>"+response.detail.medium+"</td>";
                        // if(response.detail.medium)
                        //     html += "<td><a href='javaScript:void(0);' data-key='medium' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> Delete </a>&nbsp;<span id = 'medium'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_medium+"' data-index='"+response.detail.id+"' column-name = 'medium'>"+text_medium+"</a></span></td>";
                        // else
                        //     html += "<td></td>";
                        // html += "</tr>";

                        html += "<tr>";
                        html += "<td>Join Aussie Digital Reddit Channel<b>[aussiedigital_25b]</b></td>";

                        html += "<td>"+response.detail.sharing_embed_code+"</td>";
                        if(response.detail.sharing_embed_code && response.detail.sharing_embed_code.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='sharing_embed_code' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i>  </a>&nbsp;<span id = 'sharing_embed_code'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_sharing_embed_code+"' data-index='"+response.detail.id+"' column-name = 'sharing_embed_code'>"+text_sharing_embed_code+"</a></span></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";


                       

                        html += "<tr>";
                        html += "<td>Use Your Real Name/Verify your Profile on Chatezy<b>[www.chatezy.io]</b></td>";

                        html += "<td>"+response.detail.chatezy+"</td>";
                        if(response.detail.chatezy && response.detail.chatezy.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='chatezy' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> </a>&nbsp;<span id = 'chatezy'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_chatezy_status_code+"' data-index='"+response.detail.id+"' column-name = 'chatezy'>"+text_chatezy_status_code+"</a></span></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Follow Chatezy Facebook page and share the last post<b>[Chatezy]</b></td>";

                        html += "<td>"+response.detail.chatezy_facebook_share+"</td>";
                        if(response.detail.chatezy_facebook_share && response.detail.chatezy_facebook_share.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='chatezy_facebook_share' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> </a>&nbsp;<span id = 'chatezy_facebook_share'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_chatezy_facebook_share_status_code+"' data-index='"+response.detail.id+"' column-name = 'chatezy_facebook_share'>"+text_chatezy_facebook_share_status_code+"</a></span></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";


                        html += "<tr>";
                        html += "<td>Follow Tradezy Twitter page, tag two people, and Retweet the pinned message<b>[www.twitter.com/tradezy]</b></td>";

                        html += "<td>"+response.detail.tradezy_on_twitter+"</td>";
                        if(response.detail.tradezy_on_twitter && response.detail.tradezy_on_twitter.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='tradezy_on_twitter' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> </a>&nbsp;<span id = 'tradezy_on_twitter'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_tradezy_on_twitter_status_code+"' data-index='"+response.detail.id+"' column-name = 'tradezy_on_twitter'>"+text_tradezy_on_twitter_status_code+"</a></span></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";



                        html += "<tr>";
                        html += "<td>Follow Tradezy Facebook page and share the last post <b>[www.facebook.com/Tradezy.io/]</b></td>";

                        html += "<td>"+response.detail.tradezy_on_facebook+"</td>";
                        if(response.detail.tradezy_on_facebook && response.detail.tradezy_on_facebook.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='tradezy_on_facebook' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> </a>&nbsp;<span id = 'tradezy_on_facebook'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_tradezy_on_facebook_status_code+"' data-index='"+response.detail.id+"' column-name = 'tradezy_on_facebook'>"+text_tradezy_on_facebook_status_code+"</a></span></td>";
                        else
                            html += "<td></td>";
                        html += "</tr>";

                        html += "<tr>";
                        html += "<td>Follow Chatezy Twitter page, tag 2 people, and Retweet the pinned message <b></b></td>";

                        html += "<td>"+response.detail.chatezy_on_twitter+"</td>";
                        if(response.detail.chatezy_on_twitter && response.detail.chatezy_on_twitter.trim())
                            html += "<td><a href='javaScript:void(0);' data-key='chatezy_on_twitter' title='Delete' class='btn btn-danger btn-sm delete-btn-action' data-index='"+response.detail.id+"'><i class='fa fa-trash'></i> </a>&nbsp;<span id = 'chatezy_on_twitter'><a href='javaScript:void(0);' data-key='personal_wallet' class='"+add_class_chatezy_on_twitter_status_code+"' data-index='"+response.detail.id+"' column-name = 'chatezy_on_twitter'>"+text_chatezy_on_twitter_status_code+"</a></span></td>";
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
                message: "Do you want to delete the User social data?",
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
                                    var flash = "<div class='alert alert-success alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>User data has been deleted successfully.</div>";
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
    });



$(document).on("click", ".approve-btn-action", function(){

    var id = $(this).attr('data-index');
    var column_name = $(this).attr('column-name');

        $.ajax({
                    url: '<?php echo $this->Url->build('/admin/social-status-update') ?>',
                    type: 'post',
                    dataType:'json',
                    data:{
                        id:id,
                        column_name: column_name,
                    },
                    dataType: 'json',
                    success: function (response) {
                        console.log(response.ids);
                       // window.location.reload();

                       // if(response.message == 'approved'){

                        var s =  "<a href='javaScript:void(0);' data-key='personal_wallet' class='"+response.class+"' data-index='"+id+"' column-name = '"+response.column_name+"'>"+response.text+"</a>";


                       // }else{
                       //  var s =  "<a href='javaScript:void(0);' data-key='personal_wallet' class='"+response.class+"' data-index='"+id+"' column-name = '"+response.column_name+"'>"+response.text+"</a>";
                       // }

                       $('#'+response.ids).html(s);


                        $(".loading").css("display","none");
                    }
                })


});



</script>
