<?php

use Cake\I18n\Time;
use Slince\CakePermission\Model\Entity\Role;
$id = $Auth['id'];
$role = Role::findOrCreate("admin $id");

?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Dashboard
            <small>Control panel</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href=""><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Dashboard</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">

        <div class="row">
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-yellow"><i class="ion ion-ios-people-outline"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">Registered Users</span>
                        <span class="info-box-number"><?php echo $userCount; ?></span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-green"><i class="ion ion-ios-people-outline"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">Active Users</span>
                        <span class="info-box-number"><?php echo $activeUser; ?></span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
            <!-- /.col -->

            <!-- fix for small devices only -->
            <div class="clearfix visible-sm-block"></div>

            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-red"><i class="ion ion-ios-people-outline"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">Inactive Users</span>
                        <span class="info-box-number"><?php echo $inactiveUser; ?></span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-yellow"><i class="ion ion-ios-speedometer-outline"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">New Tickets</span>
                        <span class="info-box-number">
                            <?php echo $this->User->getTotalOpenTicketCount(); ?>
                        </span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
            <!-- /.col -->
        </div>

        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-red">
                    <div class="inner">
                        <h3><?php echo $stakeTokenaud; ?></h3>

                        <p>Staked AUD Tokens</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                    <?php if ($role->hasPermission("Transaction")) { ?>
                    <a href="javascript:void(0)" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    <?php } ?>
                </div>
            </div>
            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-yellow">
                    <div class="inner">
                        <h3><?php echo $this->User->getTotalPurchasedTokens('aud'); ?></h3>

                        <p>Purchased AUD Tokens</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                    <?php if ($role->hasPermission("Transaction")) { ?>
                        <a href="/admin/transactions" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    <?php } ?>
                </div>
            </div>
            
            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-green">
                    <div class="inner">
                        <h3><?php echo $this->User->getTotalClaimedTokens(); ?></h3>

                        <p>Claimed AUD Tokens</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                    <?php if ($role->hasPermission("Transaction")) { ?>
                    <a href="/admin/claimed-transactions" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    <?php } ?>
                </div>
            </div>

        </div>
        <!-- /.row -->

        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-red">
                    <div class="inner">
                        <h3><?php echo $stakeTokenaude; ?></h3>

                        <p>Staked AUDE Tokens</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                    <?php if ($role->hasPermission("Transaction")) { ?>
                    <a href="javascript:void(0)" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    <?php } ?>
                </div>
            </div>
            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-yellow">
                    <div class="inner">
                        <h3><?php echo $this->User->getTotalPurchasedTokens('aude'); ?></h3>

                        <p>Purchased AUDE Tokens</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                    <?php if ($role->hasPermission("Transaction")) { ?>
                        <a href="/admin/transactions" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    <?php } ?>
                </div>
            </div>
            
            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-green">
                    <div class="inner">
                        <h3><?php echo $this->User->getTotalClaimedTokens(); ?></h3>

                        <p>Claimed AUDE Tokens</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                    <?php if ($role->hasPermission("Transaction")) { ?>
                    <a href="/admin/claimed-transactions" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    <?php } ?>
                </div>
            </div>

        </div>
        <!-- /.row -->

        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-red">
                    <div class="inner">
                        <h3><?php echo $stakeTokenaudb; ?></h3>

                        <p>Staked AUDB Tokens</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                    <?php if ($role->hasPermission("Transaction")) { ?>
                    <a href="javascript:void(0)" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    <?php } ?>
                </div>
            </div>
            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-yellow">
                    <div class="inner">
                        <h3><?php echo $this->User->getTotalPurchasedTokens('audb'); ?></h3>

                        <p>Purchased AUDB Tokens</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                    <?php if ($role->hasPermission("Transaction")) { ?>
                        <a href="/admin/transactions" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    <?php } ?>
                </div>
            </div>
            
            <div class="col-lg-4 col-xs-4">
                <!-- small box -->
                <div class="small-box bg-green">
                    <div class="inner">
                        <h3><?php echo $this->User->getTotalClaimedTokens(); ?></h3>

                        <p>Claimed AUDB Tokens</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                    <?php if ($role->hasPermission("Transaction")) { ?>
                    <a href="/admin/claimed-transactions" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
                    <?php } ?>
                </div>
            </div>

        </div>
        <!-- /.row -->

        <div class="row">
            <div class="col-md-3">
                <!-- USERS LIST -->
                <div class="box box-danger">
                    <div class="box-header with-border">
                        <h3 class="box-title">Login log</h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
                        <ul class="users-list clearfix">
                            <?php 
                            if ($loginLogs) {
                                $i = 1;
                                foreach ($loginLogs as $loginL) {
                                    if ($loginL->user) {
                                        ?>
                                        <li>
                                            <?php $image = $loginL->user->image ? "/uploads/user/" . $loginL->user->image : "/img/user.png"; ?>
                                            <img  style="max-width: 70%;" src="<?php echo $image; ?>" alt="User Image">
                                            <a class="users-list-name" href="javaScript:void"><?php echo $loginL->user->username; ?></a>
                                            <span class="users-list-date">
                                                <?php
                                                $now = new Time($loginL->created_at);
                                                echo $now->timeAgoInWords();
                                                ?>
                                            </span>
                                        </li>
                                        <?php
                                        if (($i % 4) == 0) {
                                            echo "<div class='clearfix'></div>";
                                        }
                                        $i++;
                                    }
                                }
                            }
                            ?>

                        </ul>
                        <!-- /.users-list -->
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer text-center"></div>
                    <!-- /.box-footer -->
                </div>
                <!--/.box -->
            </div>
            <div class="col-md-9">
                <div class="row">
                     <div class="col-lg-6 col-xs-6">   
                        <div class="box box-danger">
                            <div class="box-header with-border">
                                <h3 class="box-title">AUD Coin Token Stats</h3>
                                <div class="box-tools pull-right">
                                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body no-padding">
                                <canvas id="aud-chart-area"></canvas> 
                            </div>
                        </div>
                     </div>

                     <div class="col-lg-6 col-xs-6" style="float: right;">   
                        <div class="box box-danger">
                            <div class="box-header with-border">
                                <h3 class="box-title">DIGI Token Stats</h3>
                                <div class="box-tools pull-right">
                                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body no-padding">
                                <canvas id="digi-chart-area"></canvas> 
                            </div>
                        </div>
                     </div>
                 </div>
            </div>
        </div>

    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->


