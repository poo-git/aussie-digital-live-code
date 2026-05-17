<?php
   use Cake\Core\Configure;
   use Cake\View\Helper\HtmlHelper;
   use Cake\View\Helper\FormHelper;
   use Cake\View\Helper\UrlHelper;
   ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
   <!-- Content Header (Page header) -->
   <section class="content-header">
      <h1>
         <!-- Buy AUD Tokens -->
      </h1>
      <ol class="breadcrumb">
         <li><a href="/user"><i class="fa fa-dashboard"></i> Home</a></li>
         <li class="active">Buy Tokens</li>
      </ol>
   </section>
   <!-- Main content -->
   <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
         <div class="col-md-12">
            <?php echo $this->Flash->render(); ?>
            <!-- Horizontal Form -->
            <div class="box box-primary">
               <h5>Daily Token Purchase limit:-  <span><?php echo $left_token; ?></span> </h5>
            </div>
            <!-- add buy tokens html -->
            <div class="box box-primary loadBuyTokensView">
            <!-- <div class="box box-primary buyttoken" style ="position: relative;min-height: 490px;"> -->
			<!-- <div class="butToken"> -->
               <!-- <p>Dear Aussie Digital User,</p>  -->
			   <!-- <p>Buying Tokens on Aussie website is hold for now, it will resume soon!</p> -->
               <img class="loader-img" src="/img/loader.gif" />
            <!-- </div> -->
            </div>
            <!-- /.box -->
            <!-- Table to list all the transactions created by the logged in user -->
            <?php if (!empty($transactions)) { ?>
            <div class="box box-primary">
               <div class="box-header with-border">
                  <h3 class="box-title">Your Orders</h3>
               </div>
               <!-- /.box-header -->
               <!-- form start -->
               <div class="box-body">
                  <table class="table table-striped table-bordered ordersTable" width="100%">
                     <tbody>
                        <?php foreach ($transactions as $key => $transaction) { ?>
                        <tr>
                           <?php if ($transaction->currency != "USD") { ?>
                           <td>
                              <span><strong>QR Code : </strong></span>
                              <img src="<?= $transaction->qrcode_url ?>"style="width:60px;">
                           </td>
                           <?php } ?>
                           <td>
                              <span><strong>Order Id : </strong></span>
                              <span># <?= $transaction->id ?></span>
                           </td>
                           <td>
                              <span><strong>Date : </strong></span>
                              <span><?= date('F d, Y H:i:s', strtotime($transaction->created)) ?></span>
                           </td>
                           <td>
                              <span><strong>Tokens : </strong></span>
                              <span><?= $transaction->extra_tokens ?> <?= Configure::read('Token.symbol') ?></span>
                           </td>
                           <td>
                              <span><strong>Amount : </strong></span>
                              <span><?= $transaction->amount ?></span>
                           </td>
                           <td>
                              <span><strong>Payment Currency : </strong></span>
                           <?php if($transaction->currency == 'AUD') { ?>
                              <span>AU</span>
                           <?php } else { ?>
                              <span><?= $transaction->currency ?></span>
                           <?php } ?>   

                           </td>
                           <td>
                              <span><strong>Status : </strong></span>
                              <?php if ($transaction->status == "pending") { ?>
                              <span class="badge badge-warning"><?= ucfirst($transaction->status) ?></span>
                              <br>
                              <?php } else if ($transaction->status == "cancelled") { ?>
                              <span class="badge badge-danger">This transaction has been cancelled / Timed Out.</span>
                              <?php } else if ($transaction->status == "confirmed" && $transaction->is_claimed == "0") { ?>
                              <span class="badge badge-success">Payment has been received. You can check your tokens under purchased token/passive wallet section in your dashboard.</span>
                              <?php } else if ($transaction->status == "confirmed" && $transaction->is_claimed == "1") { ?>
                              <span class="badge badge-info">We have received the payment and the tokens have also been claimed. The claiming wallet address was : `<?= $transaction->claim->address ?>`</span>
                              <?php } ?>
                              <br>
                              <span>
                              <strong>Status Text :</strong>
                              <span><?= $transaction->status_text ?></span>
                              </span>
                           </td>
                           <?php if ($transaction->currency != "USD") { ?>
                           <td>
                              <span><strong>Payment Address : </strong></span>
                              <span><?= $transaction->address ?></span>
                           </td>
                           <?php } ?>
                           <?php if ($transaction->is_claimed == "0") { ?>
                           <td>
                              <span><strong>Actions : </strong></span>
                              <span>
                                 <?php if ($transaction->status == "pending") { ?>
                                 <!--<button class="btn btn-primary btn-claim" disabled>
                                    Claim Tokens
                                    </button>-->
                                 <?php } else if ($transaction->status == "confirmed") { ?>
                                 <!--<button class="btn btn-primary btn-claim" txn_id="<?/*= $transaction->txn_id */?>">
                                    Claim Tokens
                                    </button>-->
                                 <?php } ?>
                              </span>
                              <?php if ($transaction->status == 'pending' && $transaction->currency == 'AUD') { ?>
                              <span style="display: inline-block;">
                                 <form action="/user/ipn_stripe" method="POST">
                                    <button type="button" class="stripe-btn square-btn old-stripe-btn" data-value = "<?= $transaction->amount ?>" data-id = "<?= $transaction->id ?>">Make Payment Via Square</button>
                                 </form>
                              </span>
                              <?php } ?>
                           </td>
                           <?php } else if ($transaction->is_claimed == "1") { ?>
                           <td>
                              <span><strong>Actions : </strong></span>
                              <span class="badge badge-success">Claim already generated.</span>
                              <br>
                              <span>You may check the token transfer transaction by clicking on the link  : </span>
                              <span>
                              <a target="_blank" href='<?= $claim_txn_url ?><?= $transaction->claim_txn_hash ?>'><i> Check Transfer Transaction </i></a>
                              </span>
                           </td>
                           <?php } ?>
                        </tr>
                        <?php } ?>
                     </tbody>
                  </table>
               </div>
            </div>
            <?php } ?>
            <?php
               // Pagination urls
               // echo $this->Paginator->prev('< ' . __('previous'));
               // echo $this->Paginator->numbers();
               // echo $this->Paginator->next(__('next') . ' >');
               ?>
            <div class="pagination wow fadeInUp clearfix">
               <ul style="list-style-type: none;">
                  <?php
                     // the 'first' page button
                     // echo $this->Paginator->first("First");
                     
                     // if ($this->Paginator->hasPrev()) {
                     //     echo $this->Paginator->prev("Prev");
                     // }
                     
                     // // the 'number' page buttons
                     // echo $this->Paginator->numbers(array('modulus' => 2));
                     
                     // // for the 'next' button
                     // if ($this->Paginator->hasNext()) {
                     //     echo $this->Paginator->next("Next");
                     // }
                     
                     // // the 'last' page button
                     // echo $this->Paginator->last("Last");
                     ?>
               </ul>
            </div>
         </div>
      </div>
      <!-- /.row -->
   </section>
   <!-- /.content -->
