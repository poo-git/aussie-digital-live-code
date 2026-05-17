<!-- Content Wrapper. Contains page content -->
<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
use Cake\Core\Configure;
// echo '<pre>'; print_r($_data['user_level']); die;
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
        AUDB Airdrop Token Report
        </h1>
        <ol class="breadcrumb">
            <li><a href="/user"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">AUDB Airdrop Token Report</li>
        </ol>
    </section>

    <!-- Main content -->
<section class="content">
	<!-- Horizontal Form -->
	<div class="box box-success">
		<div class="box-header">
			<h3 class="box-title">AUDB Airdrop Token Report</h3>
		</div>
		<?php $_data = $this->User->getReferralComissionTokens($user,$returnArray= true); 
		//echo "<pre>"; print_r($_data); die;
		?>
                    <!-- /.box-header -->
                    <!-- form start -->
		<div class="box-body">
		<div class="my-tables clearfix">
			<div class="container-fluid contable" id="list">
				<div class="heading">
					 <div class="col level">Level</div>
					 <div class="col task">Link</div>
					 <div class="col valu">Token </div>
				</div>
				<div class="table-row">
				  <div class="col">Join Aussie Digital Telegram Channel<b>[aussiedigital]</b></div>
				  <div class="col"><?php echo $records->telegram_username ?></div>
				  <div class="col"><?php echo $records->telegram_username_status ? 200 : 0; ?></div>
				</div>
				 <div class="table-row">
				  <div class="col">Join Aussie Digital Telegram Group <b>[AUDOfficialGroup]</b></div>
				  <div class="col"><?php echo $records->telegram_group ?></div>
				  <div class="col"><?php echo $records->telegram_group_status ? 200 : 0; ?></div>
				</div>
				<div class="table-row">
				  <div class="col">Join Chatezy and make an engaging post!! No spam!!<b>[www.chatezy.io]</b></div>
				  <div class="col"><?php echo $records->engaging_post ?></div>
				  <div class="col"><?php echo $records->engaging_post_status ? 200 : 0; ?></div>
				</div>
				<div class="table-row">
				  <div class="col">Register on Aussie Digital Website<b>[www.aussiedigital.io]</b></div>
				  <div class="col"><?php echo $records->blogger ?></div>
				  <div class="col"><?php echo $records->blogger_status ? 400 : 0; ?></div>
				</div>
				<div class="table-row">
				  <div class="col">Like & Follow Aussie Digital Facebook Page<b>[AussieDigital]</b></div>
				  <div class="col"><?php echo $records->facebook ?></div>
				  <div class="col"><?php echo $records->facebook_status ? 200 : 0; ?></div>
				</div>
				<div class="table-row">
				  <div class="col">Follow Aussie Digital Twitter Page<b>[Aussie_Digital]</b></div>
				  <div class="col"><?php echo $records->twitter ?></div>
				  <div class="col"><?php echo $records->twitter_status ? 200 : 0; ?></div>
				</div>
				<div class="table-row">
				  <div class="col">Subscribe Aussie Digital Youtube Channel<b>[Aussie Digital]</b></div>
				  <div class="col"><?php echo $records->video_for_us ?></div>
				  <div class="col"><?php echo $records->video_for_us_status ? 300 : 0; ?></div>
				</div>
				<div class="table-row">
				  <div class="col">Follow Aussie Digital Instagram Page<b>[AussieDigital.io]</b> </div>
				  <div class="col"><?php echo $records->instagram ?></div>
				  <div class="col"><?php echo $records->instagram_status ? 200 : 0; ?></div>
				</div>
				<div class="table-row">
				  <div class="col">Follow Aussie Digital LinkedIn Page<b>[aussiedigital]</b></div>
				  <div class="col"><?php echo $records->sharing_embed_code ?></div>
				  <div class="col"><?php echo $records->sharing_embed_code_status ? 200 : 0; ?></div>
				</div>
				<div class="table-row">
				  <div class="col">Use Your Real Name/Verify your Profile on Chatezy<b>[www.chatezy.io]</b></div>
				  <div class="col"><?php echo $records->chatezy ?></div>
				  <div class="col"><?php echo $records->chatezy_status ? 200 : 0; ?></div>
				</div>
				<div class="table-row">
				  <div class="col">Follow Chatezy Facebook page and share the last post<b>[Chatezy]</b></div>
				  <div class="col"><?php echo $records->chatezy_facebook_share ?></div>
				  <div class="col"><?php echo $records->chatezy_facebook_share_status ? 100 : 0; ?></div>
				</div>
				<div class="table-row">
					<div class="col">Follow Tradezy Twitter page, tag two people, and Retweet the pinned message<b>[www.twitter.com/tradezy]</b></div>
					<div class="col"><?php echo $records->tradezy_on_twitter ?></div>
					<div class="col"><?php echo $records->tradezy_on_twitter_status ? 100 : 0; ?></div>
				</div>
				<div class="table-row">
					<div class="col">Follow Tradezy Facebook page and share the last post <b>[www.facebook.com/Tradezy.io/]</b></div>
					<div class="col"><?php echo $records->tradezy_on_facebook ?></div>
					<div class="col"><?php echo $records->tradezy_on_facebook_status ? 100 : 0; ?></div>
				</div>
				<div class="table-row">
					<div class="col">Follow Chatezy Twitter page, tag 2 people, and Retweet the pinned message <b></b></div>
					<div class="col"><?php echo $records->chatezy_on_twitter ?></div>
					<div class="col"><?php echo $records->chatezy_on_twitter_status ? 100 : 0; ?></div>
				</div>
			</div><!--- div based table end here -->

                    </div>
                    </div>
                <!-- /.box -->
            </div>
		
        <!-- /.row -->
    </section>
    <!-- /.content -->

<!-- /.content-wrapper -->
</div>
<style>
.contable{ display:table; width:100%; border-collapse: collapse;}
 .contable .heading{font-weight: bold;display:table-row;background-color:#8caafd;text-align: center;
     line-height: 25px;font-size: 14px;font-family:georgia;color:#fff;     
 }
 .contable .heading .col{font-family: sans-serif; font-size: 16px;}
 .contable .table-row{ display:table-row; }
 .contable .table-row:nth-child(odd){background-color:#f4f4f4; }
 .contable .col{ display:table-cell; border: 1px solid #CCC; padding: 8px 10px; }
 .contable .col:nth-child(1){ width:46%; }
 .contable .col:nth-child(2){ width:40%; }
 .contable .col:nth-child(3){ width:14%; }
 .btnsub{text-align:right;} 
 .contable .table-row .form-group{margin-bottom:0px;}
 .contable .table-row .form-group .form-control{ height: 38px; border-radius: 5px;}
 
  @media(max-width:768px){
  .contable#list { width: 100%;}
  .contable .table-row { display: block;}
  .contable .col { display: block; width: 100%;padding: 2px 10px;font-size: 16px; line-height: 20px;}
  .table-row .col:nth-child(1), .table-row .col:nth-child(2), .table-row .col:nth-child(3){
  padding: 8px 10px;font-size: 15px;line-height: 20px; min-height:30px; width:100%;}
  .contable .table-row:nth-child(odd){background-color:#fff; }
  .contable .heading .col.task{padding:8px;}
  .heading .col{width:100%!important;}
  }
  
  </style>