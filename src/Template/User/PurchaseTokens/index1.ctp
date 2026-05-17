<?php
   use Cake\Core\Configure;
   use Cake\View\Helper\HtmlHelper;
   use Cake\View\Helper\FormHelper;
   use Cake\View\Helper\UrlHelper;
   ?>
<script type="text/javascript" src=
   <?php
      echo "\"";
      // echo "https://js.squareupsandbox.com/v2/paymentform";//SANDBOX
      echo "https://js.squareup.com/v2/paymentform";//production
      echo "\"";
      ?>
   ></script>
<script type="text/javascript">
   window.applicationId =
     <?php
      echo "\"";
      // echo "sandbox-sq0idb-rq8mJrT3Yj5H7OitkuO4Rw";//sandbox
      echo "sq0idp-KAPK2enekDnR839ccFHiLA";//production
      echo "\"";
      ?>;
   window.locationId =
   <?php
      echo "\"";
      // echo "SC7W8EVX77HTA"; //sandobx account
      echo "X3BG6JDZPR5GK"; //production account
      
      echo "\"";
      ?>;
</script>
<script type="text/javascript">
   function onGetCardNonce(event) {
   // Don't submit the form until SqPaymentForm returns with a nonce
   event.preventDefault();
   
   // Request a nonce from the SqPaymentForm object
   paymentForm.requestCardNonce();
   }
   
   // Initializes the SqPaymentForm object by
   // initializing various configuration fields and providing implementation for callback functions.
   var paymentForm = new SqPaymentForm({
   // Initialize the payment form elements
   applicationId: applicationId,
   locationId: locationId,
   inputClass: 'sq-input',
   
   // Customize the CSS for SqPaymentForm iframe elements
   inputStyles: [{
   backgroundColor: 'transparent',
   color: '#333333',
   fontFamily: '"Helvetica Neue", "Helvetica", sans-serif',
   fontSize: '16px',
   fontWeight: '400',
   lineHeight:'40px', 
   placeholderColor: '#8594A7',
   placeholderFontWeight: '400',
   // padding: '16px',
   padding: '0 16px',
   _webkitFontSmoothing: 'antialiased',
   _mozOsxFontSmoothing: 'grayscale'
   }],
   
   // Initialize Google Pay button ID
   googlePay: {
   elementId: 'sq-google-pay'
   },
   
   // Initialize Apple Pay placeholder ID
   applePay: {
   elementId: 'sq-apple-pay'
   },
   
   // Initialize Masterpass placeholder ID
   masterpass: {
   elementId: 'sq-masterpass'
   },
   
   // Initialize the credit card placeholders
   cardNumber: {
   elementId: 'sq-card-number',
   placeholder: '•••• •••• •••• ••••'
   },
   cvv: {
   elementId: 'sq-cvv',
   placeholder: 'CVV'
   },
   expirationDate: {
   elementId: 'sq-expiration-date',
   placeholder: 'MM/YY'
   },
   postalCode: {
   elementId: 'sq-postal-code'
   },
   
   // SqPaymentForm callback functions
   callbacks: {
   
   /*
   * callback function: methodsSupported
   * Triggered when: the page is loaded.
   */
   methodsSupported: function (methods) {
   if (!methods.masterpass && !methods.applePay && !methods.googlePay) {
    var walletBox = document.getElementById('sq-walletbox');
    walletBox.style.display = 'none';
   } else {
    var walletBox = document.getElementById('sq-walletbox');
    walletBox.style.display = 'block';
   }
   
   // Only show the button if Google Pay is enabled
   if (methods.googlePay === true) {
    var googlePayBtn = document.getElementById('sq-google-pay');
    googlePayBtn.style.display = 'inline-block';
   }
   
   // Only show the button if Apple Pay for Web is enabled
   if (methods.applePay === true) {
    var applePayBtn = document.getElementById('sq-apple-pay');
    applePayBtn.style.display = 'inline-block';
   }
   
   // Only show the button if Masterpass is enabled
   if (methods.masterpass === true) {
    var masterpassBtn = document.getElementById('sq-masterpass');
    masterpassBtn.style.display = 'inline-block';
   }
   },
   
   /*
   * callback function: createPaymentRequest
   * Triggered when: a digital wallet payment button is clicked.
   */
   createPaymentRequest: function () {
   
   // var paymentRequestJson = {
   //   requestShippingAddress: false,
   //   requestBillingInfo: true,
   //   shippingContact: {
   //     familyName: "aSDSAD",
   //     givenName: "SADDSA",
   //     email: "vibhor@yopmail.com",
   //     country: "USA",
   //     region: "CA",
   //     city: "San Francisco",
   //     addressLines: [
   //       "1455 Market St #600"
   //     ],
   //     postalCode: "94103",
   //     phone:"14255551212"
   //   },
   //   currencyCode: "USD",
   //   countryCode: "US",
   //   total: {
   //     label: "MERCHANT NAME",
   //     amount: "10.00",
   //     pending: false
   //   },
   //   lineItems: [
   //     {
   //       label: "Subtotal",
   //       amount: "2.00",
   //       pending: false
   //     }
   //   ]
   // };
   
   // return paymentRequestJson;
   },
   
   /*
   * callback function: validateShippingContact
   * Triggered when: a shipping address is selected/changed in a digital
   *                 wallet UI that supports address selection.
   */
   validateShippingContact: function (contact) {
   
   var validationErrorObj ;
   /* ADD CODE TO SET validationErrorObj IF ERRORS ARE FOUND */
   return validationErrorObj ;
   },
   
   /*
   * callback function: cardNonceResponseReceived
   * Triggered when: SqPaymentForm completes a card nonce request
   */
   cardNonceResponseReceived: function(errors, nonce, cardData, billingContact, shippingContact) {
   if (errors){
    var error_html = "";
    for (var i =0; i < errors.length; i++){
      error_html += "<li> " + errors[i].message + " </li>";
    }
    document.getElementById("error").innerHTML = error_html;
    document.getElementById('sq-creditcard').disabled = false;
   
    return;
   }else{
    document.getElementById("error").innerHTML = "";
   }
   
   // Assign the nonce value to the hidden form field
   document.getElementById('card-nonce').value = nonce;
   
   // POST the nonce form to the payment processing page
   document.getElementById('nonce-form').submit();
   
   },
   
   /*
   * callback function: unsupportedBrowserDetected
   * Triggered when: the page loads and an unsupported browser is detected
   */
   unsupportedBrowserDetected: function() {
   /* PROVIDE FEEDBACK TO SITE VISITORS */
   },
   
   /*
   * callback function: inputEventReceived
   * Triggered when: visitors interact with SqPaymentForm iframe elements.
   */
   inputEventReceived: function(inputEvent) {
   switch (inputEvent.eventType) {
    case 'focusClassAdded':
      /* HANDLE AS DESIRED */
      break;
    case 'focusClassRemoved':
      /* HANDLE AS DESIRED */
      break;
    case 'errorClassAdded':
      /* HANDLE AS DESIRED */
      break;
    case 'errorClassRemoved':
      /* HANDLE AS DESIRED */
      break;
    case 'cardBrandChanged':
      /* HANDLE AS DESIRED */
      break;
    case 'postalCodeChanged':
      /* HANDLE AS DESIRED */
      break;
   }
   },
   
   /*
   * callback function: paymentFormLoaded
   * Triggered when: SqPaymentForm is fully loaded
   */
   paymentFormLoaded: function() {
   /* HANDLE AS DESIRED */
   }
   }
   });
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
   <!-- Content Header (Page header) -->

   <!-- Main content -->
   <section class="content">
      <!-- Small boxes (Stat box) -->
    ICO SALE WILL BEGIN SOON !!!!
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

        // square payment popup value

            $('.square-btn').click(function(){
                var val = $(this).attr('data-value');//transaction amount
                var transaction_id = $(this).attr('data-id');//transaction id
                var amount = val*100;//convert usd to aud
                $('#pay').text(val);
                $('#transaction-amount').val(amount);
                $('#transaction-id').val(transaction_id);
                $('#myModalSquare').modal('show');
            }); 

        // end
   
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
</style>