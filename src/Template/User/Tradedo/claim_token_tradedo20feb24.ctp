<?php ?>
<style>
.token-searc-box{width:50%; height:45px; margin:0 auto 20px;}
.token-searc-box .form-control{height: 42px;border-radius: 8px; border:1px solid #000;}
.maincheck{margin-top:20px;}
.checkd .form-check-input{width:20px;height:20px;}
.checkd .form-check-label {padding-left: 8px; padding-top: 5px;}
.tokenDiv .col-lg-4:nth-child(1) .color-box{background:linear-gradient(to right, #204692 , #2ab2df);}
.tokenDiv .col-lg-4:nth-child(2) .color-box{background:linear-gradient(to right, #000000 , #cccccc);}
.tokenDiv .col-lg-4:nth-child(3) .color-box{background:linear-gradient(to right, #010100 , #f3ba2d);}
.tokenDiv .color-box{
    padding: 25px 15px  15px 15px;
    border-radius: 8px;
	min-height:290px;
	margin-top:10px;
	text-align:center;
	}
.color-box .btn-round{
	margin-bottom: 15px;
    width: 200px;
    font-weight: 600;
    font-size: 16px;
    letter-spacing: 1px;
    border-radius: 50px;
	line-height:28px;}

.color-box p{color: #fff;
    font-weight: 600;
    letter-spacing: 1px;
    font-size: 15px;
    margin-bottom: 20px;
	}
.tokenDiv .checkd h5{font-weight:600;}
.totalBal{width: 85%; margin:28px auto;}
.totalBal .white{color:#fff;font-weight:600;letter-spacing:1px;font-size:15px;margin-bottom:2px;}
.totalBal .white img{width:29px;margin-right:4px;background:#fff;border-radius:40px;padding:3px 4px;}
.totalBal .white .fa-info-circle{font-size: 20px!important;margin-left: 6px;cursor: pointer;}
.totalBal .white .fa-lock{font-size:19px!important;background:#fff;color:#2a76cc;padding:5px 9px;    border-radius:32px;margin-right:5px;position:relative;top:1px;}
.totalBal p{margin-bottom:15px; font-size: 12px;padding-left:90px}
.totalBal .color-box{text-align:left;padding:25px 15px 5px 35px; background:#3c8dbc;border-radius:8px;}
.tokenDiv .color-box .Toaud img{width:29px;margin-right:4px;background:#ffff;padding:3px 4px;
 border-radius:40px;}
.tokenDiv{margin-top:18px; margin-bottom:25px;}
.stakeTimer_Right {
    width: 100%!important;
    float: right;
}
.stakeTimer_Rights {
    width: 100%!important;
    float: right;
}
.countdownHolder {
    font: 10px/1.5 'Open Sans Condensed',sans-serif!important;
}
.countDownTxt ul li {
    font-size: 15px!important;
}
.digit.static {
    width: 24px!important;
    font-size: 18px!important;
}
.stakeTimer_Right .countDays {
    width: 30%!important;
}
.stakeTimer_Right .countMinutes {
    width: 22%!important;
}
.stakeTimer_Right .countSeconds {
    width: 22%!important;
}
.countHours {
    width: 22%!important;
}
.countDownTxt ul li:nth-child(1){
	    width: 30%!important;
}
.countDownTxt ul li{
	    width: 22%!important;
}
@media only screen and (min-width: 1280px) and (max-width: 1800px){
.position { height: 32px!important;width: 31px!important;}

}
@media screen and (min-width: 1120px) and (max-width:1280px){
	.digit.static { width: 16px!important; font-size: 16px!important;}
	.position {height: 24px !important; width: 24px !important;margin: 0 -2px !important;}
	.color-box .btn-round {width: 150px;line-height:28px;font-size: 15px;}
}
@media screen and (min-width: 920px) and (max-width:1120px){
	.digit.static { width: 15px!important; font-size: 15px!important;}
	.position {height: 20px !important; width: 20px !important;margin: 0 -2px !important;}
	.countHours { padding: 0 0px;}
	.color-box .btn-round {width: 150px;line-height:12px;font-size: 14px;}
}
@media screen and (min-width: 767px) and (max-width:920px){
	.digit.static { width: 15px!important; font-size: 15px!important;}
	.position {height: 20px !important; width: 20px !important;margin: 0 -2px !important;}
	.countHours { padding: 0 0px;}
	.color-box .btn-round {width: 150px;line-height:12px;font-size: 14px;}
	
}
@media(max-width:767px){
	.stakeTimer_Right {	width: 100%!important;float: none;margin:0 auto;}
	.tokenDiv .checkd{margin-top:15px;}
	.tokenDiv .checkd.checkfirst{margin-top:0px;}
	.color-box{	margin-top:0px;}
	.totalBal .col-md-6:nth-child(1) .color-box{margin-bottom:15px;}
	.totalBal{width:100%;margin: 0px auto 15px auto;}
	.tokenDiv .color-box{margin-top:0px; margin-bottom:15px;}
	.tokenDiv {margin-top: 0px; margin-bottom: 0px;}
}

</style>

<?php

	if($this->request->query['token'] == 'aude')
        $token_type = 'aude';
    elseif($this->request->query['token'] == 'audb')
        $token_type = 'audb';
    else
        $token_type = 'aud';//it would be aud when aud active again

?>

<div class="content-wrapper" style="min-height: 532px;background-color:#d2deee;">
    <!-- Content Header (Page header) -->
    <section class="content-header clearfix">
        <h1>Vesting Distribution</h1>
        <ol class="breadcrumb">
            <li><a href="https://staging.aussiedigital.io/user"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Vesting Distribution</li>
        </ol>
    </section>

    <!-- Main content -->
	<div class="content">

		<div class="row">
                <div class="headingMid stake-points">
                    <!-- <span>Total Coin on Stake:</span> -->

                    <div class="audBx">
                        <a href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>" data-toggle="tooltip" title="This is the vesting amount for AUD."><img src="/images/stake/aud-icon.png" alt=""> </a>
                        <?php if($token_type == 'aud') { ?>
                            <a href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>">
                            <span class = "audfirst" style = "color:green">AUD - <?php echo $user->passive_stake; ?> <span>
                            </a>
                        <?php }  else { ?>
                            <a href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>">
                            <span >AUD - <span>
                            </a>
                        <?php } ?>
                    </div>
					
                   <!-- <div class="dgpBx"><img src="/images/stake/dgp-icon.png" alt=""> DGP - <?php /*echo $active_tokens_dgp*0.01;*/?></div>
                    <div class="dgrBx"><img src="/images/stake/dgr-icon.png" alt=""> DGR - <?php /*echo $active_tokens_dgr*0.01;*/?></div>
                    <div class="moqBx"><img src="/images/stake/moq-icon.png" alt=""> MOQ - 0</div>-->
					
                    <div class="audBx dgpBx">
                        <a href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>?token=aude" data-toggle="tooltip" title="This is the vesting amount for AUDE."><img src="/images/stake/dgp-icon.png" alt=""></a>

                        <?php if($token_type == 'aude') { ?>
                            <a href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>?token=aude">
                                <span class="audfirst" style="color:green">AUDE - <?php echo $user->passive_stake_aude; ?> <span>
                                </a>
                        <?php } else { ?>
                            <a href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>?token=aude">
                            <span>AUDE - <span></a>
                        <?php  } ?>

                    </div>

                    <div class="audBx dgrBx">
                        <a href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>?token=audb" data-toggle="tooltip" title="This is the vesting amount for AUDB."><img src="/images/stake/dgr-icon.png" alt=""></a>
                        <?php if($token_type == 'audb') { ?>
                            <a href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>?token=audb">
                            <span class="audfirst" style="color:green">AUDB - <?php echo $user->passive_stake_audb; ?> <span>
                            </a>
                        <?php } else { ?>
                            <a href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>?token=audb">
                            <span>AUDB - <span>
                            </a>
                        <?php  } ?>
                    </div>
                    <!-- <div class="moqBx"><img src="/images/stake/moq-icon.png" alt=""> </div> -->


                </div>
            </div>


    <!-- <div class="row">
		<div class="col-md-12">
			<div class="token-searc-box"> 
				<form action="">  
					  <div class="input-group mb-4">  
						<input type="search" placeholder="Search By Tokem Name" aria-describedby="button-addon5" class="form-control">    
					  </div> 
				</form>				  
			</div>
	</div>
	</div> -->
	<hr/>
	<!-- <div class="row maincheck">
		<div class="col-md-4">
			<div class="form-check checkd">
				<input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
				<label class="form-check-label" for="inlineCheckbox1">ALL</label>
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-check checkd">
				<input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
				<label class="form-check-label" for="inlineCheckbox1">CLAIM</label>
			</div>
		</div>
		<div class="col-md-4">
		<div class="form-check checkd">
				<input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
				<label class="form-check-label" for="inlineCheckbox1">UNCLAIMED</label>
			</div>
		</div>
	</div> -->

	
	<div class="row totalBal">
		<div class="col-md-6">
		<!--<h5>AUSSIE DIGITAL</h5>-->
			<div class="color-box">
			<?php if($token_type == 'aud' ) { ?>
				<div class="white"><img src="/images/stake/29aud-coin.png" id="authQrCode"> TOTAL AUD BALANCE <span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total claimed tokens/Available for transfers"></span></div>
				<p><?php echo $user->passive_stake; ?></p>
			<?php } else if($token_type == 'aude') { ?>
				<div class="white"><img src="/images/stake/29aude-coin.png" id="authQrCode"> TOTAL AUDE BALANCE <span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total claimed tokens/Available for transfers"></span></div>
				<p><?php echo $user->passive_stake_aude; ?></p>
			<?php } else { ?>
				<div class="white"><img src="/images/stake/29audb-coin.png" id="authQrCode"> TOTAL AUDB BALANCE <span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total claimed tokens/Available for transfers"></span></div>
				<p><?php echo $user->passive_stake_audb; ?></p>
			<?php } ?>
			</div>
		</div>
		<div class="col-md-6">
		<!--<h5>USERNAME</h5>-->
			<div class="color-box">

			<?php if($token_type == 'aud' ) { ?>

				<div class="white"><i class="fa fa-lock"></i> LOCKED AUD TOKEN <span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total locked vesting tokens"></span></div>
				<?php if(!empty($msg_for_no_tradedo_aud)) { ?>
					<p>0</p>
				<?php } else { ?>
					<p><?php echo $transfer_from_tradedo_aud; ?></p>
				<?php } ?>

			<?php } else if($token_type == 'aude') { ?>

				<div class="white"><i class="fa fa-lock"></i> LOCKED AUDE TOKEN <span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total locked vesting tokens"></span></div>
				<?php if(!empty($msg_for_no_tradedo_aude)) { ?>
					<p>0</p>
				<?php } else { ?>
					<p><?php echo $transfer_from_tradedo_aude; ?></p>
				<?php } ?>

			<?php } else { ?>

				<div class="white"><i class="fa fa-lock"></i> LOCKED AUDB TOKEN <span class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total locked vesting tokens"></span></div>
				<?php if(!empty($msg_for_no_tradedo_audb)) { ?>
					<p>0</p>
				<?php } else { ?>
					<p><?php echo $transfer_from_tradedo_audb; ?></p>
				<?php } ?>

			<?php } ?>
			</div>
		</div>
	</div>
	<hr/>
	<?php if($register_date <= '2024-01-25') { ?>
	<div class="row tokenDiv">
	<?php if($token_type == 'aud') { ?>
		<div class="col-lg-4 col-md-6 col-sm-6">
			<!--<div class="checkd checkfirst">
				<h5>TOKEN NAME: AUD</h5>
			</div>-->
			<div class="color-box">
				<?php if(!empty($msg_for_no_tradedo_aud)) { ?>
				<p><?php echo $msg_for_no_tradedo_aud; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round">QUARTER 2</button>
				<p class="Toaud"><img src="/images/stake/29aud-coin.png" alt="aud coin"> TOKEN NAME: AUD</p>
				<p>AMOUNT: <?php echo $transfer_from_tradedo_aud_q2 . " TOKENS"; ?></p>
				<p class="timer_time" style="display: none;"><?php echo $timer_for_aud; ?></p> 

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

			<?php } ?>
			<?php if(empty($msg_for_no_tradedo_aud)) { ?>
				<?php if($timer_for_aud == 0){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate"]); ?>
						<input type = "hidden" name = "token_type" value = "aud">
						<button type="submit" class="btn btn-success btn-round" <?php echo $disabled_aud; ?>>CLAIM NOW</button>
					</form>
				<?php }else{ ?>
					<button type="button" class="btn btn-danger btn-round" disabled>CLAIM NOW</button>
				<?php } ?>
			<?php } ?>
			</div>
		</div>
	<?php } else if($token_type == 'aude') { ?>
		<div class="col-lg-4 col-md-6 col-sm-6">
			<!--<div class="checkd">
				<h5>TOKEN NAME: AUDE</h5>
			</div>-->
			<div class="color-box">
			<?php if(!empty($msg_for_no_tradedo_aude)) { ?>
				<p><?php echo $msg_for_no_tradedo_aude; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round">QUARTER 2</button>
				<p class="Toaud"><img src="/images/stake/29aude-coin.png" alt="aude coin"> TOKEN NAME: AUDE</p>
				<p>AMOUNT: <?php echo $transfer_from_tradedo_aude_q2 . " TOKENS"; ?></p>
				<p class="timer_time1" style="display: none;"><?php echo $timer_for_aude; ?></p>
				<!-- <p>TIME LEFT: <?php //echo $timer_for_aude; ?></p> -->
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
			<?php } ?>
			<?php if(empty($msg_for_no_tradedo_aude)) { ?>
				<?php if($timer_for_aude == 0){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate"]); ?>
						<input type = "hidden" name = "token_type" value = "aude">
						<button type="submit" class="btn btn-success btn-round" <?php echo $disabled_aude; ?>>CLAIM NOW</button>
					</form>
				<?php }else{ ?>
					<button type="button" class="btn btn-danger btn-round" disabled>CLAIM NOW</button>
				<?php } ?>
			<?php } ?>
			</div>
		</div>
	<?php } else  { ?>
		<div class="col-lg-4 col-md-6 col-sm-6">
			<!--<div class="checkd">
				<h5>TOKEN NAME: AUDB</h5>
			</div>-->
			<div class="color-box">
			<?php if(!empty($msg_for_no_tradedo_audb)) { ?>
				<p><?php echo $msg_for_no_tradedo_audb; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round">QUARTER 2</button>
				<p class="Toaud"><img src="/images/stake/29audb-coin.png" alt="audb coin"> TOKEN NAME: AUDB</p>
				<p>AMOUNT: <?php echo $transfer_from_tradedo_audb_q2 . " TOKENS"; ?></p>
				<p class="timer_time2" style="display: none;"><?php echo $timer_for_audb; ?></p>
				<!-- <p>TIME LEFT: <?php //echo $timer_for_audb; ?></p> -->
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
			<?php } ?>
			<?php if(empty($msg_for_no_tradedo_audb)) { ?>
				<?php if($timer_for_audb == 0){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate"]); ?>
						<input type = "hidden" name = "token_type" value = "audb">
						<button type="submit" class="btn btn-success btn-round" <?php echo $disabled_audb; ?>>CLAIM NOW</button>
					</form>
				<?php }else{ ?>
					<button type="button" class="btn btn-danger btn-round" disabled>CLAIM NOW</button>
				<?php } ?>
			<?php } ?>
			</div>
		</div>
	<?php } ?>
		<!-- <div class="col-md-6">
			<div class="color-box">
				<button type="button" class="btn btn-primary btn-round">QUARTER 2</button>
				<p>TOKEN NAME: AUD</p>
				<p>AMOUNT: 10000</p>
				<p>TIME LEFT:89 DAYS : 24HRS : 50MIN</p>
				<button type="button" class="btn btn-success btn-round">CLAIM NOW</button>
			</div>
		</div> -->
	</div>

	<!-- Quarter 2 -->
	<div class="row tokenDiv">
	<?php if($token_type == 'aud') { ?>
		<div class="col-lg-4 col-md-6 col-sm-6">
			<!--<div class="checkd checkfirst">
				<h5>TOKEN NAME: AUD</h5>
			</div>-->
			<div class="color-box">
				<?php if(!empty($msg_for_no_tradedo_aud)) { ?>
				<p><?php echo $msg_for_no_tradedo_aud; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round">QUARTER 1</button>
				<p class="Toaud"><img src="/images/stake/29aud-coin.png" alt="aud coin"> TOKEN NAME: AUD</p>
				<p>AMOUNT: <?php echo $user->after_transfer_tradedo_per_aud /*$transfer_from_tradedo_aud */ . " TOKENS"; ?></p>
				<p>TIME LEFT: <?php echo $timer_for_aud_quarter1; ?></p>
			<?php } ?>
			<?php if(empty($msg_for_no_tradedo_aud)) { ?>
				<?php if($timer_for_aud == 0){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate"]); ?>
						<input type = "hidden" name = "token_type" value = "aud">
						<button type="submit" class="btn btn-success btn-round" <?php echo $disabled_aud; ?>>CLAIMED</button>
					</form>
				<?php }else{ ?>
					<button type="button" class="btn btn-danger btn-round" disabled>CLAIMED</button>
				<?php } ?>
			<?php } ?>
			</div>
		</div>
	<?php } else if($token_type == 'aude') { ?>
		<div class="col-lg-4 col-md-6 col-sm-6">
			<!--<div class="checkd">
				<h5>TOKEN NAME: AUDE</h5>
			</div>-->
			<div class="color-box">
			<?php if(!empty($msg_for_no_tradedo_aude)) { ?>
				<p><?php echo $msg_for_no_tradedo_aude; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round">QUARTER 1</button>
				<p class="Toaud"><img src="/images/stake/29aude-coin.png" alt="aude coin"> TOKEN NAME: AUDE</p>
				<p>AMOUNT: <?php echo $user->after_transfer_tradedo_per_aude /*$transfer_from_tradedo_aude*/ . " TOKENS"; ?></p>
				<p>TIME LEFT: <?php echo $timer_for_aude_quarter1; ?></p>
			<?php } ?>
			<?php if(empty($msg_for_no_tradedo_aude)) { ?>
				<?php if($timer_for_aude == 0){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate"]); ?>
						<input type = "hidden" name = "token_type" value = "aude">
						<button type="submit" class="btn btn-success btn-round" <?php echo $disabled_aude; ?>>CLAIMED</button>
					</form>
				<?php }else{ ?>
					<button type="button" class="btn btn-danger btn-round" disabled>CLAIMED</button>
				<?php } ?>
			<?php } ?>
			</div>
		</div>
	<?php } else  { ?>
		<div class="col-lg-4 col-md-6 col-sm-6">
			<!--<div class="checkd">
				<h5>TOKEN NAME: AUDB</h5>
			</div>-->
			<div class="color-box">
			<?php if(!empty($msg_for_no_tradedo_audb)) { ?>
				<p><?php echo $msg_for_no_tradedo_audb; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round">QUARTER 1</button>
				<p class="Toaud"><img src="/images/stake/29audb-coin.png" alt="audb coin"> TOKEN NAME: AUDB</p>
				<p>AMOUNT: <?php echo $user->after_transfer_tradedo_per_audb /*$transfer_from_tradedo_audb*/ . " TOKENS"; ?></p>
				<p>TIME LEFT: <?php echo $timer_for_audb_quarter1; ?></p>
			<?php } ?>
			<?php if(empty($msg_for_no_tradedo_audb)) { ?>
				<?php if($timer_for_audb == 0){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate"]); ?>
						<input type = "hidden" name = "token_type" value = "audb">
						<button type="submit" class="btn btn-success btn-round" <?php echo $disabled_audb; ?>>CLAIMED</button>
					</form>
				<?php }else{ ?>
					<button type="button" class="btn btn-danger btn-round" disabled>CLAIMED</button>
				<?php } ?>
			<?php } ?>
			</div>
		</div>
	<?php } ?>
		<!-- <div class="col-md-6">
			<div class="color-box">
				<button type="button" class="btn btn-primary btn-round">QUARTER 2</button>
				<p>TOKEN NAME: AUD</p>
				<p>AMOUNT: 10000</p>
				<p>TIME LEFT:89 DAYS : 24HRS : 50MIN</p>
				<button type="button" class="btn btn-success btn-round">CLAIM NOW</button>
			</div>
		</div> -->
	</div>
<?php } ?>
	</div>
    <!-- /.content -->

</div>

<script type="text/javascript">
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

    $(function(){
        $.each($('.timer_time1'),function () {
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

    $(function(){
        $.each($('.timer_time2'),function () {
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
</script>