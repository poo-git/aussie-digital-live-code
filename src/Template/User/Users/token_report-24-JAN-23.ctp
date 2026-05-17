<!-- Content Wrapper. Contains page content -->
<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
use Cake\Core\Configure;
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
                        <h3 class="box-title">AUDB Airdrop Token Report</h3>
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
                          <th>Link</th>
                          <th>Token</th>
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
                          <td>Join Aussie Digital TelegramGroup & Telegram Channel<b>[AUDOfficialGroup]</b></td>
                          <td><?php echo $_data['user_level']['detail']['telegram_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['telegram_group']) ? 400 : 0; ?></td>
                        </tr>
                        <tr>
                          <td>Join Chatezy and make an engaging post!! No spam!!<b>[www.chatezy.io]</b></td>
                          <td><?php echo $_data['user_level']['detail']['twitter_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['twitter']) ? 200 : 0; ?></td>
                        </tr>

                        <tr>
                          <td>Register on Aussie Digital Website<b>[www.aussiedigital.io]</b></td>
                          <td><?php echo $_data['user_level']['detail']['blogger_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['blogger']) ? 400 : 0; ?></td>
                        </tr>

                        <tr>
                          <td>Like & Follow Aussie Digital Facebook Page<b>[AussieDigital]</b></td>
                          <td><?php echo $_data['user_level']['detail']['facebook_link'] ?></td>

                            <td><?php echo ($_data['user_level']['detail']['facebook']) ? 200 : 0; ?></td>

                        </tr>

                        <tr>
                          <td>Follow Aussie Digital Twitter<b>[Aussie_Digital]</b></td>
                          <td><?php echo $_data['user_level']['detail']['twitter_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['twitter']) ? 200 : 0; ?></td>
                        </tr>

                        <tr>
                          <td>Subscribe Aussie Digital Youtube Channel<b>[Aussie Digital]</b></td>
                          <td><?php echo $_data['user_level']['detail']['video_for_us_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['video_for_us']) ? 300 : 0; ?></td>
                        </tr>

                        <tr>
                          <td>Follow Aussie Digital Instagram<b>[AussieDigital.io]</b> </td>
                          <td><?php echo $_data['user_level']['detail']['instagram_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['instagram']) ? 200 : 0; ?></td>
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
                          <td><?php echo $_data['user_level']['detail']['sharing_embed_code_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['sharing_embed_code']) ? 200 : 0; ?></td>
                        </tr>
                      
                      
                    
                        <tr>
                          <td>Use Your Real Name/Verify your Profile on Chatezy<b>[www.chatezy.io]</b></td>
                          <td><?php echo $_data['user_level']['detail']['twitter_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['twitter']) ? 200 : 0; ?></td>
                        </tr>
                       
                        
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