</div>
<!-- Modal that will be opened when the user clicks on Caim Tokens button for any transaction -->
<div id="myModalBuy" class="modal fade" role="dialog">
   <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">Claim Tokens</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <div class="row">
               <div class="col-sm-12 loader-div">
                  <div class="alert alert-info">
                     Fetching the transaction details for the Transaction ID : <span class="txn_id_span"></span>
                  </div>
                  <div class="alert alert-danger" style="display: none;" id="invalid-txn-id">
                     Invalid transaction id. If you think this is an issue please raise an ticket for the same.
                  </div>
                  <div id="loader"></div>
               </div>
               <div class="col-sm-12 claim-form" style="display: none">
                  <div class="alert alert-info">
                     Please provide the Ehtereum Wallet address to which you want the your tokens to be transferred. Please make sure that you will only provide an Ethereum Wallet address.
                  </div>
                  <?php echo $this->Form->create($claim, ['url' => $this->Url->build('/user/claim-tokens'), "id" => "claim-tokens-form", "class" => "form-horizontal", "enctype" => "multipart/form-data", "novalidate"]); ?>
                  <div class="form-group">
                     <label class="control-label col-sm-2" for="wallet">Ethereum Wallet Address:</label>
                     <div class="col-sm-10">
                        <?php echo $this->Form->input('address', array('class' => 'form-control', "placeholder" => "Enter wallet address", 'label' => false, "value" => $user->wallet_id)); ?>
                     </div>
                  </div>
                  <div class="form-group">
                     <label class="control-label col-sm-2" for="txn_id">Transaction ID:</label>
                     <div class="col-sm-10">
                        <?php echo $this->Form->text('txn_id', array('class' => 'form-control', "placeholder" => "Transaction ID", 'label' => false, 'readonly' => true, 'id' => 'txn-id')); ?>
                     </div>
                  </div>
                  <div class="form-group">
                     <label class="control-label col-sm-2" for="tokens">Tokens:</label>
                     <div class="col-sm-10">
                        <?php echo $this->Form->text('tokens', array('class' => 'form-control', "placeholder" => "Number of tokens", 'label' => false, 'readonly' => true, 'id' => 'tokens')); ?>
                     </div>
                  </div>
                  <div class="form-group">
                     <div class="col-sm-offset-2 col-sm-10">
                        <button type="submit" class="btn btn-default">Submit</button>
                     </div>
                  </div>
                  </form>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
         </div>
      </div>
   </div>
