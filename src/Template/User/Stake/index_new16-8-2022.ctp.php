<?php
if(!empty($stakeConfiguration)){
    $data = json_decode($stakeConfiguration->setting_value);
}
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.bundle.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>
<script src='https://kit.fontawesome.com/a076d05399.js'></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.css"/>
<style>
    .stake-points{
        width: 100%;
    }
    .view-graph{
        color: #fff;
        cursor: pointer;
    }
    .box-body{
        position:relative;
    }
    .box-body .dropdown-coin{
        position: absolute;top: 0px;right: 15px;
    }
    .minstake a{
        /* color:#28a745; */
        color:#2872cf;
    }

</style>
<div class="content-wrapper stake-main" >
    <section class="content-header stakeHdr clearfix">
        <h1 style="color: white;">
            Staking
        </h1>

        <ol class="breadcrumb">
            <li>
                <a href="/user" class="text-white"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active text-white">Staking</li>
        </ol>

    </section>

    <section class="content">
        <div class="alert alert-danger errorDanger" style="display: none;"></div>
        <div class="alert alert-success errorSuccess" style="display: none;"></div>
        <div class="box-body stakeBx">
            <div class="row">
                <div class="headingMid stake-points">
                    <span>Total Coin on Stake:</span>

                    <div class="audBx">
                        <a href="<?php echo $this->Url->build('/user/stake-new') ?>" data-toggle="tooltip" title="This is the amount you have on stake."><img src="/images/stake/aud-icon.png" alt=""> </a>
                        <?php if($token_type == 'aud') { ?>
                            <a href="<?php echo $this->Url->build('/user/stake-new') ?>">
                            <span class = "audfirst" style = "color:green">AUD - <?php echo $active_tokens; ?><span>
                            </a>
                        <?php }  else { ?>
                            <a href="<?php echo $this->Url->build('/user/stake-new') ?>">
                            <span >AUD - <?php echo $active_tokens; ?><span>
                            </a>
                        <?php } ?>
                    </div>
                   <!-- <div class="dgpBx"><img src="/images/stake/dgp-icon.png" alt=""> DGP - <?php /*echo $active_tokens_dgp*0.01;*/?></div>
                    <div class="dgrBx"><img src="/images/stake/dgr-icon.png" alt=""> DGR - <?php /*echo $active_tokens_dgr*0.01;*/?></div>
                    <div class="moqBx"><img src="/images/stake/moq-icon.png" alt=""> MOQ - 0</div>
