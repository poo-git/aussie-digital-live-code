<?php ?>
<style>
.token-searc-box{width:50%; height:45px; margin:0 auto 20px;}
.token-searc-box .form-control{height: 42px;border-radius: 8px; border:1px solid #000;}
.maincheck{margin-top:20px;}
.checkd .form-check-input{width:20px;height:20px;}
.checkd .form-check-label {padding-left: 8px; padding-top: 5px;}
.color-box{
	background:linear-gradient(90deg, rgba(2,0,36,1) 0%, rgba(9,9,121,1) 35%, rgba(10,103,177,1) 96%, rgba(3,119,143,1) 100%);
    padding: 25px 15px  15px 15px;
    border-radius: 8px;
	min-height:60px;
	margin-top:20px;
	text-align:center;
	}
.color-box .btn-round{
	margin-bottom: 25px;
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
    margin-bottom: 20px;}
</style>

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

	<div class="row maincheck">
		<div class="col-md-4">
			<div class="form-check checkd">
				<!-- <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1"> -->
				<label class="form-check-label" for="inlineCheckbox1">TOKEN NAME: AUD</label>
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-check checkd">
				<!-- <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1"> -->
				<label class="form-check-label" for="inlineCheckbox1">TOKEN NAME: AUDE</label>
			</div>
		</div>
		<div class="col-md-4">
		<div class="form-check checkd">
				<!-- <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1"> -->
				<label class="form-check-label" for="inlineCheckbox1">TOKEN NAME: AUDB</label>
			</div>
		</div>
	</div> 
	
		<div class="row">
		<div class="col-md-4">
			<div class="color-box">
				<?php if(!empty($msg_for_no_tradedo_aud)) { ?>
				<p><?php echo $msg_for_no_tradedo_aud; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round">QUARTER 1</button>
				<!-- <p>TOKEN NAME: AUD</p> -->
				<p>AMOUNT: <?php echo $transfer_from_tradedo_aud . " TOKENS"; ?></p>
				<p><?php echo $timer_for_aud; ?></p>
			<?php } ?>
				<!-- <button type="button" class="btn btn-danger btn-round">CLAIMED</button> -->
			</div>
		</div>
		<div class="col-md-4">
			<div class="color-box">
			<?php if(!empty($msg_for_no_tradedo_aude)) { ?>
				<p><?php echo $msg_for_no_tradedo_aude; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round">QUARTER 1</button>
				<!-- <p>TOKEN NAME: AUDE</p> -->
				<p>AMOUNT: <?php echo $transfer_from_tradedo_aude . " TOKENS"; ?></p>
				<p><?php echo $timer_for_aude; ?></p>
			<?php } ?>
				<!-- <button type="button" class="btn btn-danger btn-round">CLAIMED</button> -->
			</div>
		</div>
		<div class="col-md-4">
			<div class="color-box">
			<?php if(!empty($msg_for_no_tradedo_audb)) { ?>
				<p><?php echo $msg_for_no_tradedo_audb; ?></p>
			<?php }else{ ?>
				<button type="button" class="btn btn-primary btn-round">QUARTER 1</button>
				<!-- <p>TOKEN NAME: AUDB</p> -->
				<p>AMOUNT: <?php echo $transfer_from_tradedo_audb . " TOKENS"; ?></p>
				<p><?php echo $timer_for_audb; ?></p>
			<?php } ?>
				<!-- <button type="button" class="btn btn-danger btn-round">CLAIMED</button> -->
			</div>
		</div>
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
	</div>
    <!-- /.content -->

</div>