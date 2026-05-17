
<style>
    #list ul li{list-style-type:none;display:inline-block;padding-right:10px}
    #list ul li:last-child{padding-right:0}

</style>


<div class="content-wrapper">
    <section class="content-header">
        <h1>Super drop <?php echo ucfirst($user->name); ?> data</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="/admin/users">Users </a></li>
            <li class="active">superdrop</li>
        </ol>
    </section>
    <div class="loading" style="display: none;">Loading&#8230;</div>
    <section class="content">
        <div class="box box-info">
            <div class="box-header">
                <h3 class="box-title">List of Superdrop data</h3>

            </div>

            <span id="flash_msg"><?php echo $this->Flash->render() ?></span>

            <div class="row">
                <div class="col-md-12">
                    <div class="box-body">
					<p class="superdropData">
                        <?php
                        if(count($apiData)){
                            foreach ($apiData as $apiLogin){

                                $apiLoginParse = json_decode($apiLogin->source_data);
                                if($apiLogin->source == 'FB'){
                                    echo "Facebook - ".$apiLoginParse->friends. " [Friends] <br/>";
                                }
                                if($apiLogin->source == 'LINKEDIN'){
                                    echo "LinkedIn - ".$apiLoginParse->firstName. " ".$apiLoginParse->lastName." [Name]<br/>";
                                }
                                if($apiLogin->source == 'REDIT'){
                                    echo "Reddit - ".$apiLoginParse->comment_karma. " [Comment karma]<br/>";
                                }
                                if($apiLogin->source == 'YOUTUBE'){
                                    echo "Youtube - ".$apiLoginParse->channelName. " [Channel]<br/>";
                                }
                                if($apiLogin->source == 'TWITTER'){
                                    echo "Twitter - ".$apiLoginParse->followers_count. " [Followers]<br/>";
                                }

                            }
                        }

                        ?>