</div>
<!-- -->
<!-- /.content-wrapper -->
<script>
   //validations for the claim form goes here....
   $(document).ready(function () {

     
       //load the loadBuyTokensView via ajax so that the page loads faster...
   
       $.ajax({
           url: '<?php echo $this->Url->build('/user/buy-tokens-view') ?>',
           data: {
               order: '<?php echo $order ?>'
           },
           success: function (response) {
               $('.loadBuyTokensView').html(response);
           }
       });
   
       var claim_tokens_validator = $("#claim-tokens-form").validate({
           rules: {
               address: {
                   required: true,
               },
               txn_id: {
                   required: true,
               },
               tokens: {
                   required: true,
                   number: true
               }
           },
           errorPlacement: function (error, element) {
               if (element.attr("name") == "address") {
                   $("#address").addClass("error");
                   $("input#address").after(error);
               }
               if (element.attr("name") == "txn_id") {
                   $("#txn-id").addClass("error");
                   $("input#txn-id").after(error);
               }
               if (element.attr("name") == "tokens") {
                   $("#tokens").addClass("error");
                   $("input#tokens").after(error);
               }
           }
       });
   
       //function to show the modal to the users to claim the tokens..
       $(".btn-claim").on("click", function () {
           var txn_id = $(this).attr('txn_id');
           $(".txn_id").val(txn_id);
           $(".txn_id_span").text(txn_id);
           $('#myModalBuy').modal({show: true});
   
           $.ajax({
               url: '<?php echo $this->Url->build('/user/fetch-transaction') ?>/' + txn_id,
               dataType: 'json',
               success: function (response) {
                   if (response['status']) {
                       $("#txn-id").val(response['data']['txn_id']);
                       $("#tokens").val(response['data']['tokens']);
                       $(".loader-div").hide();
                       $("#loader").hide();
                       $(".claim-form").show();
                   } else {
                       $("#loader").hide();
                       $("#invalid-txn-id").show();
                   }
               }
           });
       });
   
       //re-set the modal when the modal is closed...
   
       $('#myModalBuy').on('hidden.bs.modal', function () {
           $("#claim-tokens-form")[0].reset();
           $("#invalid-txn-id").hide();
           $(".loader-div").show();
           $(".claim-form").hide();
           claim_tokens_validator.resetForm();
       });
   
       $("button[type='submit']").click(function () {
           // alert( "Valid: " + claim_tokens_validator.valid() );
       });
   
   });
   
