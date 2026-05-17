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
        AUDB Airdrop Token Entries
        </h1>
        <ol class="breadcrumb">
            <li><a href="/user"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">AUDB Airdrop Token Entries</li>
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
					<div class="my-tables clearfix audbEntery">
       
       
                      <table id="list" class="table table-bordered table-striped audbTokenEntry">
					  <thead>
                        <tr>
                          <th>Level</th>
                          <th>Link</th>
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
                          
                          <td>Join Aussie Digital Telegram Channel<b>[aussiedigital]</b></td>
                          <td>
                          
                          <div class="form-group mx-sm-3 mb-2">
                            
                            <?php if(empty($records->telegram_username_status)){ ?>
                            <input type="text" class="form-control" id="telegram_username" value="<?php echo $records->telegram_username ?>"  name="telegram_username" placeholder="Enter Telegram Username">
                              <?php }else{ ?>
                                <label><?php echo $records->telegram_username ?></label>
                                <?php } ?>
                          </div>
                         
                      
                        </td>
                         
                        </tr>
                        <tr>
                          
                          <td>Join Aussie Digital TelegramGroup <b>[AUDOfficialGroup]</b></td>
                          <td>
                          
                          <div class="form-group mx-sm-3 mb-2">
                          <?php if(empty($records->telegram_group_status)){ ?>
                            <input type="text" class="form-control" id="telegram_group"  value="<?php echo $records->telegram_group ?>"  name="telegram_group" placeholder="Enter Telegram Username">
                            <?php }else{ ?>
                                <label><?php echo $records->telegram_group ?></label>
                                <?php } ?>
                          </div>
                         
                      
                        </td>
                         
                        </tr>
                        <tr>
                          <td>Join Chatezy and make an engaging post!! No spam!!<b>[www.chatezy.io]</b></td>
                          <td> 
                             <div class="form-group mx-sm-3 mb-2">
                             <?php if(empty($records->engaging_post_status)){ ?>
                            <input type="text" class="form-control" id="engaging_post" value="<?php echo $records->engaging_post ?>"  name="engaging_post" placeholder="Enter Chatezy Username/Email">
                            <?php }else{ ?>
                                <label><?php echo $records->engaging_post ?></label>
                                <?php } ?>
                          </div>
                        </td>
                         
                        </tr>

                        <tr>
                          <td>Register on Aussie Digital Website<b>[www.aussiedigital.io]</b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                          <?php if(empty($records->blogger_status)){ ?>
                            <input type="text" class="form-control" id="blogger" value="<?php echo $records->blogger ?>"  name="blogger" placeholder="Enter your Aussie digital email">
                            <?php }else{ ?>
                                <label><?php echo $records->blogger ?></label>
                                <?php } ?>
                          </div>
                          </td>
                       
                        </tr>

                        <tr>
                          <td>Like & Follow Aussie Digital Facebook Page<b>[AussieDigital]</b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                          <?php if(empty($records->facebook_status)){ ?>
                            <input type="text" class="form-control" id="facebook" value="<?php echo $records->facebook ?>" name="facebook" placeholder="Enter Facebook profile link">
                            <?php }else{ ?>
                                <label><?php echo $records->facebook ?></label>
                                <?php } ?>
                          </div>
                          </td>

                     

                        </tr>

                        <tr>
                          <td>Follow Aussie Digital Twitter<b>[Aussie_Digital]</b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                          <?php if(empty($records->twitter_status)){ ?>
                            <input type="text" class="form-control" id="twitter" value="<?php echo $records->twitter ?>"  name="twitter" placeholder="Link-Username">
                            <?php }else{ ?>
                                <label><?php echo $records->twitter ?></label>
                                <?php } ?>
                          </div>
                          </td>
                       
                        </tr>

                        <tr>
                          <td>Subscribe Aussie Digital Youtube Channel<b>[Aussie Digital]</b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                          <?php if(empty($records->video_for_us_status)){ ?>
                            <input type="text" class="form-control" id="video_for_us" value="<?php echo $records->video_for_us ?>" name="video_for_us" placeholder="Link-Username">
                            <?php }else{ ?>
                                <label><?php echo $records->video_for_us ?></label>
                                <?php } ?>
                          </div>
                          </td>
                        
                        </tr>

                        <tr>
                          <td>Follow Aussie Digital Instagram<b>[AussieDigital.io]</b> </td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                          <?php if(empty($records->instagram_status)){ ?>
                            <input type="text" class="form-control" id="instagram" value="<?php echo $records->instagram ?>"  name="instagram" placeholder="Link-Username">
                            <?php }else{ ?>
                                <label><?php echo $records->instagram ?></label>
                                <?php } ?>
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
                          <?php if(empty($records->sharing_embed_code_status)){ ?>
                            <input type="text" class="form-control" id="sharing_embed_code" value="<?php echo $records->sharing_embed_code ?>"  name="sharing_embed_code" placeholder="Link-Username">
                            <?php }else{ ?>
                                <label><?php echo $records->sharing_embed_code ?></label>
                                <?php } ?>
                          </div>
                          </td>
                        
                        </tr>
                      
                      
                    
                        <tr>
                          <td>Use Your Real Name/Verify your Profile on Chatezy<b>[www.chatezy.io]</b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                          <?php if(empty($records->chatezy_status)){ ?>
                            <input type="text" class="form-control" id="chatezy" value="<?php echo $records->chatezy ?>"  name="chatezy" placeholder="Link-Username">
                            <?php }else{ ?>
                                <label><?php echo $records->chatezy ?></label>
                                <?php } ?>
                          </div>
                          </td>
                         
                        </tr>

                        <tr>
                          <td>Follow Chatezy Facebook page and share the last post<b>[Chatezy]</b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                          <?php if(empty($records->chatezy_facebook_share_status)){ ?>
                            <input type="text" class="form-control" id="chatezy_facebook_share" value="<?php echo $records->chatezy_facebook_share ?>"  name="chatezy_facebook_share" placeholder="Link-Username">
                            <?php }else{ ?>
                                <label><?php echo $records->chatezy_facebook_share ?></label>
                                <?php } ?>
                          </div>
                          </td>
                         
                        </tr>

                        <tr>
                          <td>Follow Tradezy Twitter page, tag two people, and Retweet the pinned message<b>[www.twitter.com/tradezy]</b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                          <?php if(empty($records->tradezy_on_twitter_status)){ ?>
                            <input type="text" class="form-control" id="tradezy_on_twitter" value="<?php echo $records->tradezy_on_twitter ?>"  name="tradezy_on_twitter" placeholder="Link-Username">
                            <?php }else{ ?>
                                <label><?php echo $records->tradezy_on_twitter ?></label>
                                <?php } ?>
                          </div>
                          </td>
                         
                        </tr>

                        <tr>
                          <td>Follow Tradezy Facebook page and share the last post <b>[www.facebook.com/Tradezy.io/]</b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                          <?php if(empty($records->tradezy_on_facebook_status)){ ?>
                            <input type="text" class="form-control" id="tradezy_on_facebook" value="<?php echo $records->tradezy_on_facebook ?>"  name="tradezy_on_facebook" placeholder="Enter Facebook profile link">
                            <?php }else{ ?>
                                <label><?php echo $records->tradezy_on_facebook ?></label>
                                <?php } ?>
                          </div>
                          </td>
                         
                        </tr>

                        <tr>
                          <td>Follow Chatezy Twitter page, tag 2 people, and Retweet the pinned message <b></b></td>
                          <td>
                          <div class="form-group mx-sm-3 mb-2">
                          <?php if(empty($records->chatezy_on_twitter_status)){ ?>
                            <input type="text" class="form-control" id="chatezy_on_twitter" value="<?php echo $records->chatezy_on_twitter ?>"  name="chatezy_on_twitter" placeholder="Link-Username">
                            <?php }else{ ?>
                                <label><?php echo $records->chatezy_on_twitter ?></label>
                                <?php } ?>
                          </div>
                          </td>
                         
                        </tr>
                        <button type="submit" class="btn btn-primary mb-2 submit-btn ">Submit AUDB Airdrop Entries</button>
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
var chatezy_facebook_share = $('#chatezy_facebook_share').val();

