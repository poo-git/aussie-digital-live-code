<?php ?>
<style>
.vest_token .headingMid{
	width: 100%;background:linear-gradient(to top, #000000 0%, #1691c0 100%);
	padding: 8px 0px;border-radius: 6px;
	}
.vest_token .headingMid .audBx{padding:0px 30px;}
.vest_token .headingMid a.Vtab>span{    
    background: linear-gradient(to top, #041422 0%, #43caff 100%);
    border-radius: 15px;
    border: 2px solid #1b84ad;
    padding: 3px 25px;
	}
	
.vest_token .headingMid a.Vtab .btg{
    background: #00acf2;
    border: 1px solid #0e1e25;
}	
.vest_token .headingMid a.Vtab .btb{
	background: #676261;
    border: 1px solid #3d3333;
}		
.vest_token .headingMid a.Vtab .bty{
	background: linear-gradient(to top, #7d5a01, #b6811a);
    border: 1px solid #292217;
}		
.vest_token .headingMid a.Vtab>span{font-size: 18px;color:#fff;}
.vest_token .headingMid a.Vtab span span{font-size: 18px;color:#fff;padding-right: 0px}

.vest_token .headingMid img { 
	vertical-align: top; margin-right: 0px; width: 33px;
    background: #fff; border-radius: 31px; padding: 3px 4px;
	}
	
.vest_token .headingMid a.audbg{display: inline-block;
    background: linear-gradient(to right, #000609 0%, #00a9ec 100%);
    padding: 2px;
    margin-right: 4;
    border-radius: 50%;
	}
.vest_token .headingMid a.audebg{display: inline-block;
    background: linear-gradient(to right, #070707, #c4c4c4);
    padding: 2px;
    margin-right: 4;
    border-radius: 50%;
	}
.vest_token .headingMid a.audbbg{display: inline-block;
    background: linear-gradient(to right, #080601 , #f1ac24);
    padding: 2px;
     margin-right: 4;
    border-radius: 50%;
	}
	
.token-searc-box{width:50%; height:45px; margin:0 auto 20px;}
.token-searc-box .form-control{height: 42px;border-radius: 8px; border:1px solid #000;}
.maincheck{margin-top:20px;}
.checkd .form-check-input{width:20px;height:20px;}
.checkd .form-check-label {padding-left: 8px; padding-top: 5px;}
.tokenDiv .colBox .quart-aud{background: linear-gradient(to top, #000609 0%, #00a9ec 100%);}
.tokenDiv .colBox .quart-aude{background: linear-gradient(to top, #070707, #c4c4c4);}
.tokenDiv .colBox .quart-audb{background: linear-gradient(to top, #080601 , #f1ac24);}

.tokenDiv .colBox .color-box .btn-danger{
	border: 1px solid;
    border-image: linear-gradient(to bottom, #dc3545, #2196F3) 1;
	/*background-image: url("/images/btn-red.png");
	height: 42px;*/
}
.tokenDiv .colBox .color-box .btn.btnGreen{
	border: 1px solid;
    border-image: linear-gradient(to bottom, #70d000, #2196F3) 1;
}

.tokenDiv .color-box{
    padding: 25px 15px  15px 15px;
    border-radius: 28px;
	min-height:330px;
	margin-top:10px;
	text-align:center;
	}
.tokenDiv .color-box .btn-round{
	margin-bottom: 15px;
    width: 175px;
    font-weight: 600;
    font-size: 19px;
    letter-spacing: 1px;
    border-radius: 4px;
    line-height: 34px;
}
.tokenDiv .color-box .btn-round.btn_aud{    
	background: linear-gradient(to top, #000000 0%, #17b1ed 100%);
    border-radius: 27px;
    border: 2px solid #06516e;
	}
.tokenDiv .color-box .btn-round.btn_aude{    
	background: linear-gradient(to top, #070707, #c4c4c4);
    border-radius: 27px;
    border: 2px solid #535353;
	}
.tokenDiv .color-box .btn-round.btn_audb{    
	background: linear-gradient(to top, #080601 , #f1ac24);
    border-radius: 27px;
    border: 2px solid #35250b;
	}
.tokenDiv .color-box .btn-round{
	background: linear-gradient(to top, #262121 0%, #ff0000 77%);
	}
.tokenDiv .color-box .btn-round.btnGreen{
	border-color:#008242!important;
	background: linear-gradient(to top, #000000 0%, #00d53c 90%);
	}

.tokenDiv .color-box p{color: #fff;
    font-weight: 600;
    letter-spacing: 1px;
    font-size: 17px;
    margin-bottom: 20px;
	}
	
.tokenDiv .btn-primary:focus {
    box-shadow: 0 0 0 0 rgba(0,123,255,.5);
}
	
.tokenDiv .checkd h5{font-weight:600;}
.totalBal{width: 85%; margin:10px auto 0px auto;}
.totalBal .white{
	color:#fff;	font-weight:600; letter-spacing:1px; font-size:17px;
	margin-bottom:2px; border-top-right-radius:20px;border-top-left-radius:20px;	
	text-align:center;padding:25px 15px 5px 15px;
	}
.totalBal .white img{
	width:33px;background:#fff;
	border-radius:40px;padding:3px 4px;
	}
.totalBal .white .fa-info-circle{
	font-size: 20px!important;
	margin-left: 6px;cursor: pointer;
	}
.totalBal .white .fa-lock{
	font-size:21px!important;background:#fff;color:#193e68;
	padding:5px 9px; border-radius:32px;
	position:relative;top:1px;
	}
.totalBal p{
	margin-bottom:16px; font-size: 14px;color:#fff;
	}
totalBal .color-box{
	border-radius:8px;	
	text-align:center;
	padding:25px 15px 5px 15px;
	}



.totalBal .color-box .white.toAud{
	background:linear-gradient(to top, #000609 0%, #00a9ec 100%);
}	
.totalBal .color-box .white.toAude{ 
	background:linear-gradient(to top, #070707, #c4c4c4);
}
.totalBal .color-box .white.toAudb{
	background:linear-gradient(to top, #080601 , #f1ac24);
}
	
	
	
.tokenDiv{margin-top:8px; margin-bottom:25px;}	
.tokenDiv .color-box .Toaud img{
	width:33px;
	background:#ffff;padding:3px 4px;
	border-radius:40px;
	}

.totalBal .color-box .white.toAud span{
	display: inline-block;
    background: linear-gradient(to right, #000609 0%, #00a9ec 100%);
    padding: 2px;
    margin: 0;
    border-radius: 50%;
	}
.totalBal .color-box .white.toAude span{
	display: inline-block;
    background: linear-gradient(to right, #070707, #c4c4c4);
    padding: 2px;
    margin: 0;
    border-radius: 50%;
	}
.color-box .white.toAudb span{
	display: inline-block;
    background: linear-gradient(to right, #080601 , #f1ac24);
    padding: 2px;
    margin: 0;
    border-radius: 50%;
	}

.tokenDiv .colBox .quart-aud .Toaud span, 
.totalBal .color-box .white.toAud span{
	display: inline-block;
    background: linear-gradient(to right, #000609 0%, #00a9ec 100%);
    padding: 2px;
    margin-right: 4px;
    border-radius: 50%;
	}
.tokenDiv .colBox .quart-aude .Toaud span, 
.totalBal .color-box .white.toAude span{
	display: inline-block;
    background: linear-gradient(to right, #070707, #c4c4c4);
    padding: 2px;
    margin: 0;
    border-radius: 50%;
	}
.tokenDiv .colBox .quart-audb .Toaud span, 
.totalBal .color-box .white.toAudb span{
	display: inline-block;
    background: linear-gradient(to right, #080601 , #f1ac24);
    padding: 2px;
    margin: 0;
    border-radius: 50%;
	}



.tokenDiv .stakeTimer_Right {
    width: 100%!important;
    float: right;
}
.tokenDiv .stakeTimer_Rights {
    width: 100%!important;
    float: right;
}
.tokenDiv .countdownHolder {
    font: 10px/1.5 'Open Sans Condensed',sans-serif!important;
}
.tokenDiv .countDownTxt ul li {
    font-size: 15px!important;
}
.tokenDiv .digit.static {
    width: 32px!important;
    font-size: 19px!important;
	border: 1px solid;
    border-image: linear-gradient(to bottom, #000609, #1882d7) 1;
	background: linear-gradient(to top, #000609 0%, #00a9ec 100%);
	border-radius: 6px;
}

.tokenDiv .quart-aude .digit.static {
	 background: linear-gradient(to top, #070707, #c4c4c4);
} 
.tokenDiv .quart-audb .digit.static {
	 background: linear-gradient(to top, #080601 , #f1ac24);
}
.tokenDiv .stakeTimer_Right .countDays {
    width: 30%!important;
}
.tokenDiv .stakeTimer_Right .countMinutes {
    width: 22%!important;
}
.tokenDiv .stakeTimer_Right .countSeconds {
    width: 22%!important;
}
.tokenDiv .countHours {
    width: 22%!important;
}
.tokenDiv .countDownTxt ul li:nth-child(1){
	    width: 30%!important;
}
.tokenDiv .countDownTxt ul li{
	    width: 22%!important;
}
@media only screen and (min-width: 1280px) and (max-width: 1800px){
.tokenDiv .position { height: 32px!important;width: 40px!important;}

}
@media screen and (min-width: 1120px) and (max-width:1280px){
	.tokenDiv .digit.static { width: 16px!important; font-size: 16px!important;}
	.tokenDiv .position {height: 24px !important; width: 24px !important;margin: 0 -2px !important;}
	.tokenDiv .color-box .btn-round {width: 150px;line-height:28px;font-size: 15px;}
}
@media screen and (min-width: 920px) and (max-width:1120px){
	.tokenDiv .digit.static { width: 15px!important; font-size: 15px!important;}
	.tokenDiv .position {height: 20px !important; width: 20px !important;margin: 0 -2px !important;}
	.tokenDiv .countHours { padding: 0 0px;}
	.tokenDiv .color-box .btn-round {width: 150px;line-height:12px;font-size: 14px;}
}
@media screen and (min-width: 767px) and (max-width:920px){
	.tokenDiv .digit.static { width: 15px!important; font-size: 15px!important;}
	.tokenDiv .position {height: 20px !important; width: 20px !important;margin: 0 -2px !important;}
	.tokenDiv .countHours { padding: 0 0px;}
	.tokenDiv .color-box .btn-round {width: 150px;line-height:12px;font-size: 14px;}
	
}
@media(max-width:767px){
	.tokenDiv .stakeTimer_Right {	width: 100%!important;float: none;margin:0 auto;}
	.tokenDiv .checkd{margin-top:15px;}
	.tokenDiv .checkd.checkfirst{margin-top:0px;}
	.tokenDiv .color-box{	margin-top:0px;}
	.tokenDiv .totalBal .col-md-6:nth-child(1) .color-box{margin-bottom:15px;}
	.tokenDiv .totalBal{width:100%;margin: 0px auto 15px auto;}
	.tokenDiv .color-box{margin-top:0px; margin-bottom:15px;}
	.tokenDiv {margin-top: 0px; margin-bottom: 0px;}
	.totalBal .col-md-6:nth-child(1) .color-box{margin-bottom:15px;}
	.totalBal {width: 100%; margin: 10px auto 15px auto;}
	.vest_token .headingMid a.Vtab>span {line-height: 21px; margin-top: 3px;}
	.tokenDiv .stakeTimer_Right { max-width: 100%;}
	.tokenDiv .stakeTimer_Right .position { width: 38px !important;}
	.vest_token .headingMid .audBx{padding:0px 10px;}
}
@media(max-width:450px){
	.vest_token .headingMid .audBx{padding:0px 1px;}
	.tokenDiv .stakeTimer_Right .position { width: 28px !important;}
	.tokenDiv .digit.static {width: 27px!important;font-size: 16px!important;}
	.tokenDiv .stakeTimer_Right .position {width: 28px !important;}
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

<div class="content-wrapper" style="min-height: 532px;background-color:#ffffff;">
    <!-- Content Header (Page header) -->
    <section class="content-header clearfix">
        <h1>Vesting Distribution</h1>
        <ol class="breadcrumb">
            <li><a href="https://staging.aussiedigital.io/user"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Vesting Distribution</li>
        </ol>
    </section>


    <?php 
    	echo $this->Flash->render() 
    ?>


    <!-- Main content -->
	<div class="content vest_token">

		<div class="row">
		<div class="col-md-12">
                <div class="headingMid">
				
                    <div class="audBx" data-color="linear-gradient(to top, #000000 0%, #1691c0 100%)">
                        <a class="audbg" href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>"><img src="/images/stake/29aud-coin.png" alt="AUD"> </a>
                        <?php if($token_type == 'aud') { ?>
                            <a class="Vtab" href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>">
                            <span class = "audfirst btg" style = "">AUD  <span>
                            </a>
                        <?php }  else { ?>
                            <a class="Vtab" href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>">
                            <span >AUD  <span>
                            </a>
                        <?php } ?>
                    </div>
					
                    <div class="audBx" data-color="linear-gradient(to top, #070707, #c4c4c4)">
                        <a class="audebg" href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>?token=aude"><img src="/images/stake/29aude-coin.png" alt="AUDE"></a>

                        <?php if($token_type == 'aude') { ?>
                            <a class="Vtab" href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>?token=aude">
                                <span class="audfirst btb" style="">AUDE  <span>
                                </a>
                        <?php } else { ?>
                            <a class="Vtab" href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>?token=aude">
                            <span>AUDE  <span></a>
                        <?php  } ?>

                    </div>

                    <div class="audBx" data-color="linear-gradient(to top, #080601 , #f1ac24)">
                        <a class="audbbg" href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>?token=audb"><img src="/images/stake/29audb-coin.png" alt="AUDB"></a>
                        <?php if($token_type == 'audb') { ?>
                            <a class="Vtab" href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>?token=audb">
                            <span class="audfirst bty" style="">AUDB  <span>
                            </a>
                        <?php } else { ?>
                            <a class="Vtab" href="<?php echo $this->Url->build('/user/claim-token-tradedo') ?>?token=audb">
                            <span>AUDB  <span>
                            </a>
                        <?php  } ?>
                    </div>

                </div>
            </div>
            </div>

	
	<div class="row totalBal">
		<div class="col-md-6">
			<div class="color-box">
			<?php if($token_type == 'aud' ) { ?>
				<div class="white toAud"><span><img src="/images/stake/29aud-coin.png" id="authQrCode"></span> TOTAL AUD BALANCE <i class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total claimed tokens/Available for transfers"></i>
				<p><?php echo $user->passive_stake; ?></p>
				</div>
			<?php } else if($token_type == 'aude') { ?>
				<div class="white toAude"><span><img src="/images/stake/29aude-coin.png" id="authQrCode"></span> TOTAL AUDE BALANCE <i class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total claimed tokens/Available for transfers"></i>
				<p><?php echo $user->passive_stake_aude; ?></p>
				</div>
			<?php } else { ?>
				<div class="white toAudb"><span><img src="/images/stake/29audb-coin.png" id="authQrCode"></span> TOTAL AUDB BALANCE <i class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total claimed tokens/Available for transfers"></i>
				<p><?php echo $user->passive_stake_audb; ?></p>
				</div>
			<?php } ?>
			</div>
		</div>
		<div class="col-md-6">
			<div class="color-box">

			<?php if($token_type == 'aud' ) { ?>

				<div class="white toAud"><span><i class="fa fa-lock"></i></span> LOCKED AUD TOKEN <i class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total locked vesting tokens"></i>
				<?php if(!empty($msg_for_no_tradedo_aud)) { ?>
					<p>0</p>
				<?php } else { ?>
					<p><?php echo $transfer_from_tradedo_aud; ?></p>
				<?php } ?>
				</div>
			<?php } else if($token_type == 'aude') { ?>

				<div class="white toAude"><span><i class="fa fa-lock"></i></span> LOCKED AUDE TOKEN <i class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total locked vesting tokens"></i>
				<?php if(!empty($msg_for_no_tradedo_aude)) { ?>
					<p>0</p>
				<?php } else { ?>
					<p><?php echo $transfer_from_tradedo_aude; ?></p>
				<?php } ?>
				</div>
			<?php } else { ?>

				<div class="white toAudb"><span><i class="fa fa-lock"></i></span> LOCKED AUDB TOKEN <i class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total locked vesting tokens"></i>
				<?php if(!empty($msg_for_no_tradedo_audb)) { ?>
					<p>0</p>
				<?php } else { ?>
					<p><?php echo $transfer_from_tradedo_audb; ?></p>
				<?php } ?>
</div>
			<?php } ?>
			</div>
		</div>
	</div>
	
	<!-- Q1 -->
	<div class="row tokenDiv">
	<div class="colBox col-lg-6 col-md-6">
	<?php if($token_type == 'aud') { ?>
			<div class="color-box quart-aud">
				<?php if(!empty($msg_for_no_tradedo_aud)) { ?>
				<p><?php echo $msg_for_no_tradedo_aud; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round btn_aud">QUARTER 1</button>
				<p class="Toaud"><span><img src="/images/stake/29aud-coin.png" alt="aud coin"></span> TOKEN NAME: AUD</p>
				<p>AMOUNT: <?php echo $q1_amount_aud /*$transfer_from_tradedo_aud */ . " TOKENS"; ?></p>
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
		
	<?php } else if($token_type == 'aude') { ?>
			<div class="color-box quart-aude">
			<?php if(!empty($msg_for_no_tradedo_aude)) { ?>
				<p><?php echo $msg_for_no_tradedo_aude; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round btn_aude">QUARTER 1</button>
				<p class="Toaud"><span><img src="/images/stake/29aude-coin.png" alt="aude coin"></span> TOKEN NAME: AUDE</p>
				<p>AMOUNT: <?php echo $q1_amount_aude /*$transfer_from_tradedo_aude*/ . " TOKENS"; ?></p>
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
		
	<?php } else  { ?>
			<div class="color-box quart-audb">
			<?php if(!empty($msg_for_no_tradedo_audb)) { ?>
				<p><?php echo $msg_for_no_tradedo_audb; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round btn_audb">QUARTER 1</button>
				<p class="Toaud"><span><img src="/images/stake/29audb-coin.png" alt="audb coin"></span> TOKEN NAME: AUDB</p>
				<p>AMOUNT: <?php echo $q1_amount_audb. " TOKENS"; ?></p>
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
	<?php } ?>
	</div>
	
	<!-- Q2 start -->
	<?php if($register_date <= '2024-01-25') { $timer_for_aud = 1; ?>
	<div class="colBox col-lg-6 col-md-6">
	<?php if($token_type == 'aud') { ?>
			<div class="color-box quart-aud">
				<?php if(!empty($msg_for_no_tradedo_aud)) { ?>
				<p><?php echo $msg_for_no_tradedo_aud; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round btn_aud">QUARTER 2</button>
				<p class="Toaud"><span><img src="/images/stake/29aud-coin.png" alt="aud coin"></span> TOKEN NAME: AUD</p>
				<p>AMOUNT: <?php echo $q2_amount_aud . " TOKENS"; ?></p>
				<p>TIME LEFT: <?php echo $timer_for_aud_quarter1; ?></p>
				<!-- <p class="timer_time" style="display: none;"><?php echo $timer_for_aud; ?></p> 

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
                </div> -->

			<?php } ?>
			<?php if(empty($msg_for_no_tradedo_aud)) { ?>
				<?php if($user->claim_status_tradedo_aud == 'N'){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate"]); ?>
						<input type = "hidden" name = "token_type" value = "aud">
						<?php if(in_array($user->email,['test123@yopmail.com','ankit@yopmail.com','referral786test@yopmail.com','zeribez@gmail.com','jcchecmskii357@gmail.com','nehphets24@icloud.com'])){ ?>
						<button type="submit" class="btn btn-success btn-round btnGreen" <?php echo $disabled_aud; ?>>CLAIM NOW</button>
					<?php } else { ?>
						<button type="submit" class="btn btn-success btn-round btnGreen" disabled>CLAIM NOW</button>

					<?php } ?>
					
					</form>
				<?php } elseif($user->claim_status_tradedo_aud == 'R') { ?>
					<button type="button" class="btn btn-danger btn-round" disabled>RETURNED</button>
				<?php }else{ ?>
					<button type="button" class="btn btn-danger btn-round" disabled>CLAIMED</button>
				<?php } ?>
			<?php } ?>
			</div>
	<?php } else if($token_type == 'aude') { $timer_for_aude = 1; ?>

			<div class="color-box quart-aude">
			<?php if(!empty($msg_for_no_tradedo_aude)) { ?>
				<p><?php echo $msg_for_no_tradedo_aude; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round btn_aude">QUARTER 2</button>
				<p class="Toaud"><span><img src="/images/stake/29aude-coin.png" alt="aude coin"></span> TOKEN NAME: AUDE</p>
				<p>AMOUNT: <?php echo $q2_amount_aude . " TOKENS"; ?></p>
				<!-- <p class="timer_time1" style="display: none;"><?php //echo $timer_for_aude; ?></p> -->
				<p>TIME LEFT: <?php echo $timer_for_aude_quarter1; ?></p>
				<!-- <div class="stakeTimer_Right">
                    <div class="countdown"></div>
                    <div class="countDownTxt">
                        <ul class="clearfix">
                            <li>DAYS</li>
                            <li>HRS</li>
                            <li>MIN</li>
                            <li>SEC</li>
                        </ul>
                    </div>
                </div> -->
			<?php } ?>
			<?php if(empty($msg_for_no_tradedo_aude)) { ?>
				<?php if($user->claim_status_tradedo_aude == 'N'){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate"]); ?>
						<input type = "hidden" name = "token_type" value = "aude">
						<?php if(in_array($user->email,['test123@yopmail.com','ankit@yopmail.com','referral786test@yopmail.com','zeribez@gmail.com','jcchecmskii357@gmail.com','nehphets24@icloud.com'])){ ?>
						<button type="submit" class="btn btn-success btn-round btnGreen" <?php echo $disabled_aude; ?>>CLAIM NOW</button>
					<?php } else { ?>
						<button type="submit" class="btn btn-success btn-round btnGreen" disabled>CLAIM NOW</button>
					<?php } ?>
					</form>
				<?php } elseif($user->claim_status_tradedo_aude == 'R') { ?>
					<button type="button" class="btn btn-danger btn-round" disabled>RETURNED</button>
				<?php }else{ ?>
					<button type="button" class="btn btn-danger btn-round" disabled>CLAIMED</button>
				<?php } ?>
			<?php } ?>
			</div>
	<?php } else  { $timer_for_audb = 1; ?>

			<div class="color-box quart-audb">
			<?php if(!empty($msg_for_no_tradedo_audb)) { ?>
				<p><?php echo $msg_for_no_tradedo_audb; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round btn_audb">QUARTER 2</button>
				<p class="Toaud"><span><img src="/images/stake/29audb-coin.png" alt="audb coin"></span> TOKEN NAME: AUDB</p>
				<p>AMOUNT: <?php echo $q2_amount_audb . " TOKENS"; ?></p>
				<!-- <p class="timer_time2" style="display: none;"><?php //echo $timer_for_audb; ?></p> -->
				<p>TIME LEFT: <?php echo $timer_for_audb_quarter1; ?></p>
				<!-- <div class="stakeTimer_Right">
                    <div class="countdown"></div>
                    <div class="countDownTxt">
                        <ul class="clearfix">
                            <li>DAYS</li>
                            <li>HRS</li>
                            <li>MIN</li>
                            <li>SEC</li>
                        </ul>
                    </div>
                </div> -->
			<?php } ?>
			<?php if(empty($msg_for_no_tradedo_audb)) { ?>
				<?php if($user->claim_status_tradedo_audb == 'N'){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate"]); ?>
						<input type = "hidden" name = "token_type" value = "audb">
						<?php if(in_array($user->email,['test123@yopmail.com','ankit@yopmail.com','referral786test@yopmail.com','zeribez@gmail.com','jcchecmskii357@gmail.com','nehphets24@icloud.com'])){ ?>
						<button type="submit" class="btn btn-success btn-round btnGreen" <?php echo $disabled_audb; ?>>CLAIM NOW</button>
					<?php } else { ?>
						<button type="submit" class="btn btn-success btn-round btnGreen" disabled>CLAIM NOW</button>
					<?php } ?>
					</form>
				<?php } elseif($user->claim_status_tradedo_audb == 'R') { ?>
					<button type="button" class="btn btn-danger btn-round" disabled>RETURNED</button>
				<?php }else{ ?>
					<button type="button" class="btn btn-danger btn-round" disabled>CLAIMED</button>
				<?php } ?>
			<?php } ?>
			</div>
	<?php } ?>
	</div>

	<div id="claimModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Modal Header</h4>
      </div>
      <div class="modal-body claim-text">
        <p>You want to claimed the Q3, 2024 vesting period equivalent amount of <span id = "claim-amount-q3">10,000</span> <span id = "claim-token-type-q3">AUD</span> tokens added into your passive wallet balance?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success claim-yes" >Yes</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
      </div>
    </div>

  </div>
</div>

	<!-- Q3 start -->
	<div class="colBox col-lg-6 col-md-6">
	<?php if($token_type == 'aud') { ?>
			<div class="color-box quart-aud">
				<?php if(!empty($msg_for_no_tradedo_aud)) { ?>
				<p><?php echo $msg_for_no_tradedo_aud; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round btn_aud">QUARTER 3</button>
				<p class="Toaud"><span><img src="/images/stake/29aud-coin.png" alt="aud coin"></span> TOKEN NAME: AUD</p>
				<p>AMOUNT: <?php echo $q3_amount_aud . " TOKENS"; ?></p>
				<p>TIME LEFT: <?php echo $timer_for_aud_quarter1; ?></p>
				<!-- <p class="timer_time" style="display: none;"><?php //echo "2024, 07, 28 08:59:59"; ?></p>  -->

				<!-- <div class="stakeTimer_Right">
                    <div class="countdown"></div>
                    <div class="countDownTxt">
                        <ul class="clearfix">
                            <li>DAYS</li>
                            <li>HRS</li>
                            <li>MIN</li>
                            <li>SEC</li>
                        </ul>
                    </div>
                </div> -->

			<?php } ?>
			<<?php if(empty($msg_for_no_tradedo_aud)) { ?>
				<?php if($user->claim_status_tradedo_aud_q3 == 'N'){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate", "id" => "claim_aud_form"]); ?>
						<input type = "hidden" name = "token_type" class = "token_type_claim" value = "aud">
						<input type = "hidden" name = "q_type"  value = "q3">
						<input type = "hidden" name = "amount_aud" class = "token_type_value" value = "<?php echo $q3_amount_aud ?>">
						<?php if(in_array($user->email,['test123@yopmail.com','ankit@yopmail.com','referral786test@yopmail.com','jcchecmskii357@gmail.com','nehphets24@icloud.com'])){ ?>
						<button type="submit" class="btn btn-success btn-round btnGreen" <?php echo $disabled_audb; ?>>CLAIM NOW</button>
					<?php } else { ?>
						<button type="button" class="btn btn-success btn-round btnGreen submit_claim">CLAIM NOW</button>
					<?php } ?>
					</form>
				<?php }else{ ?>
					<button type="button" class="btn btn-danger btn-round" disabled>CLAIMED</button>
				<?php } ?>
			<?php } ?>
			</div>
	<?php } else if($token_type == 'aude') { ?>

			<div class="color-box quart-aude">
			<?php if(!empty($msg_for_no_tradedo_aude)) { ?>
				<p><?php echo $msg_for_no_tradedo_aude; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round btn_aude">QUARTER 3</button>
				<p class="Toaud"><span><img src="/images/stake/29aude-coin.png" alt="aude coin"></span> TOKEN NAME: AUDE</p>
				<p>AMOUNT: <?php echo $q3_amount_aude . " TOKENS"; ?></p>
				<!-- <p class="timer_time1" style="display: none;"><?php //echo "2024, 07, 28 08:59:59"; ?></p> -->
				<p>TIME LEFT: <?php echo $timer_for_aude_quarter1; ?></p>
				<!-- <div class="stakeTimer_Right">
                    <div class="countdown"></div>
                    <div class="countDownTxt">
                        <ul class="clearfix">
                            <li>DAYS</li>
                            <li>HRS</li>
                            <li>MIN</li>
                            <li>SEC</li>
                        </ul>
                    </div>
                </div> -->
			<?php } ?>
			<?php if(empty($msg_for_no_tradedo_aude)) { ?>
				<?php if($user->claim_status_tradedo_aude_q3 == 'N'){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate" , "id" => "claim_aude_form"]); ?>
						<input type = "hidden" name = "token_type" class = "token_type_claim" value = "aude">
						<input type = "hidden" name = "q_type" value = "q3">
						<input type = "hidden" name = "amount_aude" class = "token_type_value" value = "<?php echo $q3_amount_aude ?>">
						<?php if(in_array($user->email,['test123@yopmail.com','ankit@yopmail.com','referral786test@yopmail.com','jcchecmskii357@gmail.com','nehphets24@icloud.com'])){ ?>
						<button type="submit" class="btn btn-success btn-round btnGreen" <?php echo $disabled_audb; ?>>CLAIM NOW</button>
					<?php } else { ?>
						<button type="button" class="btn btn-success btn-round btnGreen submit_claim">CLAIM NOW</button>
					<?php } ?>
					</form>
				<?php }else{ ?>
					<button type="button" class="btn btn-danger btn-round" disabled>CLAIMED</button>
				<?php } ?>
			<?php } ?>
			</div>
	<?php } else  { ?>

			<div class="color-box quart-audb">
			<?php if(!empty($msg_for_no_tradedo_audb)) { ?>
				<p><?php echo $msg_for_no_tradedo_audb; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round btn_audb">QUARTER 3</button>
				<p class="Toaud"><span><img src="/images/stake/29audb-coin.png" alt="audb coin"></span> TOKEN NAME: AUDB</p>
				<p>AMOUNT: <?php echo $q3_amount_audb . " TOKENS"; ?></p>
				<!-- <p class="timer_time2" style="display: none;"><?php //echo "2024, 07, 28 08:59:59"; ?></p> -->
				<p>TIME LEFT: <?php echo $timer_for_audb_quarter1; ?></p>
				<!-- <div class="stakeTimer_Right">
                    <div class="countdown"></div>
                    <div class="countDownTxt">
                        <ul class="clearfix">
                            <li>DAYS</li>
                            <li>HRS</li>
                            <li>MIN</li>
                            <li>SEC</li>
                        </ul>
                    </div>
                </div> -->
			<?php } ?>
			<?php if(empty($msg_for_no_tradedo_audb)) { ?>
				<?php if($user->claim_status_tradedo_audb_q3 == 'N'){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate" , "id" => "claim_audb_form"]); ?>
						<input type = "hidden" name = "token_type" class = "token_type_claim" value = "audb">
						<input type = "hidden" name = "q_type" value = "q3">
						<input type = "hidden" name = "amount_audb" class = "token_type_value" value = "<?php echo $q3_amount_audb ?>">
						<?php if(in_array($user->email,['test123@yopmail.com','ankit@yopmail.com','referral786test@yopmail.com','jcchecmskii357@gmail.com','nehphets24@icloud.com'])){ ?>
						<button type="submit" class="btn btn-success btn-round btnGreen" <?php echo $disabled_audb; ?>>CLAIM NOW</button>
					<?php } else { ?>
						<button type="button" class="btn btn-success btn-round btnGreen submit_claim">CLAIM NOW</button>
					<?php } ?>
					</form>
				<?php }else{ ?>
					<button type="button" class="btn btn-danger btn-round" disabled>CLAIMED</button>
				<?php } ?>
			<?php } ?>
			</div>
	<?php } ?>
	</div>

	<!-- Q4 start -->
	<div class="colBox col-lg-6 col-md-6">
	<?php if($token_type == 'aud') { ?>
			<div class="color-box quart-aud">
				<?php if(!empty($msg_for_no_tradedo_aud)) { ?>
				<p><?php echo $msg_for_no_tradedo_aud; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round btn_aud">QUARTER 4</button>
				<p class="Toaud"><span><img src="/images/stake/29aud-coin.png" alt="aud coin"></span> TOKEN NAME: AUD</p>
				<p>AMOUNT: <?php echo $q4_amount_aud . " TOKENS"; ?></p>
				<!-- <p>TIME LEFT: <?php echo $timer_for_aud_quarter1; ?></p> -->
				<p class="timer_time" style="display: none;"><?php echo "2024, 10, 28 08:59:59"; ?></p> 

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
				<?php //if($timer_for_aud == 0){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate"]); ?>
						<input type = "hidden" name = "token_type" value = "aud">
						<button type="submit" class="btn btn-success btn-round btnGreen" disabled>CLAIM NOW</button>
					</form>
				<?php //}else{ ?>
					<!-- <button type="button" class="btn btn-danger btn-round" disabled>CLAIMED</button> -->
				<?php //} ?>
			<?php } ?>
			</div>
	<?php } else if($token_type == 'aude') { ?>

			<div class="color-box quart-aude">
			<?php if(!empty($msg_for_no_tradedo_aude)) { ?>
				<p><?php echo $msg_for_no_tradedo_aude; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round btn_aude">QUARTER 4</button>
				<p class="Toaud"><span><img src="/images/stake/29aude-coin.png" alt="aude coin"></span> TOKEN NAME: AUDE</p>
				<p>AMOUNT: <?php echo $q4_amount_aude . " TOKENS"; ?></p>
				<p class="timer_time1" style="display: none;"><?php echo "2024, 10, 28 08:59:59"; ?></p>
				<!-- <p>TIME LEFT: <?php //echo $timer_for_aude_quarter1; ?></p> -->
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
				<?php //if($timer_for_aude == 0){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate"]); ?>
						<input type = "hidden" name = "token_type" value = "aude">
						<button type="submit" class="btn btn-success btn-round btnGreen" disabled>CLAIM NOW</button>
					</form>
				<?php //}else{ ?>
					<!-- <button type="button" class="btn btn-danger btn-round" disabled>CLAIMED</button> -->
				<?php //} ?>
			<?php } ?>
			</div>
	<?php } else  { ?>

			<div class="color-box quart-audb">
			<?php if(!empty($msg_for_no_tradedo_audb)) { ?>
				<p><?php echo $msg_for_no_tradedo_audb; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round btn_audb">QUARTER 4</button>
				<p class="Toaud"><span><img src="/images/stake/29audb-coin.png" alt="audb coin"></span> TOKEN NAME: AUDB</p>
				<p>AMOUNT: <?php echo $q4_amount_audb . " TOKENS"; ?></p>
				<p class="timer_time2" style="display: none;"><?php echo "2024, 10, 28 08:59:59"; ?></p>
				<!-- <p>TIME LEFT: <?php //echo $timer_for_audb_quarter1; ?></p> -->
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
				<?php //if($timer_for_audb == 0){ ?>
					<?php echo $this->Form->create('', ['url' => $this->Url->build('/user/claim-token-tradedo'), "enctype" => "multipart/form-data", "novalidate"]); ?>
						<input type = "hidden" name = "token_type" value = "audb">
						<button type="submit" class="btn btn-success btn-round btnGreen" disabled>CLAIM NOW</button>
					</form>
				<?php //}else{ ?>
					<!-- <button type="button" class="btn btn-danger btn-round" disabled>CLAIMED</button> -->
				<?php //} ?>
			<?php } ?>
			</div>
	<?php } ?>
	</div>
	
	</div>

	
<?php } ?>
	</div>
    <!-- /.content -->

</div>
<script type="text/javascript">
jQuery(document).ready(function() {

    <?php if($token_type == 'aud') { ?>
    	jQuery(".headingMid").css("background", 'linear-gradient(to top, #000000 0%, #1691c0 100%)')
    <?php } ?>
    <?php if($token_type == 'aude') { ?>
    	jQuery(".headingMid").css("background", 'linear-gradient(to top, #070707, #c4c4c4)')
    <?php } ?>
    <?php if($token_type == 'audb') { ?>
    	jQuery(".headingMid").css("background", 'linear-gradient(to top, #080601 , #f1ac24')
    <?php } ?>
});
</script>
<script type="text/javascript">
	$(function(){
        $.each($('.timer_time'),function () {
            var t = $(this).html();
            console.log("time => ",t);
            var countDownDate = new Date(t).getTime() - (new Date().getTimezoneOffset() * 60 * 1000);
            console.log("date => ",countDownDate);
            var ts = new Date(countDownDate),
                newYear = true;

            if((new Date()) > ts){
                // The new year is here! Count towards something else.
                // Notice the *1000 at the end - time must be in milliseconds
                // ts = (new Date()).getTime() + 200*24*60*60*1000;
                newYear = false;
                console.log("xzsaaaa ",ts);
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

<script type="text/javascript">
	
	$('.submit_claim').click(function(){

	

		var token_type = $('.token_type_claim').val();
		var token_value = $('.token_type_value').val();
		if(token_type == 'aud'){

			$('#claim-amount-q3').text(token_value);
			$('#claim-token-type-q3').text(token_type.toUpperCase());
			$('#claimModal').modal('show'); 

			$('.claim-yes').click(function(){
				$('#claim_aud_form').submit();
			})

		}else if(token_type == 'aude'){

			$('#claim-amount-q3').text(token_value);
			$('#claim-token-type-q3').text(token_type.toUpperCase());
			$('#claimModal').modal('show');

			$('.claim-yes').click(function(){
				$('#claim_aude_form').submit();
			})

		}else{

			$('#claim-amount-q3').text(token_value);
			$('#claim-token-type-q3').text(token_type.toUpperCase());
			$('#claimModal').modal('show');
			$('.claim-yes').click(function(){
				$('#claim_audb_form').submit();
			})

		}

	});

</script>