</p>
                        <div class="my-tables clearfix supdrop">
                            <table id="list" class="table table-bordered table-striped">
                                <thead>
                                <tr>

                                    <th>Source</th>
                                    <th>Links</th>
                                    <th>Distributed</th>
                                    <th>Status</th>
                                    <th style="width:270px!important;">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                if(count($data)) {

                                    foreach ($data as $key => $value) {

                                        $twitter = !empty($value->twitter) ? explode(",", $value->twitter) : null;
                                        $facebook = !empty($value->facebook) ? explode(",", $value->facebook) : null;
                                        $linkedIn = !empty($value->linkedin) ? explode(",", $value->linkedin) : null;
                                        $youtube = !empty($value->youtube) ? explode(",", $value->youtube) : null;
                                        $reddit = !empty($value->reddit) ? explode(",", $value->reddit) : null;


                                        ?>
                                        <tr>
                                            <td>Facebook</td>
                                            <td>
                                                <?php
                                                if (count($facebook)) {
                                                    echo "<ul>";
                                                    foreach ($facebook as $fb) {
                                                        if (!empty($fb)) {
                                                            echo "<li>    <a href='" . $fb . "' target='_blank'>Click</a></li>";
                                                        }
                                                    }
                                                    echo "</ul>";
                                                } ?>
                                            </td>
                                            <td>
                                                <?php
                                                    echo !empty($value->facebook_token) ? "Yes" : "No";
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if($value->facebook_status == '2')
                                                    echo "Pending";
                                                elseif($value->facebook_status == '1')
                                                    echo "Approved";
                                                elseif($value->facebook_status == '0')
                                                    echo "Rejected";
                                                else
                                                    echo "Pending";

                                                ?>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0)" class="btn btn-success btn-sm status-change" data-index="<?php echo $value->id;?>" data-key="fb" data-status="approve"> Approve</a> &nbsp; 
                                                <a href="javascript:void(0)" class="btn btn-danger btn-sm status-change" data-index="<?php echo $value->id;?>" data-key="fb" data-status="reject">Reject <a>  &nbsp;
                                                <a href="javascript:void(0)" class="btn btn-info btn-sm token" data-index="<?php echo $value->id;?>" data-key="fb">Assign Token</a>
                                            </td>
                                        </tr>
                                        <!--twitter -->

                                        <tr>
                                            <td>Twitter</td>
                                            <td>
                                                <?php
                                                if ($twitter) {
                                                    echo "<ul>";
                                                    foreach ($twitter as $tw) {
                                                        if (!empty($tw)) {
                                                            echo "<li>    <a href='" . $tw . "' target='_blank'>Click</a></li>";
                                                        }
                                                    }
                                                    echo "</ul>";
                                                } ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo !empty($value->twitter_token) ? "Yes" : "No";
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if($value->twitter_status == '2')
                                                    echo "Pending";
                                                elseif($value->twitter_status == '1')
                                                    echo "Approved";
                                                elseif($value->twitter_status == '0')
                                                    echo "Rejected";
                                                else
                                                    echo "Pending";

                                                ?>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0)" class="btn btn-success btn-sm status-change" data-index="<?php echo $value->id;?>" data-key="twitter" data-status="approve"> Approve</a> &nbsp; 
                                                <a href="javascript:void(0)" class="btn btn-danger btn-sm status-change" data-index="<?php echo $value->id;?>" data-key="twitter" data-status="reject">Reject <a> &nbsp; 
                                                <a href="javascript:void(0)" class="btn btn-info btn-sm token" data-index="<?php echo $value->id;?>" data-key="twitter">Assign Token</a>
                                            </td>
                                        </tr>
                                        <!--linkedIn -->
                                        <tr>
                                            <td>LinkedIn</td>
                                            <td>
                                                <?php
                                                if ($linkedIn) {
                                                    echo "<ul>";
                                                    foreach ($linkedIn as $li) {

                                                        if (!empty($li)) {
                                                            echo "<li>    <a href='" . $li . "' target='_blank'>Click</a></li>";
                                                        }
                                                    }
                                                    echo "</ul>";
                                                } ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo !empty($value->linkedin_token) ? "Yes" : "No";
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if($value->linkedin_status == '2')
                                                    echo "Pending";
                                                elseif($value->linkedin_status == '1')
                                                    echo "Approved";
                                                elseif($value->linkedin_status == '0')
                                                    echo "Rejected";
                                                else
                                                    echo "Pending";

                                                ?>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0)" class="btn btn-success btn-sm status-change" data-index="<?php echo $value->id;?>" data-key="linkedin" data-status="approve"> Approve</a> &nbsp; 
                                                <a href="javascript:void(0)" class="btn btn-danger btn-sm status-change" data-index="<?php echo $value->id;?>" data-key="linkedin" data-status="reject"> Reject<a> &nbsp; 
                                                <a href="javascript:void(0)" class="btn btn-info btn-sm token" data-index="<?php echo $value->id;?>" data-key="linkedin">Assign Token</a>
                                            </td>
                                        </tr>


                                        <!--Reddit -->
                                        <tr>
                                            <td>Reddit</td>
                                            <td>
                                                <?php
                                                if ($reddit) {
                                                    echo "<ul>";
                                                    foreach ($reddit as $rt) {
                                                        if (!empty($rt)) {
                                                            echo "<li>    <a href='" . $rt . "' target='_blank'>Click</a></li>";
                                                        }
                                                    }
                                                    echo "</ul>";
                                                } ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo !empty($value->reddit_token) ? "Yes" : "No";
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if($value->reddit_status == '2')
                                                    echo "Pending";
                                                elseif($value->reddit_status == '1')
                                                    echo "Approved";
                                                elseif($value->reddit_status == '0')
                                                    echo "Rejected";
                                                else
                                                    echo "Pending";

                                                ?>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0)" class="btn btn-success btn-sm status-change" data-index="<?php echo $value->id;?>" data-key="reddit" data-status="approve">Approve </a> &nbsp;
                                                <a href="javascript:void(0)" class="btn btn-danger btn-sm status-change" data-index="<?php echo $value->id;?>" data-key="reddit" data-status="reject">Reject <a> &nbsp; 
                                                <a href="javascript:void(0)" class="btn btn-info btn-sm token" data-index="<?php echo $value->id;?>" data-key="reddit">Assign Token</a>
                                            </td>
                                        </tr>
                                        <!--Youtube -->
                                        <tr>
                                            <td>Youtube</td>
                                            <td>
                                                <?php
                                                if ($youtube) {
                                                    echo "<ul>";
                                                    foreach ($youtube as $ytb) {
                                                        if (!empty($ytb)) {
                                                            echo "<li>    <a href='" . $ytb . "' target='_blank'>Click</a></li>";
                                                        }
                                                    }
                                                    echo "</ul>";
                                                } ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo !empty($value->youtube_token) ? "Yes" : "No";
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if($value->youtube_status == '2')
                                                    echo "Pending";
                                                elseif($value->youtube_status == '1')
                                                    echo "Approved";
                                                elseif($value->youtube_status == '0')
                                                    echo "Rejected";
                                                else
                                                    echo "Pending";

                                                ?>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0)" class="btn btn-success btn-sm status-change" data-index="<?php echo $value->id;?>" data-key="youtube" data-status="approve"> Approve</a> &nbsp;
                                                <a href="javascript:void(0)" class="btn btn-danger btn-sm status-change" data-index="<?php echo $value->id;?>" data-key="youtube" data-status="reject"> Reject<a> &nbsp; 
                                                <a href="javascript:void(0)" class="btn btn-info btn-sm token" data-index="<?php echo $value->id;?>" data-key="youtube">Assign Token</a>
                                            </td>



                                        </tr>
                                        <?php

                                    }
                                }else{ ?>
                                    <tr><td colspan="5" class="text-center">No records found</td></tr>

                            <?php
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <!-- Modal for superdrop reject details and action-->
    <div class="modal fade" id="superdrop" role="dialog">
        <div class="modal-dialog" style="max-width: 500px;">

            <!-- Modal content-->
            <div class="modal-content" >
                <div class="modal-header" style="background-color: #00c0ef;color: #fff;">
                    <h4 class="modal-title ref-report-action">Reason to reject</h4>
                </div>
                <div class="modal-body">
                    Enter comment
                    <textarea class="form-control" id="comment" rows="5" cols="10"></textarea>
                    <input type="hidden" name="index" id="data-index">
                    <input type="hidden" name="key" id="data-key">
                    <div class="text-right mt-3">
                        <button type="button" class="btn btn-success" id="reject">Submit</button>
                    </div>


                </div>
                <div class="modal-footer" style="background-color: #00c0ef;color: #fff;">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>

                </div>
            </div>

        </div>
    </div>
    <div class="modal fade" id="assign" role="dialog">
        <div class="modal-dialog" style="max-width: 500px;">

            <!-- Modal content-->
            <div class="modal-content" >
                <div class="modal-header" style="background-color: #00c0ef;color: #fff;">
                    <h4 class="modal-title ref-report-action">Assign Token</h4>
                </div>
                <div class="modal-body">
                    Enter token
                    <input type="text" name="token" id="data-token">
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
    <!-- end here -->
    </div>

<script>
    $(document).ready(function () {

        $(document).on("click",".status-change",function () {
            var key = $(this).attr("data-key");
            var id = $(this).attr("data-index");
            var type = $(this).attr("data-status");

            if (type == "reject"){
                $("#data-key").val(key);
                $("#data-index").val(id);
                $("#superdrop").modal();
                return;
            }

            $.ajax({
               url : '<?php echo $this->Url->build("/admin/users/change-status") ?>',
               method : "POST",
               data : {
                   data_id : id,
                   index : key,
                   type : "approve"
               },
                success:function (response) {
                   if(response){
                       alert("Successfully approved");
                       location.reload();
                   }else{
                       alert("Sorry! Something went wrong. Please try again.");
                   }
                    console.log(response);
                }
            });
        });


        $(document).on("click","#reject",function () {
            var key = $("#data-key").val();
            var id = $("#data-index").val();
            var comment = $("#comment").val();
            var type = "reject";
            if(comment.trim() == ""){
                alert("Please enter your reason.");
                return;
            }
            $.ajax({
                url : '<?php echo $this->Url->build("/admin/users/change-status") ?>',
                method : "POST",
                data : {
                    data_id : id,
                    index : key,
                    type : type,
                    comment : comment
                },
                success:function (response) {
                    if(response){
                        alert("Successfully rejected");
                        location.reload();
                    }else{
                        alert("Sorry! Something went wrong. Please try again.");
                    }
                    console.log(response);
                }
            });
        });
        $(document).on("click",".token",function () {
            var key = $(this).attr("data-key");
            var id = $(this).attr("data-index");
            $("#data-key-token").val(key);
            $("#data-index-token").val(id);
            $("#assign").modal();

        });
        $(document).on("click","#assign-btn",function () {
            var key = $("#data-key-token").val();
            var id = $("#data-index-token").val();
            var token = $("#data-token").val();
            var regex = /^[0-9]+$/;
            if (token.trim() == ""){
                alert("Please enter token.");
                return;
            }
            if(!token.match(regex)){
                alert("Token must be number only.");
                return;
            }

            $.ajax({
                url : '<?php echo $this->Url->build("/admin/users/assign-token") ?>',
                method : "POST",
                data : {
                    data_id : id,
                    index : key,
                    token : token,
                },
                success:function (response) {
                    if(response){
                        alert("Successfully assigned token.");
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
