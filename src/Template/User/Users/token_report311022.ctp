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
        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <!-- <div class="box-header with-border">
                        <h3 class="box-title">Airdrop Token Report</h3>
                    </div> -->
                    <?php $_data = $this->User->getReferralComissionTokens($user,$returnArray= true); ?>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                      <table class="table-body-action table table-striped">
                        <tr>
                          <th colspan="3" class="text-center">Airdrop Token Report</th>
                        </tr>
                        <tr>
                          <th>Level</th>
                          <th>Link</th>
                          <th>Token</th>
                        </tr>
                        <tr>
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
                        </tr>
                        <tr>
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
                        </tr>
                        <tr>
                          <td>Referral Third Level</td>
                          <td>-</td>
                          <td><?php
                            $token = 0;
                            foreach($_data['third_level'] as $value){
                              $token += $value['percentage'];
                            }
                            echo $token;
                          ?></td>
                        </tr>

                        <tr>
                          <td>Facebook</td>
                          <td><?php echo $_data['user_level']['detail']['facebook_link'] ?></td>

                            <td><?php echo ($_data['user_level']['detail']['facebook']) ? 500 : 0; ?></td>

                        </tr>
                        <tr>
                          <td>Telegram</td>
                          <td><?php echo $_data['user_level']['detail']['telegram_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['telegram_group']) ? 5000 : 0; ?></td>
                        </tr>
                        <tr>
                          <td>Instagram</td>
                          <td><?php echo $_data['user_level']['detail']['instagram_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['instagram']) ? 500 : 0; ?></td>
                        </tr>
                        <tr>
                          <td>Linkedin</td>
                          <td><?php echo $_data['user_level']['detail']['linkedin_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['linkedin']) ? 500 : 0; ?></td>
                        </tr>
                        <!--<tr>
                          <td>Medium</td>
                          <td><?php /*echo $_data['user_level']['detail']['medium_link'] */?></td>
                          <td><?php /*echo ($_data['user_level']['detail']['medium']) ? 500 : 0; */?></td>
                        </tr>-->
                        <tr>
                          <td>Embed Code</td>
                          <td><?php echo $_data['user_level']['detail']['sharing_embed_code_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['sharing_embed_code']) ? 500 : 0; ?></td>
                        </tr>
                        <tr>
                          <td>Video</td>
                          <td><?php echo $_data['user_level']['detail']['video_for_us_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['video_for_us']) ? 5000 : 0; ?></td>
                        </tr>

                        <tr>
                          <td>Blogger</td>
                          <td><?php echo $_data['user_level']['detail']['blogger_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['blogger']) ? 10000 : 0; ?></td>
                        </tr>
                        <tr>
                          <td>Twitter</td>
                          <td><?php echo $_data['user_level']['detail']['twitter_link'] ?></td>
                          <td><?php echo ($_data['user_level']['detail']['twitter']) ? 500 : 0; ?></td>
                        </tr>

                      </table>
                    </div>
                <!-- /.box -->
            </div>
        </div>

        <!-- /.row -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
