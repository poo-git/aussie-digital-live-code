<!DOCTYPE html>
<html lang="en">    
    <head>
        <link rel="shortcut icon" href="https://aussiedigital.io/img/favicon.ico" type="image/x-icon">
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0"> 
        <title>Airdrop Promotion</title>
        <base target="_parent" />
        <link rel="stylesheet" type="text/css" href="<?php echo $this->Url->build('/bower_components/bootstrap/dist/css/bootstrap.min.css'); ?>" />
        <link rel="stylesheet" type="text/css" href="<?php echo $this->Url->build('/css/admin/AdminLTE_User.css'); ?>" />
        <link rel="stylesheet" type="text/css" href="<?php echo $this->Url->build('/css/admin/_all-skins_user.css'); ?>" />
        
    </head>
<body>

<div class="box box-success">
  <div class="box-body text-center">
<div style="width:100%; text-align:center; margin-bottom:10px;">
  <img class="promotionImg" src="<?php echo $this->Url->build('/images/Referral.png'); ?>" alt="Aussie Digital Airdrop" />
</div>
<!-- <div style="width:100%; margin:0 auto; text-align:center;">
  <div style="display:inline-block; width:140px">
  	<a href="https://t.me/AUDOfficialGroup"><img src="<?php echo $this->Url->build('/images/telegram.jpg'); ?>"></a>
  </div>
  <div style="display:inline-block;width:140px">
  	<a href="https://aussiedigital.io/airdrop"><img src="<?php echo $this->Url->build('/images/signup.jpg'); ?>"></a>
  </div>
  <div style="display:inline-block;width:140px">
  	<a href="https://www.facebook.com/aussiedigital/"><img src="<?php echo $this->Url->build('/images/facebook.jpg'); ?>"></a>
  </div>
  <div style="display:inline-block;width:140px">
  	<a href="https://twitter.com/aussie_digital"><img src="<?php echo $this->Url->build('/images/sharing.jpg'); ?>"></a>
  </div>
  <div style="display:inline-block;width:140px">
  	<a href="https://aussiedigital.io/affiliate"><img src="<?php echo $this->Url->build('/images/tokens.jpg'); ?>"></a>
  </div>
</div> -->
<p style="text-align:center; color:#000; font-weight:600; font-size:20px; margin:10px 0px 10px 0px;";>
  Referral code to promote</br></br>
  <!-- <input readonly="true" value="<?php echo $this->Url->build('/referral/'.$code, true); ?>" type="text" style="padding:10px; color:#000; width:30%; border:1px solid #aaa; border-radius:5px"> -->
  <input readonly="true" value="<?php echo $this->Url->build('/referral/'.$code, true); ?>" type="text" style="padding:10px; color:#000; width:30%; border:1px solid #aaa; border-radius:5px">
</p>


<style>
	.promotionImg{width:80%;}
	@media(max-width:992px){
	.promotionImg{width:100%;}	
	}
</style>
</div>
</div>
</body>
</html>