var blogger = $('#blogger').val();
var facebook = $('#facebook').val();
var twitter = $('#twitter').val();
var video_for_us = $('#video_for_us').val();
var instagram = $('#instagram').val();
var sharing_embed_code = $('#sharing_embed_code').val();
var chatezy = $('#chatezy').val();
var tradezy_on_twitter = $('#tradezy_on_twitter').val();
var tradezy_on_facebook = $('#tradezy_on_facebook').val();
var chatezy_on_twitter = $('#chatezy_on_twitter').val();


// if(telegram_username==''){
// alert('Please Enter Join Aussie Digital Telegram Channe');
// return false;
// }
// if(telegram_group==''){
//   alert('Please Enter Join Aussie Digital TelegramGroup ');
//   return false;
// }
// if(engaging_post==''){
//   alert('Please Enter Join Chatezy and make an engaging post!! No spam!!');
//   return false;
// }


// alert(column_name);

    $.ajax({
                url: '<?php echo $this->Url->build('/user/token-entries-update') ?>',
                type: 'post',
                dataType:'json',
                data:{
                   
                    telegram_username: telegram_username,
                    telegram_group: telegram_group,
                    engaging_post: engaging_post,
                    chatezy_facebook_share: chatezy_facebook_share,                    
                    blogger: blogger,
                    facebook: facebook,
                    twitter: twitter,
                    video_for_us: video_for_us,
                    instagram: instagram,
                    sharing_embed_code: sharing_embed_code,
                    chatezy: chatezy,
                    tradezy_on_twitter: tradezy_on_twitter,
                    tradezy_on_facebook: tradezy_on_facebook,
                    chatezy_on_twitter: chatezy_on_twitter,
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