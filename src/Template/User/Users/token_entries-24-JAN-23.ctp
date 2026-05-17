<!-- Content Wrapper. Contains page content -->
<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
use Cake\Core\Configure;
//echo "<pre>";print_r($records); die;
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Token Report
        </h1>
        <ol class="breadcrumb">
            <li><a href="/user"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Token report</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
                <!-- Horizontal Form -->
                <div class="box box-success">
                    <div class="box-header">
                        <h3 class="box-title">AUDB Airdrop Token Entries</h3>
                    </div>
                    <?php $_data = $this->User->getReferralComissionTokens($user,$returnArray= true); ?>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
					<div class="my-tables clearfix">
       
                      <table id="list" class="table table-bordered table-striped">
					  <thead>
                        <tr>
                          <th>Level</th>
                          <th>Action</th>
                          <!-- <th>Token</th> -->
                        </tr>
						</thead>
                        <!-- <tr>
                          <td>Referral First Level</td>
                          <td>
                          -
                        </td>
                          <td>
                          <?php $token = 0;
                          foreach($_data['first_level'] as $value){
                            $token += $value['percentage'];
                          }
                          echo $token;
                          ?></td>
                        </tr> -->
                        <!-- <tr>
                          <td>Referral Second Level</td>
                          <td>-</td>
                          <td>
                          <?php
                            $token = 0;
                            foreach($_data['second_level'] as $value){
                              $token += $value['percentage'];
                            }
                            echo $token;
                          ?>
                        </td>
                        </tr> -->
                        <!-- <tr>
                          <td>Referral Third Level</td>
                          <td>-</td>
                          <td><?php
                            $token = 0;
                            foreach($_data['third_level'] as $value){
                              $token += $value['percentage'];
                            }
                            echo $token;
                          ?></td>
                        </tr> -->
                      
                        <tr>
                          
                          <td>Join Aussie Digital Telegram Channel<b>[AUDOfficialGroup]</b></td>
                          <td>
                          
                          <div class="form-group mx-sm-3 mb-2">
                            <label for="telegram_username" class="sr-only">Address</label>
                            <input type="text" class="form-control" id="telegram_username" value="<?php echo $records->telegram_username ?>"  name="telegram_username" placeholder="Address">
                          </div>
                         
                      
                        </td>
                         
                        </tr>
                        <tr>
                          
                          <td>Join Aussie Digital TelegramGroup <b>[AUDOfficialGroup]</b></td>
                          <td>
                          
                          <div class="form-group mx-sm-3 mb-2">
                            <label for="inputPassword2" class="sr-only">Address</label>
                            <input type="text" class="form-control" id="telegram_group"  value="<?php echo $records->telegram_group ?>"  name="telegram_group" placeholder="Address">
                          </div>
                         
                      
                        </td>
                         
                        </tr>
                        <tr>
                          <td>Join Chatezy and make an engaging post!! No spam!!<b>[www.chatezy.io]</b></td>
                          <td> 
                             <div class="form-group mx-sm-3 mb-2">
                            <label for="engaging_post" class="sr-only">Address</label>
                            <input type="text" class="form-control" id="engaging_post" value="<?php echo $records->engaging_post ?>"  name="engaging_post" placeholder="Address">
                          </div>
                        </td>
                         
                        </tr>

                        <tr>
                          <td>Register on Aussie Digital Website<b>[www.aussiedigital.io]</b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                            <label for="blogger" class="sr-only">Address</label>
                            <input type="text" class="form-control" id="blogger" value="<?php echo $records->blogger ?>"  name="blogger" placeholder="Address">
                          </div>
                          </td>
                       
                        </tr>

                        <tr>
                          <td>Like & Follow Aussie Digital Facebook Page<b>[AussieDigital]</b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                            <label for="facebook" class="sr-only">Address</label>
                            <input type="text" class="form-control" id="facebook" value="<?php echo $records->facebook ?>" name="facebook" placeholder="Address">
                          </div>
                          </td>

                     

                        </tr>

                        <tr>
                          <td>Follow Aussie Digital Twitter<b>[Aussie_Digital]</b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                            <label for="twitter" class="sr-only">Address</label>
                            <input type="text" class="form-control" id="twitter" value="<?php echo $records->twitter ?>"  name="twitter" placeholder="Address">
                          </div>
                          </td>
                       
                        </tr>

                        <tr>
                          <td>Subscribe Aussie Digital Youtube Channel<b>[Aussie Digital]</b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                            <label for="video_for_us" class="sr-only">Address</label>
                            <input type="text" class="form-control" id="video_for_us" value="<?php echo $records->video_for_us ?>" name="video_for_us" placeholder="Address">
                          </div>
                          </td>
                        
                        </tr>

                        <tr>
                          <td>Follow Aussie Digital Instagram<b>[AussieDigital.io]</b> </td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                            <label for="instagram" class="sr-only">Address</label>
                            <input type="text" class="form-control" id="instagram" value="<?php echo $records->instagram ?>"  name="instagram" placeholder="Address">
                          </div>
                          </td>
                        
                        </tr>
                        <!-- <tr>
                          <td>Linkedin</td>
                          <td><?php echo $_data['user_level']['detail']['linkedin_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['linkedin']) ? 500 : 0; ?></td>
                        </tr> -->
                        <!--<tr>
                          <td>Medium</td>
                          <td><?php /*echo $_data['user_level']['detail']['medium_link'] */?></td>
                          <td><?php /*echo ($_data['user_level']['detail']['medium']) ? 500 : 0; */?></td>
                        </tr>-->
                       
                        <tr>
                          <td>Join Aussie Digital Reddit Channel<b>[aussiedigital_25b]</b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                            <label for="sharing_embed_code" class="sr-only">Address</label>
                            <input type="text" class="form-control" id="sharing_embed_code" value="<?php echo $records->sharing_embed_code ?>"  name="sharing_embed_code" placeholder="Address">
                          </div>
                          </td>
                        
                        </tr>
                      
                      
                    
                        <tr>
                          <td>Use Your Real Name/Verify your Profile on Chatezy<b>[www.chatezy.io]</b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                            <label for="chatezy" class="sr-only">Address</label>
                            <input type="text" class="form-control" id="chatezy" value="<?php echo $records->chatezy ?>"  name="chatezy" placeholder="Address">
                          </div>
                          </td>
                         
                        </tr>
                        <button type="submit" class="btn btn-primary mb-2 submit-btn ">Submit</button>
                      </table>
                     
                       
                    </div>
                    </div>
                <!-- /.box -->
            </div>
		
        <!-- /.row -->
    </section>
    <!-- /.content -->

<!-- /.content-wrapper -->
</div>

<script>
$(document).on("click", ".submit-btn", function(){

// var id = $(this).attr('data-index');
var telegram_username = $("#telegram_username").val();
var telegram_group = $('#telegram_group').val();
var engaging_post = $('#engaging_post').val();
var blogger = $('#blogger').val();
var facebook = $('#facebook').val();
var twitter = $('#twitter').val();
var video_for_us = $('#video_for_us').val();
var instagram = $('#instagram').val();
var sharing_embed_code = $('#sharing_embed_code').val();
var chatezy = $('#chatezy').val();

// alert(column_name);

    $.ajax({
                url: '<?php echo $this->Url->build('/user/token-entries-update') ?>',
                type: 'post',
                dataType:'json',
                data:{
                   
                    telegram_username: telegram_username,
                    telegram_group: telegram_group,
                    engaging_post: engaging_post,
                    blogger: blogger,
                    facebook: facebook,
                    twitter: twitter,
                    video_for_us: video_for_us,
                    instagram: instagram,
                    sharing_embed_code: sharing_embed_code,
                    chatezy: chatezy,

                },
                dataType: 'json',
                success: function (response) {
                 //   console.log(response.ids);
                    alert(response.message);
                   // window.location.reload();

                   // if(response.message == 'approved'){

                   // var s =  "<a href='javaScript:void(0);' data-key='personal_wallet' class='"+response.class+"' data-index='"+id+"' column-name = '"+response.column_name+"'>"+response.text+"</a>";


                   // }else{
                   //  var s =  "<a href='javaScript:void(0);' data-key='personal_wallet' class='"+response.class+"' data-index='"+id+"' column-name = '"+response.column_name+"'>"+response.text+"</a>";
                   // }

                  // $('#'+response.ids).html(s);


                  //  $(".loading").css("display","none");
                }
            })


});

</script>