-->
                    <div class="dgpBx">
                        <a href="<?php echo $this->Url->build('/user/stake-new') ?>?token=aude" data-toggle="tooltip" title="This is the amount you have on stake."><img src="/images/stake/dgp-icon.png" alt=""></a>

                        <?php if($token_type == 'aude') { ?>
                            <a href="<?php echo $this->Url->build('/user/stake-new') ?>?token=aude">
                                <span style = "color:green">AUDE - <?php echo $active_tokens_aude;?><span>
                                </a>
                        <?php } else { ?>
                            <a href="<?php echo $this->Url->build('/user/stake-new') ?>?token=aude">
                            <span>AUDE - <?php echo $active_tokens_aude;?><span></a>
                        <?php  } ?>

                    </div>

                    <div class="dgrBx">
                        <a href="<?php echo $this->Url->build('/user/stake-new') ?>?token=audb" data-toggle="tooltip" title="This is the amount you have on stake."><img src="/images/stake/dgr-icon.png" alt=""></a>
                        <?php if($token_type == 'audb') { ?>
                            <a href="<?php echo $this->Url->build('/user/stake-new') ?>?token=audb">
                            <span style = "color:green">AUDB - <?php echo $active_tokens_audb;?><span>
                            </a>
                        <?php } else { ?>
                            <a href="<?php echo $this->Url->build('/user/stake-new') ?>?token=audb">
                            <span>AUDB - <?php echo $active_tokens_audb;?><span>
                            </a>
                        <?php  } ?>
                    </div>
                    <!-- <div class="moqBx"><img src="/images/stake/moq-icon.png" alt=""> </div> -->


                </div>
            </div>
            <div class="midContainerBx">

                <div class="graph-Outer">


                    <div class="row">
                        <div class="col-lg-4">
                            <div class="meterBx">
                                <div class="meterInner">
                                    <img src="/images/stake/meter-icon.png">
                                    <div class="meter1">
                                        <strong>$<?=round($earn_from_interest/100,2) ?></strong>
                                        <span class="greenColor">Total Earn</span>

                                    </div>
                                    <div class="meter2">
                                        <?php if($token_type == 'aud') { ?>
                                            <strong>$<?=round($active_tokens/100,2) ?></strong>
                                        <?php }  elseif($token_type == 'aude') { ?>
                                            <strong>$<?=round($active_tokens_aude/100,2) ?></strong>
                                        <?php }else{ ?>
                                            <strong>$<?=round($active_tokens_audb/100,2) ?></strong>
                                        <?php } ?>
                                        
                                        <span class="greenColor">Staking Wallet</span>
                                        <i><img src="/images/stake/wallet-icon.png" alt=""></i>
                                    </div>


                                    <div style="color: #01f9fb;text-align: center;" class="meter3">
                                        <a href="javascript:void(0)" data-toggle="tooltip"
                                           data-original-title="This is the number of <?= strtoupper($token_type) ?> coins  left in your staking wallet which can be put on stake." title="">
                                            <img src="/images/info-icon-white.png">
                                        </a>
                                        <?php if($token_type == 'aud') { ?>
                                            <strong style="color: white;"><?=round($passive_tokens,2) ?></strong>
                                        <?php }  elseif($token_type == 'aude') { ?>
                                            <strong style="color: white;"><?=round($passive_tokens_aude,2) ?></strong>
                                        <?php }else{ ?>
                                            <strong style="color: white;"><?=round($passive_tokens_audb,2) ?></strong>
                                        <?php } ?>
                                        
                                        <br><span style="font-size: 14px;" class="greenColor">Total Coins</span>
                                    </div>
                                </div>

                            </div>

                        </div>

                        <?php  if($earn_from_interest > 0){  ?>
                            <div class="col-12 col-lg-8 col-md-12 graphBx">
                                <div class="my-tables clearfix">
                                    <div class="newOuter">
                                        <div>
                                            <ul class="graph-interval-ul">
                                                <li onclick="changeInterval('day')">
                                                    <div  class="graph-interval day" >All Data</div>
                                                </li>
                                                <li onclick="changeInterval('week')" >
                                                    <div class="graph-interval week">1 Week</div>
                                                </li>
                                                <li onclick="changeInterval('month')">
                                                    <div  class="graph-interval month">1 Month</div>
                                                </li>
                                            </ul>

                                            <div id="linechart" style="width: 100%; height: 290px; border-radius: 10px;"></div>

                                        </div>
                                        <div id="chartContainer" style="height: 370px; width: 100%;display: none;"></div>

                                    </div>
                                </div>

                            </div>

                        <?php }else{ ?>
                            <div class="col-12 col-lg-8 col-md-12 graphBx text-center" style="color: #fff;">
                                <div class="my-tables clearfix">
                                    <div class="newOuter" style="margin: 16%;">
                                        <h4>Stake Graph(Start staking to view on graph after one day)</h4>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="coinOuterBx clearfix">
                    <div class="row" style="margin-top:-30px">
                        <div class="col-12 col-lg-4 col-md-12">

                            <div class="intackingHd" >Initiate Staking<i class="fa fa-refresh fa-spin mint-spinner" style="font-size:24px;float:right;display: none;"></i></div>
                            <div class="stackfrmBx eqHeight" >
                                <div class="stacjkFrmHd clearfix">
                                    <div class="minstake">
                                            <span>
                                                <a href="javascript:void(0)" data-toggle="tooltip" title="This is the minimum you are allowed to stake.">
                                                    <img src="/images/info-icon-white.png" />
                                                </a>
                                                <b> Minimum Stake limit is: $<?=$minStakeLimit->setting_value ?></b>
                                            </span>

                                        <br/><br/>

                                        <span>
                                            <a href="javascript:void(0)" data-toggle="tooltip" title="This is the maximum you can put on stake in 1 day">
                                                <img src="/images/info-icon-white.png"/>
                                            </a>
                                            <b> Maximum Stake limit is: $<?=$maxStakeLimit->setting_value ?></b>
                                        </span>


                                    </div>
                                </div>
                                <div class="stakleFrmBx">
                                    <form id="stake">
                             <!--            <?php if(isset($_GET['purchased_type'])) { ?>
                                        <input type="hidden" name="purchased_type" id="purchased_type" value="<?php echo isset($_GET['purchased_type']) ? $_GET['purchased_type'] : '';?>" >
                                    <?php } ?>

                                    <?php if(isset($_GET['earned_type'])) { ?>

                                        <input type="hidden" name="earned_type" id="earned_type" value="<?php echo isset($_GET['earned_type']) ? $_GET['earned_type'] : '';?>" >

                                    <?php } ?> -->

                                        <div class="clearfix">
                                            <div class="halfBx lft">
                                                <div class="frmbx">
                                                    <select name="type" class="stakeInp" id="token_status">
                                                    <?php if($token_type == 'aud') { ?>
                                                        <option value="AUD" >AUD</option>
                                                        <option value="USD" >USD</option>
                                                    <?php } elseif ($token_type == 'aude') { ?>
                                                        <option value="AUDE" selected>AUDE</option>
                                                        <option value="USD" >USD</option>                                                   
                                                    <?php } else { ?>
                                                        <option value="AUDB">AUDB</option>
                                                        <option value="USD" >USD</option>
                                                    <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="halfBx rgt">
                                                <div class="frmbx">
                                                    <input type="text" name="tokens" id="tokens" class="stakeInp" placeholder="Enter Staking Amount" value="<?php echo isset($_POST['tokens']) ? $_POST['tokens'] : '';?>" >
                                                    <span id = "convert_value" style="color:green"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="frmbx">
                                            <select id="duration" name="duration" class="stakeInp" >
                                                <option value="">--Staking Duration --</option>
                                                <?php
                                                foreach($stake_duration as $duration){
                                                    ?>
                                                    <option value="<?php echo $duration->duration;?>"><?php echo $duration->duration;?> days</option>
                                                    <?php
                                                }
                                                ?>
                                            </select>

                                        </div>
                                        <button type="submit" name="button" onclick="return confirm('Once you confirm your tokens will be staked for the chosen duration. Do you want to confirm Staking?');" class="stakeBtn">Put on Stake</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-8 col-md-12" >

                            <div class="intackingHd">Coins to Stake</div>
                            <div class="coinTble eqHeight">
                                <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                    <tr>
                                        <th width="33%">Coins</th>
                                        <th width="33%">Price</th>
                                        <th width="34%">Interest Rate</th>
                                    </tr>
                                    <?php
                                    if(isset($data->aud_percentage) and isset($data->aud_amount)) {
                                        ?>
                                        <tr>
                                            <td><a href = "<?php echo $this->Url->build('/user/stake-new') ?>"><img src="/images/stake/aud-icon.png" alt=""></a></td>
                                            <td>$<?=$data->aud_amount?></td>
                                            <td class="greenClr"><?=$data->aud_percentage ?>%</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    <?php
                                    if(isset($data->aude_percentage) and isset($data->aude_amount)) {
                                        ?>
                                        <tr>
                                            <td><a href = "<?php echo $this->Url->build('/user/stake-new') ?>?token=aude"><img src="/images/stake/dgp-icon.png" alt=""></a></td>
                                            <td>$<?=$data->aude_amount?></td>
                                            <td class="greenClr"><?=$data->aude_percentage ?>%</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    <?php
                                    if(isset($data->audb_percentage) and isset($data->audb_amount)) {
                                        ?>
                                        <tr>
                                            <td><a href = "<?php echo $this->Url->build('/user/stake-new') ?>?token=audb"><img src="/images/stake/dgr-icon.png" alt=""></a></td>
                                            <td>$<?=$data->audb_amount?></td>
                                            <td class="greenClr"><?=$data->audb_percentage ?>%</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    <?php
                                    if(isset($data->dgp_amount) and isset($data->dgp_percentage)) {
                                        ?>
                                        <tr>
                                            <td><img src="/images/stake/dgp-icon.png" alt=""></td>
                                            <td>$<?=$data->dgp_amount?></td>
                                            <td class="greenClr"><?=$data->dgp_percentage ?>%</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    <?php
                                    if(isset($data->dgr_amount) and isset($data->dgr_percentage)) {
                                        ?>
                                        <tr>
                                            <td><img src="/images/stake/dgr-icon.png" alt=""></td>
                                            <td>$<?=$data->dgr_amount?></td>
                                            <td class="greenClr"><?=$data->dgr_percentage ?>%</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>

                                    <?php
                                    if(isset($data->moq_amount) and isset($data->moq_percentage)) {
                                        ?>
                                        <tr>
                                            <td><img src="/images/stake/moq-icon.png" alt=""></td>
                                            <td>$<?=$data->moq_amount?></td>
                                            <td class="greenClr"><?=$data->moq_percentage ?>%</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </table>
                            </div>
                        </div>

                        <div class="col-12 col-lg-12 col-md-12">
                            <div class="intackingHd">Coins on Stake</div>
                            <?php
                            if(!empty($user_stakes)) {
                                foreach ($user_stakes as $userStake) {
                                    ?>

                                    <div class="timerBx clearfix">
                                        <div class="stakeTimer_Left">
                                            <ul class="clearfix">
                                                <li>
                                                    <?php
                                                    if($userStake->coin_type == 'AUD'){
                                                        $image = '<img src="/images/stake/aud-icon.png" alt="" width="38">';
                                                    }elseif($userStake->coin_type == 'DGP'){
                                                        $image = '<img src="/images/stake/dgp-icon.png" alt="" width="38">';
                                                    }
                                                    elseif($userStake->coin_type == 'AUDE'){
                                                        $image = '<img src="/images/stake/dgp-icon.png" alt="" width="38">';
                                                    }
                                                    else{
                                                        $image = '<img src="/images/stake/dgr-icon.png" alt="" width="38">';
                                                    }
                                                    ?>

                                                    <i><?php echo  $image; ?></i>
                                                        <span>$<?=round(($userStake->tokens+($userStake->tokens*($userStake->days_diff*($per_day_percentage/100)))) *0.01,2)?></span>
                                                    <small class="greenColor">Current Value</small>
                                                </li>

                                                <li>
                                                    <i><img src="/images/stake/dollor-icon.png" alt=""></i>
                                                    <span>

                                                    $<?=$userStake->tokens*0.01  ?>
                                                    </span>
                                                    <small class="greenColor">Amount Staked</small>
                                                </li>
                                                <li>
                                                    <i><img src="/images/stake/date-blue.png" alt=""></i>
                                                    <span>

                                                    <?=$userStake->maturity_format  ?>
                                                    </span>
                                                    <small class="greenColor">Maturity Date</small>
                                                </li>
                                            </ul>
                                        </div>

                                        <div  class="timer_time" style="display: none;">
                                            <?php echo $userStake->maturity;?>
                                        </div>
                                        <div class="stakeTimer_Right">
                                            <div class="countdown"></div>
                                            <div class="countDownTxt">
                                                <ul class="clearfix">
                                                    <li>DAYS</li>
                                                    <li>HRS</li>
                                                    <li>MIN</li>
                                                    <li>SEC</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                            }
                            ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<style>
    .graph-interval-ul {padding: 0; margin: 0 0 0px 0;text-align: right;}
    .graph-interval-ul li {display: inline-block; padding: 6px 15px; color: #fff; border:1px solid #333; border-radius: 12px; margin-right: 5px;}
    .graph-interval-ul li.active {

        background: rgb(18,111,183);
        background: -moz-linear-gradient(left,  rgba(18,111,183,1) 0%, rgba(15,79,153,1) 100%);
        background: -webkit-linear-gradient(left,  rgba(18,111,183,1) 0%,rgba(15,79,153,1) 100%);
        background: linear-gradient(to right,  rgba(18,111,183,1) 0%,rgba(15,79,153,1) 100%);
        filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#126fb7', endColorstr='#0f4f99',GradientType=1 );

    }
    .graph-interval-ul li:hover{

        cursor: pointer;
        background: rgb(18,111,183);
        background: -moz-linear-gradient(left,  rgba(18,111,183,1) 0%, rgba(15,79,153,1) 100%);
        background: -webkit-linear-gradient(left,  rgba(18,111,183,1) 0%,rgba(15,79,153,1) 100%);
        background: linear-gradient(to right,  rgba(18,111,183,1) 0%,rgba(15,79,153,1) 100%);
        filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#126fb7', endColorstr='#0f4f99',GradientType=1 );

    }
    #linechart text {
        fill: white !important;
    }
    div.google-visualization-tooltip {
        width: 200px;
        height:auto;
        background-color: white;
        text-align: center;
    }

</style>

<?php if($earn_from_interest > 0){ ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.8.0"></script>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript" src="https://www.google.com/jsapi"></script>
    <script>
        $(document).ready(function() {
            google.charts.load('current', {packages: ['corechart']});
            google.charts.setOnLoadCallback(drawChart);

            changeInterval('day');
        });
        function changeInterval(val){

            $('.graph-interval-ul li.active').removeClass('active');
            $('.'+val).parent().addClass('active');

            dynamicChart(val);
        }

        function dynamicChart(val) {

            $.ajax({
                type: "POST",
                url: "<?php echo $this->Url->build(['controller' => 'Stake', 'action' => 'generateGraphNewAgain']);?>?token=<?php echo $token_type; ?>",
                data: {
                    val: val
                },
                success: function (data) {
                    data = JSON.parse(data);
                    drawGraph(data);
                }
            });
        }

        function drawGraph(graph_data){

            var data = new google.visualization.DataTable();
            data.addColumn('string', '');
            data.addColumn('number', 'Stake Wallet($)');
            data.addRows(graph_data.result.length-1);
            for(var i = 1; i <= graph_data.result.length-1;i++ )
            {
                data.setValue(i-1, 0, graph_data.result[i][0]);
            }


            console.log(graph_data.result[graph_data.result.length -1][1]+5000);
            var options = {
                animation: {
                    duration: 1,
                },
                tooltip: {isHtml: true},
                title:'Stake Graph',
                backgroundColor: '#0d2233',
                /* width:1030,
                 height:350,*/
                textStyle: {
                    color:'#fff',
                    fontSize: 20,
                    fontName: 'Arial',
                    bold: true,
                    italic: true,

                },
                hAxis: {
                    title: "Stake Interval",
                    color: '#fff',
                    fontSize: 24,
                    bold: true
                },
                vAxis: {
                    title: 'USD',
                    color: '#0000ff',
                    fontSize: 24,
                    bold: true,
                    viewWindowMode:'explicit'
                    /*viewWindow:{
                        max:graph_data.result[graph_data.result.length -1][1]+50,
                        min:graph_data.result[1][1]-50,
                    }*/
                },
                colors: ['#0E8ED6','#0cbdf1', '#0000ff', '#ff0000', '#00ff00']
                // ticks: [{v: 0, f:'Jan'},{v: 1, f:'Feb'},{v: 2, f:'Mar'},{v: 3, f:'Apr'}]
            };
            var chart = new google.visualization.LineChart(document.getElementById('linechart'));

            var index = 1;
            var chartData = graph_data.result;
            var drawChart1 = function() {
                console.log('drawChart index ' + index);
                if (index <= chartData.length-1) {
                    //data.setValue(index, 1, 2+index);
                    data.setValue(index-1, 1, chartData[index++][1]);
                    chart.draw(data, options);
                }
            }

            google.visualization.events.addListener(chart, 'animationfinish', drawChart1);
            chart.draw(data, options);
            drawChart1();
            // chart.draw(data, options);
            console.log(graph_data);
        }
        function drawChart() {
            var value = 'day';
            dynamicChart(value);

        }
    </script>
<?php } ?>
<script>

    $(document).ready(function() {
        var val = $('#token_status').val();
        $(document).on("change", "select[id^='token_status']", function() {
            if($(this).val() == "AUD"){
                $('#tokens').val('');
                $('#convert_value').text('');
                $('#tokens').attr("placeholder","AUD");
                val = $(this).val();
            }
            else if($(this).val() == 'AUDE'){
                $('#tokens').val('');
                $('#convert_value').text('');
                $('#tokens').attr("placeholder","AUDE");
                val = $(this).val();
            }
            else if($(this).val() == 'AUDB'){
                $('#tokens').val('');
                $('#convert_value').text('');
                $('#tokens').attr("placeholder","AUDB");
                val = $(this).val();
            }
            else{
                $('#tokens').val('');
                $('#convert_value').text('');
                $('#tokens').attr("placeholder","USD");
                val = $(this).val();
            }
        });
        $('#tokens').keyup(function(){

            if(val == "AUD"){
                var text_value = $('#tokens').val();
                var convert_value = text_value*.01;
                $('#convert_value').text("$"+convert_value);
            }
            else if(val == "AUDE"){
                var text_value = $('#tokens').val();
                var convert_value = text_value*.01;
                $('#convert_value').text("$"+convert_value);
            }
            else if(val == "AUDB"){
                var text_value = $('#tokens').val();
                var convert_value = text_value*.01;

                $('#convert_value').text("$"+convert_value);
            }
            else{
                // var text_value = $('#tokens').val();
                // var convert_value = text_value/.01;
                // $('#convert_value').text(convert_value+" AUD Coins");

                var text_value = $('#tokens').val();
                var convert_value = text_value/.01;
                <?php if($token_type == 'aud') { ?>
                    $('#convert_value').text(convert_value+" AUD Coins");
                <?php } ?> 
                <?php if($token_type == 'aude') { ?>
                    $('#convert_value').text(convert_value+" AUDE Coins");
                <?php } ?> 
                <?php if($token_type == 'audb') { ?>
                    $('#convert_value').text(convert_value+" AUDB Coins");
                <?php } ?> 
            }
        });

    });
</script>
<script>

    $(document).ready(function () {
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
        $.validator.addMethod("validateMint", function (value, element) {
            if (distance > 0) {
                return false;
            } else {
                return true;
            }
        }, "Sorry! Can't mint at this time.");

        $("#stake").validate({
            rules: {
                tokens: {
                    required: true,
                    validateMint: true,
                    number: true,
                },
                duration: {
                    required: true
                }
            },
            errorPlacement: function (error, element) {
                if (element.attr("name") == "tokens") {
                    $("#tokens").addClass("error");
                    $("input#tokens").after(error);
                }
                if (element.attr("name") == "duration") {
                    $("#duration").addClass("error");
                    $("select#duration").after(error);
                }
            },

            submitHandler: function () {

                $.ajax({
                    url: '<?php echo $this->Url->build('/user/stake-tokens') ?>?token=<?php echo $token_type; ?>',
                    type: "post",
                    data: $("#stake").serialize(),
                    dataType: 'json',
                    beforeSend: function (xhr) {
                        $(".mint-spinner").show();
                        xhr.setRequestHeader(
                       'X-CSRF-Token',
                     <?php echo json_encode($this->request->param('_csrfToken')); ?>      
                        )         

                    },
                    success: function (response) {

                        $(".mint-spinner").hide();

                        if (response['status']) {
                            $(".errorSuccess").html(response["message"]).show();
                            $(".errorDanger").hide();
                            location.reload();

                        } else {
                            window.scrollTo(0, 0);
                            $(".errorDanger").html(response["message"]).show();
                            $(".errorSuccess").hide();
                        }
                    }
                });
            }
        });
    });

    $(function(){
        $.each($('.timer_time'),function () {
            var t = $(this).html();
            var countDownDate = new Date(t).getTime() - (new Date().getTimezoneOffset() * 60 * 1000);
            var ts = new Date(countDownDate),
                newYear = true;

            if((new Date()) > ts){
                // The new year is here! Count towards something else.
                // Notice the *1000 at the end - time must be in milliseconds
                ts = (new Date()).getTime() + 200*24*60*60*1000;
                newYear = false;
            }
            //alert($(this).next('.stakeTimer_Right').find('.countdown').attr('class'));
            $(this).next('.stakeTimer_Right').find('.countdown').countdown({
                timestamp	: ts,
                callback	: function(days, hours, minutes, seconds){
                    //console.log( "days == > ", days);



                }
            });

        });
        $.each($(".countDays"),function () {
            $.each($(this).find(".position"),function(index,val){
                if(index > 2)
                    $(this).addClass("hide");
            });
        });

    });

    $(document).on("click",".view-graph",function () {
        var data_key = $(this).attr("data-key");
        var val = 'day';
        $('.graph-interval-ul li.active').removeClass('active');
        $('.'+val).parent().addClass('active');
        $.ajax({
            type: "POST",
            url: "<?php echo $this->Url->build(['controller' => 'Stake', 'action' => 'generateGraph']);?>",
            data: {
                val: val,
                data_key : data_key
            },
            success: function (data) {
                data = JSON.parse(data);
                drawGraph(data);
            }
        });
    });
</script>


<script>
    $(document).ready(function() {
        var maxHeight = 0;
        $(".eqHeight").each(function () {
            if ($(this).height() > maxHeight) {
                maxHeight = $(this).height();
            }
        });
        $(".eqHeight").height(maxHeight);
    });
    $(window).resize(function() {
        var maxHeight = 0;
        $(".eqHeight").each(function () {
            if ($(this).height() > maxHeight) {
                maxHeight = $(this).height();
            }
        });
        $(".eqHeight").height(maxHeight);
    });
</script>