<script>
    $(document).ready(function(){

        var chartData = [];

        window.onload = function() {
            var config = {
                type: 'doughnut',
                data: {datasets: [{data: chartData,backgroundColor: [window.chartColors.yellow,window.chartColors.green,],label: 'Dataset 1'}],labels: ['Total Distributed','Total Remaining Tokens']},options: {responsive: true,legend: {position: 'top',},title: {display: false,text: 'Chart.js Doughnut Chart'},animation: {animateScale: true,animateRotate: true}}
            };

            // $.ajax({
            //     url : '<?php //echo $this->Url->build('/distributed-tokens')?>',
            //     data : {
            //         token : "AUD"
            //     },
            //     dataType: 'json',
            //     success : function(response){
            //         if(response["status"]){
            //             var distributedTokens = parseFloat(response['data']['distributedTokens']);
            //             var balance = parseFloat(response['data']['balance']);
            //             distributedTokens = distributedTokens.toPrecision(30);
            //             balance = balance.toPrecision(30);
            //             config.data.datasets[0].data = [distributedTokens, balance];
            //             var ctx = document.getElementById('aud-chart-area').getContext('2d');
            //             var myDoughnut = new Chart(ctx, config);
            //         }
            //     }
            // });

            // $.ajax({
            //     url : '<?php //echo $this->Url->build('/distributed-tokens')?>',
            //     data : {
            //         token : "DIGI"
            //     },
            //     dataType: 'json',
            //     success : function(response){
            //         if(response["status"]){
            //             var config = {
            //                 type: 'doughnut',
            //                 data: {datasets: [{data: chartData,backgroundColor: [window.chartColors.yellow,window.chartColors.green,],label: 'Dataset 1'}],labels: ['Total Distributed','Total Remaining Tokens']},options: {responsive: true,legend: {position: 'top',},title: {display: false,text: 'Chart.js Doughnut Chart'},animation: {animateScale: true,animateRotate: true}}
            //             };
            //             var distributedTokens = parseFloat(response['data']['distributedTokens']);
            //             var balance = parseFloat(response['data']['balance']);
            //             distributedTokens = distributedTokens.toPrecision(30);
            //             balance = balance.toPrecision(30);
            //             config.data.datasets[0].data = [distributedTokens, balance];
            //             var ctx = document.getElementById('digi-chart-area').getContext('2d');
            //             var myDoughnut = new Chart(ctx, config);
            //         }
            //     }
            // })
        };
    });
    
</script>
