<!-- Content Wrapper. Contains page content -->
<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
use Cake\Core\Configure;
//echo "<pre>";print_r($records); die;
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>AUDB Airdrop Token Entries</h1>
        <ol class="breadcrumb">
            <li><a href="/user"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">AUDB Airdrop Token Entries</li>
        </ol>
    </section>

    <!-- Main content -->
   <section class="content">
                <!-- Horizontal Form -->
         <div class="box box-success">
            <?php $_data = $this->User->getReferralComissionTokens($user,$returnArray= true); ?>
                    <!-- /.box-header -->
                    <!-- form start -->
           
            <div class="box box-primary buyttoken" style = "position: relative;min-height: 450px;">
			<div class="butToken">
					<p>AUDB Airdrop submission date has been lapsed.</p>
			</div>
            </div>
                          
                         
           </div>        
        <!-- /.row -->
    </section>
    <!-- /.content -->

<!-- /.content-wrapper -->
</div>

<script>
$(document).on("click", ".submit-btn", function(){

// var id = $(this).attr('data-index');
var telegram_username = $("#telegram_username").val();
var telegram_group = $('#telegram_group').val();
var engaging_post = $('#engaging_post').val();
var chatezy_facebook_share = $('#chatezy_facebook_share').val();

var blogger = $('#blogger').val();
var facebook = $('#facebook').val();
var twitter = $('#twitter').val();
var video_for_us = $('#video_for_us').val();
var instagram = $('#instagram').val();
var sharing_embed_code = $('#sharing_embed_code').val();
var chatezy = $('#chatezy').val();
var tradezy_on_twitter = $('#tradezy_on_twitter').val();
var tradezy_on_facebook = $('#tradezy_on_facebook').val();
var chatezy_on_twitter = $('#chatezy_on_twitter').val();


// if(telegram_username==''){
// alert('Please Enter Join Aussie Digital Telegram Channe');
// return false;
// }
// if(telegram_group==''){
//   alert('Please Enter Join Aussie Digital TelegramGroup ');
//   return false;
// }
// if(engaging_post==''){
//   alert('Please Enter Join Chatezy and make an engaging post!! No spam!!');
//   return false;
// }


// alert(column_name);

    $.ajax({
                url: '<?php echo $this->Url->build('/user/token-entries-update') ?>',
                type: 'post',
                dataType:'json',
                data:{
                   
                    telegram_username: telegram_username,
                    telegram_group: telegram_group,
                    engaging_post: engaging_post,
                    chatezy_facebook_share: chatezy_facebook_share,                    
                    blogger: blogger,
                    facebook: facebook,
                    twitter: twitter,
                    video_for_us: video_for_us,
                    instagram: instagram,
                    sharing_embed_code: sharing_embed_code,
                    chatezy: chatezy,
                    tradezy_on_twitter: tradezy_on_twitter,
                    tradezy_on_facebook: tradezy_on_facebook,
                    chatezy_on_twitter: chatezy_on_twitter,
                },
                dataType: 'json',
                success: function (response) {
                 //   console.log(response.ids);
                    alert(response.message);
                   // window.location.reload();

                   // if(response.message == 'approved'){

                   // var s =  "<a href='javaScript:void(0);' data-key='personal_wallet' class='"+response.class+"' data-index='"+id+"' column-name = '"+response.column_name+"'>"+response.text+"</a>";


                   // }else{
                   //  var s =  "<a href='javaScript:void(0);' data-key='personal_wallet' class='"+response.class+"' data-index='"+id+"' column-name = '"+response.column_name+"'>"+response.text+"</a>";
                   // }

                  // $('#'+response.ids).html(s);


                  //  $(".loading").css("display","none");
                }
            })


});

</script>

<style>
.contable{ display:table; width:100%; border-collapse: collapse;}
 .contable .heading{font-weight: bold;display:table-row;background-color:#8caafd;text-align: center;
     line-height: 25px;font-size: 14px;font-family:georgia;color:#fff;     
 }
 .contable .heading .col{font-family: sans-serif; font-size: 16px;}
 .contable .table-row{ display:table-row; }
 .contable .table-row:nth-child(odd){background-color:#f4f4f4; }
 .contable .col{ display:table-cell; border: 1px solid #CCC; width:50%; padding: 6px 10px; }
 .btnsub{text-align:right;} 
 .contable .table-row .form-group{margin-bottom:0px;}
 .contable .table-row .form-group .form-control{ height: 38px; border-radius: 5px;}
 .btnsub .btn{font-size: 18px; padding: 4px 14px;background-color:#3183b0; border-color: #3183b0;}
 .btnsub .btn:hover{background-color:#236183; border-color:#236183;}
 
	.butToken{padding:20px 25px;}
	.butToken p{margin-bottom:5px;font-size: 18px;}
	.buyttoken{border:10px solid #ddd;}
	.buyttoken{margin-bottom:5px;}
   
  @media(max-width:768px){
  .butToken {padding: 10px 15px;}
  .contable#list { width: 100%;}
  .contable .table-row { display: block;}
  .contable .col { display: block; width: 100%;padding: 2px 10px;font-size: 16px; line-height: 20px;}
  .contable .col.valu{display:none;}
  .table-row .col:nth-child(1){padding: 13px 10px 2px 10px;font-size: 15px;line-height: 20px;}
  .contable .table-row:nth-child(odd){background-color:#fff; }
  .contable .col{border: 0px solid #CCC; }
  .contable .heading .col.task{padding:8px;}
  }
</style>