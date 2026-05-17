<?php ?>
<style>
.vest_token .my-tables .table th {
	padding: 0.5rem 0.75rem;
}
.table.table-striped thead {
    background:linear-gradient(to top, #000609 0%, #00a9ec 100%);
    color: #fff;
}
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
        <h1>Vesting Distribution History</h1>
        <ol class="breadcrumb">
            <li><a href="https://staging.aussiedigital.io/user"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Vesting Distribution History</li>
        </ol>
    </section>



    <!-- Main content -->
   	<section class="content">
		<div class="content vest_token">

			<div class="row">
		<div class="col-md-12">
                <div class="headingMid">
				
                    <div class="audBx" data-color="linear-gradient(to top, #000000 0%, #1691c0 100%)">
                        <a class="audbg" href="<?php echo $this->Url->build('/user/claim-token-tradedo-history') ?>"><img src="/images/stake/29aud-coin.png" alt="AUD"> </a>
                        <?php if($token_type == 'aud') { ?>
                            <a class="Vtab" href="<?php echo $this->Url->build('/user/claim-token-tradedo-history') ?>">
                            <span class = "audfirst btg" style = "">AUD  <span>
                            </a>
                        <?php }  else { ?>
                            <a class="Vtab" href="<?php echo $this->Url->build('/user/claim-token-tradedo-history') ?>">
                            <span >AUD  <span>
                            </a>
                        <?php } ?>
                    </div>
					
                    <div class="audBx" data-color="linear-gradient(to top, #070707, #c4c4c4)">
                        <a class="audebg" href="<?php echo $this->Url->build('/user/claim-token-tradedo-history') ?>?token=aude"><img src="/images/stake/29aude-coin.png" alt="AUDE"></a>

                        <?php if($token_type == 'aude') { ?>
                            <a class="Vtab" href="<?php echo $this->Url->build('/user/claim-token-tradedo-history') ?>?token=aude">
                                <span class="audfirst btb" style="">AUDE  <span>
                                </a>
                        <?php } else { ?>
                            <a class="Vtab" href="<?php echo $this->Url->build('/user/claim-token-tradedo-history') ?>?token=aude">
                            <span>AUDE  <span></a>
                        <?php  } ?>

                    </div>

                    <div class="audBx" data-color="linear-gradient(to top, #080601 , #f1ac24)">
                        <a class="audbbg" href="<?php echo $this->Url->build('/user/claim-token-tradedo-history') ?>?token=audb"><img src="/images/stake/29audb-coin.png" alt="AUDB"></a>
                        <?php if($token_type == 'audb') { ?>
                            <a class="Vtab" href="<?php echo $this->Url->build('/user/claim-token-tradedo-history') ?>?token=audb">
                            <span class="audfirst bty" style="">AUDB  <span>
                            </a>
                        <?php } else { ?>
                            <a class="Vtab" href="<?php echo $this->Url->build('/user/claim-token-tradedo-history') ?>?token=audb">
                            <span>AUDB  <span>
                            </a>
                        <?php  } ?>
                    </div>

                </div>
            </div>
            </div>

            <!-- boxes for total claim and total returned -->

            <div class="row totalBal">
				<div class="col-md-6">
					<div class="color-box">
					<?php if($token_type == 'aud' ) { ?>
						<div class="white toAud"><span><img src="/images/stake/29aud-coin.png" id="authQrCode"></span> TOTAL AUD CLAIM <i class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total claimed tokens"></i>
						<p><?php echo $total_claimed_aud; ?></p>
						</div>
					<?php } else if($token_type == 'aude') { ?>
						<div class="white toAude"><span><img src="/images/stake/29aude-coin.png" id="authQrCode"></span> TOTAL AUDE CLAIM <i class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total claimed tokens"></i>
						<p><?php echo $total_claimed_aude; ?></p>
						</div>
					<?php } else { ?>
						<div class="white toAudb"><span><img src="/images/stake/29audb-coin.png" id="authQrCode"></span> TOTAL AUDB CLAIM <i class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total claimed tokens"></i>
						<p><?php echo $total_claimed_audb; ?></p>
						</div>
					<?php } ?>
					</div>
				</div>
				<div class="col-md-6">
					<div class="color-box">

					<?php if($token_type == 'aud' ) { ?>

						<div class="white toAud"><span><i class="fa fa-lock"></i></span> TOTAL AUD RETURNED <i class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total Returned tokens"></i>
							<p><?php echo $total_returned_aud; ?></p>
						</div>
					<?php } else if($token_type == 'aude') { ?>

						<div class="white toAude"><span><i class="fa fa-lock"></i></span> TOTAL AUDE RETURNED <i class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total Returned tokens"></i>
							<p><?php echo $total_returned_aude; ?></p>
						</div>
					<?php } else { ?>

					<div class="white toAudb"><span><i class="fa fa-lock"></i></span> TOTAL AUDB RETURNED <i class="fa fa-info-circle" data-toggle="tooltip" title="" data-placement="bottom" data-original-title="Total Returned tokens"></i>
						<p><?php echo $total_returned_audb; ?></p>
					</div>
					<?php } ?>
					</div>
				</div>
			</div>
			<br>

            <!-- end boxes for total claim and total returned -->

			<div class="row">
			 <div class="col-sm-12">
				
				
					<div class="my-tables table-responsive clearfix">
		                <table id="list" class="table table-bordered table-striped">
		                    <thead>
		                    <tr>
		                        <th>Quarter</th>
		                        <th>Claim Amount</th>
		                        <th>Claim Status</th>
		                        <th>Claim Date</th>
		                    </tr>
		                    </thead>
		                    <tbody>
		                	<tr>
		                		<td>
		                			<?php echo "Q1"; ?>
		                		</td>
		                		<td>
		                			<?php 
		                			if($token_type == 'aud'){
		                				echo $claimDetail->q1_aud_token; 
		                			}
		                			elseif($token_type == 'aude'){
		                				echo $claimDetail->q1_aude_token; 
		                			}else{
		                				echo $claimDetail->q1_audb_token; 
		                			}
		                			?>
		                		</td>
		                		<td>
		                			<?php 
		                			if($token_type == 'aud'){
		                				echo '<span class="badge badge-success">Claimed</span>'; 	
		                			}
		                			elseif($token_type == 'aude'){
		                					echo '<span class="badge badge-success">Claimed</span>'; 
		                			}else{
		                				echo '<span class="badge badge-success">Claimed</span>'; 
		                			}
		                			?>
		                		</td>
		                		<td>
		                			<?php echo "25 Dec 2023"; ?>
		                		</td>
		                	</tr>
		                	<tr>
		                		<td>
		                			<?php echo "Q2"; ?>
		                		</td>
		                		<td>
		                			<?php 
		                			if($token_type == 'aud'){
		                				echo $claimDetail->q2_aud_token; 
		                			}
		                			elseif($token_type == 'aude'){
		                				echo $claimDetail->q2_aude_token; 
		                			}else{
		                				echo $claimDetail->q2_audb_token; 
		                			}
		                			?>
		                		</td>
		                		<td>
		                			<?php 
		                			if($token_type == 'aud'){
		                				if($claimDetail->claim_status_tradedo_aud == 'Y'){
		                					echo '<span class="badge badge-success">Claimed</span>'; 
		                				}
		                				if($claimDetail->claim_status_tradedo_aud == 'R'){
		                					echo '<span class="badge badge-danger">Returned</span>'; 
		                				} 
		                			}
		                			elseif($token_type == 'aude'){
		                				if($claimDetail->claim_status_tradedo_aude == 'Y'){
		                					echo '<span class="badge badge-success">Claimed</span>'; 
		                				}
		                				if($claimDetail->claim_status_tradedo_aude == 'R'){
		                					echo '<span class="badge badge-danger">Returned</span>'; 
		                				} 
		                			}else{
		                				if($claimDetail->claim_status_tradedo_audb == 'Y'){
		                					echo '<span class="badge badge-success">Claimed</span>'; 
		                				}
		                				if($claimDetail->claim_status_tradedo_audb == 'R'){
		                					echo '<span class="badge badge-danger">Returned</span>'; 
		                				} 
		                			}
		                			?>
		                			
		                		</td>
		                		<td>
		                			<?php if($claimDetail->claim_status_tradedo_aud == 'R'){
		                				echo "23 Feb 2024";
		                			}
		                			?>
		                			<?php if($claimDetail->claim_status_tradedo_aude == 'R'){
		                				echo "23 Feb 2024";
		                			}
		                			?>
		                			<?php if($claimDetail->claim_status_tradedo_audb == 'R'){
		                				echo "23 Feb 2024";
		                			}
		                			?>
		                		</td>
		                	</tr>
		                	<tr>
		                		<td>
		                			<?php echo "Q3"; ?>
		                		</td>
		                		<td>
		                			<?php 
		                			if($token_type == 'aud'){
		                				echo $claimDetail->q3_aud_token; 
		                			}
		                			elseif($token_type == 'aude'){
		                				echo $claimDetail->q3_aude_token; 
		                			}else{
		                				echo $claimDetail->q3_audb_token; 
		                			}
		                			?>
		                		</td>
		                		<td>
		                			<?php 
		                			if($token_type == 'aud'){
		                				if($claimDetail->claim_status_tradedo_aud_q3 == 'Y'){
		                					echo '<span class="badge badge-success">Claimed</span>'; 
		                				}
		                				if($claimDetail->claim_status_tradedo_aud_q3 == 'R'){
		                					echo '<span class="badge badge-danger">Returned</span>'; 
		                				} 
		                			}
		                			elseif($token_type == 'aude'){
		                				if($claimDetail->claim_status_tradedo_aude_q3 == 'Y'){
		                					echo '<span class="badge badge-success">Claimed</span>'; 
		                				}
		                				if($claimDetail->claim_status_tradedo_aude_q3 == 'R'){
		                					echo '<span class="badge badge-danger">Returned</span>'; 
		                				} 
		                			}else{
		                				if($claimDetail->claim_status_tradedo_audb_q3 == 'Y'){
		                					echo '<span class="badge badge-success">Claimed</span>'; 
		                				}
		                				if($claimDetail->claim_status_tradedo_audb_q3 == 'R'){
		                					echo '<span class="badge badge-danger">Returned</span>'; 
		                				} 
		                			}
		                			?>
		                		</td>
		                		<td>
		                			<?php if($claimDetail->claim_status_tradedo_aud == 'R'){
		                				echo "23 May 2024";
		                			}
		                			?>
		                			<?php if($claimDetail->claim_status_tradedo_aude == 'R'){
		                				echo "23 May 2024";
		                			}
		                			?>
		                			<?php if($claimDetail->claim_status_tradedo_audb == 'R'){
		                				echo "23 May 2024";
		                			}
		                			?>
		                		</td>
		                	</tr>
		                </tbody>
		                </table>
		                
		            </div>
            	
            </div>

			</div>
	    <!-- /.content -->

		</div>
	</section>

</div>