</script>
<style>
   .stripe-button-el { display: none }
   .stripe-btn{
   background: #0a82bf;
   overflow: hidden;
   display: inline-block;
   visibility: visible !important;
   background-image: -webkit-linear-gradient(#28a0e5,#015e94);
   background-image: -moz-linear-gradient(#28a0e5,#015e94);
   background-image: -ms-linear-gradient(#28a0e5,#015e94);
   background-image: -o-linear-gradient(#28a0e5,#015e94);
   background-image: -webkit-linear-gradient(#28a0e5,#015e94);
   background-image: -moz-linear-gradient(#28a0e5,#015e94);
   background-image: -ms-linear-gradient(#28a0e5,#015e94);
   background-image: -o-linear-gradient(#28a0e5,#015e94);
   background-image: linear-gradient(#28a0e5,#015e94);
   -webkit-font-smoothing: antialiased;
   border: 0;
   padding: 1px;
   text-decoration: none;
   -webkit-border-radius: 5px;
   -moz-border-radius: 5px;
   -ms-border-radius: 5px;
   -o-border-radius: 5px;
   border-radius: 5px;
   -webkit-box-shadow: 0 1px 0 rgba(0,0,0,0.2);
   -moz-box-shadow: 0 1px 0 rgba(0,0,0,0.2);
   -ms-box-shadow: 0 1px 0 rgba(0,0,0,0.2);
   -o-box-shadow: 0 1px 0 rgba(0,0,0,0.2);
   box-shadow: 0 1px 0 rgba(0,0,0,0.2);
   -webkit-touch-callout: none;
   -webkit-tap-highlight-color: transparent;
   -webkit-user-select: none;
   -moz-user-select: none;
   -ms-user-select: none;
   -o-user-select: none;
   user-select: none;
   cursor: pointer;
   display: block;
   position: relative;
   padding: 0 12px;
   height: 30px;
   line-height: 30px;
   background: #1275ff;
   background-image: -webkit-linear-gradient(#7dc5ee,#008cdd 85%,#30a2e4);
   background-image: -moz-linear-gradient(#7dc5ee,#008cdd 85%,#30a2e4);
   background-image: -ms-linear-gradient(#7dc5ee,#008cdd 85%,#30a2e4);
   background-image: -o-linear-gradient(#7dc5ee,#008cdd 85%,#30a2e4);
   background-image: -webkit-linear-gradient(#7dc5ee,#008cdd 85%,#30a2e4);
   background-image: -moz-linear-gradient(#7dc5ee,#008cdd 85%,#30a2e4);
   background-image: -ms-linear-gradient(#7dc5ee,#008cdd 85%,#30a2e4);
   background-image: -o-linear-gradient(#7dc5ee,#008cdd 85%,#30a2e4);
   background-image: linear-gradient(#7dc5ee,#008cdd 85%,#30a2e4);
   font-size: 14px;
   color: #fff;
   font-weight: bold;
   font-family: "Helvetica Neue",Helvetica,Arial,sans-serif;
   text-shadow: 0 -1px 0 rgba(0,0,0,0.25);
   -webkit-box-shadow: inset 0 1px 0 rgba(255,255,255,0.25);
   -moz-box-shadow: inset 0 1px 0 rgba(255,255,255,0.25);
   -ms-box-shadow: inset 0 1px 0 rgba(255,255,255,0.25);
   -o-box-shadow: inset 0 1px 0 rgba(255,255,255,0.25);
   box-shadow: inset 0 1px 0 rgba(255,255,255,0.25);
   -webkit-border-radius: 4px;
   -moz-border-radius: 4px;
   -ms-border-radius: 4px;
   -o-border-radius: 4px;
   border-radius: 4px;
   margin: auto;
   padding: 9px 38px 40px 38px;
   border-radius: 45px;
   -webkit-background-origin: content-box;
   outline: none !important;
   }
   .old-stripe-btn{
   padding: 5px 18px 36px 20px;
   }
   .butToken{padding:25px 35px;}
   .butToken p{margin-bottom:5px;font-size: 18px;}
   .buyttoken{border:10px solid #ddd;}
   .buyttoken{margin-bottom:5px;}
   
   @media(max-width:768px){
	   .butToken {padding: 10px 15px;}
   }
</style>