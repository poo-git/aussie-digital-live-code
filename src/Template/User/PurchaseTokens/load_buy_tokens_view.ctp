<?php

use Cake\Core\Configure;
use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>
<div class="box-header with-border">
    <h3 class="box-title">Buy AUD Tokens</h3>
</div>
<!-- /.box-header -->
<!-- form start -->
<!-- <div class="box-body tac">
<div class="box-body-text">
        <p>
            We use a third party payment processor PAYPOUND for all USD transactions. No Credit or Debit card details are taken or kept by the Aussie Digital Website. All the processing is done by PAYPOUND. Please visit their website for more details if you have any concerns.<a href="https://paypound.ltd/" target="_blank">https://paypound.ltd/</a>
        </p>
        <p>
            For your protection crypto payments are provided by <a href="https://www.coinpayments.net/" target="_blank">coinpayments.net</a>. No personal details are kept by the Aussie Digital Website. We take Privacy and Security very seriously.
        </p>
        <div>
            <img src="/img/coinpayment_logo.png">            
        </div>
    </div>
</div> -->
<div class="box-body" style="padding:0px 20px 0px;margin-bottom: 0px;">
 <div class="alert alert-danger alert-dismissible verify-order-alert" onclick="this.classList.add('hidden');" style="display: none;">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
        <span class="verify-order-alert-message"></span>
    </div>
</div>

<div class="box-body tac buytokanOuter">

   
  
    <?php echo $this->Flash->render() ?>


    


    <?php if (!$error["status"]) { ?>
        <div class="tab buy-taken-tabs">

           
            <button class="tablinks" onclick="openTab(event, 'USD')" id="usdTab">
                <img src="/img/dollar.png" style="width: 60px">
                USD
            </button>
            <button class="tablinks" onclick="openTab(event, 'Bitcoin')" id="defaultOpen">
                <img src="/img/bitcoin.png" style="width: 60px">
                BTC
            </button>

            <button class="tablinks" onclick="openTab(event, 'Ethereum')" id="ethTab">
                <img src="/img/ethereum.png" style="width: 60px">
                ETH
            </button>

            <button class="tablinks" onclick="openTab(event, 'Litecoin')" id="ltcTab">
                <img src="/img/LTC.png" style="width: 60px">
                LTC
            </button>

            <!-- here added ripple -->

             <button class="tablinks" onclick="openTab(event, 'Monero')" id="monTab">
                 <img src="/img/XMR.png" style="width: 60px">
                 XMR
             </button>

             <!-- <button class="tablinks" onclick="openTab(event, 'Eos')" id="eosTab">
                 <img src="/img/EOS.png" style="width: 60px">
                 EOS
             </button> -->

             <button class="tablinks" onclick="openTab(event, 'Ripple')" id="ripTab">
                 <img src="/img/XRP.png" style="width: 60px">
                 XRP
             </button>

             <button class="tablinks" onclick="openTab(event, 'Bitcoincash')" id="bitTab">
                 <img src="/img/BCH.png" style="width: 60px">
                 BCH
             </button>

             <!-- <button class="tablinks" onclick="openTab(event, 'Neo')" id="neoTab">
                 <img src="/img/NEO.png" style="width: 60px">
                 NEO
             </button> -->

             <button class="tablinks" onclick="openTab(event, 'Nem')" id="nemTab">
                 <img src="/img/XEM.png" style="width: 60px">
                 NEM
             </button>

             <button class="tablinks" onclick="openTab(event, 'Tron')" id="troTab">
                 <img src="/img/TRX.png" style="width: 60px">
                 TRX
             </button>

             <button class="tablinks" onclick="openTab(event, 'Dash')" id="dasTab">
                 <img src="/img/DASH.png" style="width: 60px">
                 DASH
             </button>

             <button class="tablinks" onclick="openTab(event, 'Busd')" id="busTab">
                 <img src="/img/BUSD.png" style="width: 60px">
                 BUSD.ERC-20
             </button>

             <button class="tablinks" onclick="openTab(event, 'Busdbep20')" id="busTabbep20">
                 <img src="/img/BUSD.png" style="width: 60px">
                 BUSD.BEP20
             </button>

             <button class="tablinks" onclick="openTab(event, 'Bnb')" id="bnbTab">
                 <img src="/img/BNB.png" style="width: 60px">
                 BNB.Main.Net
             </button>

             <button class="tablinks" onclick="openTab(event, 'Sol')" id="solTab">
                 <img src="/img/SOL.png" style="width: 60px">
                 SOL
             </button>

             <!-- <button class="tablinks" onclick="openTab(event, 'Ada')" id="adaTab">
                 <img src="/img/ADA.png" style="width: 16%">
                 ADA
             </button>

             <button class="tablinks" onclick="openTab(event, 'Terra')" id="terTab">
                 <img src="/img/terra.png" style="width: 16%">
                 TERRA
             </button> -->

        </div>

      
        <div id="USD" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "USD") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>USD</small>
                        </h5>
                    </div>
                    <div class="col-md-1 col-sm-12 text-md-center">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">

                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo (float) $latestTransaction->extra_tokens; ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                        </h5>


                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <!--<img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />-->
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <!--                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                                                        <div class="input-group">
                                                            <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">
                                                            <span class="input-group-btn">
                                                                <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                                                    <i class="fa fa-copy"></i>
                                                                    <span  class="m--hidden-mobile">Copy to clipboard</span>
                                                                </button>
                                                            </span>
                                                        </div>-->
                        </div>

                    </div>
                </div>
                <div class="text-center">
                    <form action="/user/ipn_payout" method="POST">
                        <input type="hidden" name="order_id" value="<?php echo $latestTransaction->id; ?>">
                        <!-- <script
                            src="https://checkout.stripe.com/checkout.js" class="stripe-button"
                            data-key="pk_live_d4Jh8WAZZ396C1SBruRCdrHq"
                            data-amount="<?php //echo $latestTransaction->amount * 100; ?>"
                            data-name="Aussie Digital"
                            data-locale="auto"
                            data-currency="usd">
                        </script> -->
                        <button type="submit" class="stripe-btn">Make Payment Via Paypound</button>
                          <!--   <div class="alert m-alert--air">
                                <small>
                                <i>We use a third party payment processor stripe.com for all USD transactions. No Credit or Debit card details are taken or kept by the Aussie Digital Website. All the processing is done by Stripe. Please visit their website for more details should you have any concerns. https://stripe.com/.</i>
                            </small>
                        </div> -->
                    </form>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "usd-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="USD">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon inpgroupadon p-1">
                                    <img src="/img/dollar.png" alt="" style="pointer-events: none" width="50">
                                    &nbsp;USD
                                </span>
							</div>
							<div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input usd-input" value="" data-convert-rate="<?= $token_in_one_usd ?>" type="text" >
							</div>
							<div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon inpgroupadon p-1">
                                    =
                                </span>
                                <span class="input-group-addon inpgroupadon inpgroupadon p-1">
                                    <span class="usd_number_of_tokens"><?= $aud_value ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                                
                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="usd-tokens" value="<?= $token_in_one_usd ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill btn-lg m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place order, your tokens will be shown in the "Purchased Tokens" section located in the top right corner of your dashboard in a few moments.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>

        <div id="Bitcoin" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "BTC") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>BTC</small>
                        </h5>
                    </div>
                    <div class="col-md-1 col-sm-12 text-md-center">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                        </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "bitcoin-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="BTC">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon inpgroupadon p-1">
                                    <img src="/img/bitcoin.png" alt="" style="pointer-events: none" width="50">
                                    &nbsp;Bitcoin
                                </span>
							</div>
                            <div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input btc-input" value="" data-convert-rate="<?= $token_in_one_btc ?>" type="text">
							</div>
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon inpgroupadon p-1">
                                    =
                                </span>
                                <span class="input-group-addon inpgroupadon inpgroupadon p-1">
                                    <span class="btc_number_of_tokens"><?= $token_in_one_btc ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                                

                                

                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="btc-tokens" value="<?= $token_in_one_btc ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button type="submit" class="submit_button btn btn-success m-btn--pill m--margin-top-20">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place an order and transfer payments you will see the number of purchased tokens added to the Purchased Tokens and Passive Wallet in your members dashboard. This normally takes 10 to 60 minutes to transfer.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>

        <div id="Ethereum" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "ETH") {     ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>ETH</small>
                        </h5>
                    </div>
                    <div class="col-md-1 text-md-right col-sm-12">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                              
                        </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "ethereum-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="ETH">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon inpgroupadon p-1">
                                    <img src="/img/ethereum.png" alt="" style="pointer-events: none" width="50">
                                    &nbsp;Ethereum
                                </span>
							</div>
							<div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input eth-input" value="" data-convert-rate="<?= $token_in_one_eth ?>" type="text">
							</div>
							<div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon inpgroupadon p-1">
                                    =
                                </span>
                                <span class="input-group-addon inpgroupadon inpgroupadon p-1">
                                    <span class="eth_number_of_tokens"><?= $token_in_one_eth ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                               

                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="eth-tokens" value="<?= $token_in_one_eth ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place an order and transfer payments you will see the number of purchased tokens added to the Purchased Tokens and Passive Wallet in your members dashboard. This normally takes 10 to 60 minutes to transfer.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>

        <div id="Litecoin" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "LTC") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>LTC</small>
                        </h5>
                    </div>
                    <div class="col-md-1 col-sm-12 text-md-center">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                        </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "litecoin-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="LTC">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon inpgroupadon p-1">
                                    <img src="/img/LTC.png" alt="" style="pointer-events: none" width="50">
                                    &nbsp;Litecoin
                                </span>
								</div>
								<div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input ltc-input" value="" data-convert-rate="<?= $token_in_one_ltc ?>" type="text">
								</div>
								
								<div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon inpgroupadon p-1">
								=
                                </span>
                                <span class="input-group-addon inpgroupadon p-1">
                                    <span class="ltc_number_of_tokens"><?= $token_in_one_ltc ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                                
                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="ltc-tokens" value="<?= $token_in_one_ltc ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place order and transfer payments you will see the number of purchased tokens added to the purchased tokens. After doing this you will be able to claim your purchased tokens and we will transfer the claimed tokens to your account. this normally takes 10 to 60 minutes.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>

        <div id="Ripple" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "XRP") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>XRP</small>
                        </h5>
                    </div>
                    <div class="col-md-1 text-md-right col-sm-12">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                        </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "ripple-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="XRP">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    <img src="/img/XRP.png" alt="" style="pointer-events: none" width="50">
                                    &nbsp;Ripple
                                </span>
							</div>
							<div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input xrp-input" value="" data-convert-rate="<?= $token_in_one_xrp ?>" type="text">
							</div>
							<div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
									=
                                </span>
                                <span class="input-group-addon inpgroupadon p-1">
                                    <span class="xrp_number_of_tokens"><?= $token_in_one_xrp ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                                

                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="xrp-tokens" value="<?= $token_in_one_xrp ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place order and transfer payments you will see the number of purchased tokens added to the purchased tokens. After doing this you will be able to claim your purchased tokens and we will transfer the claimed tokens to your account. this normally takes 10 to 60 minutes.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>

        <div id="Monero" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "XMR") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>XMR</small>
                        </h5>
                    </div>

                    <div class="col-md-1 text-md-right col-sm-12">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                                
                        </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "monero-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="XMR">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    <img src="/img/XMR.png" alt="" style="pointer-events: none" width="50">
                                    &nbsp;Monero
                                </span>
							</div>
							<div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input xmr-input" value="" data-convert-rate="<?= $token_in_one_xmr ?>" type="text">
							</div>
							<div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
								=
                                </span>
                                <span class="input-group-addon inpgroupadon p-1">
                                    <span class="xmr_number_of_tokens"><?= $token_in_one_xmr ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                                

                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="xmr-tokens" value="<?= $token_in_one_xmr ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place order and transfer payments you will see the number of purchased tokens added to the purchased tokens. After doing this you will be able to claim your purchased tokens and we will transfer the claimed tokens to your account. this normally takes 10 to 60 minutes.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>

        <div id="Bitcoincash" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "BCH") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>BCH</small>
                        </h5>
                    </div>
                    <div class="col-md-1 text-md-right col-sm-12">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                                
                        </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "bitcoincash-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="BCH">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    <img src="/img/BCH.png" alt="" style="pointer-events: none" width="50">
                                    &nbsp;Bitcoincash
                                </span>
							</div>
							<div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input bch-input" value="" data-convert-rate="<?= $token_in_one_bch ?>" type="text">
							</div>
							<div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
								=
                                </span>
                                <span class="input-group-addon inpgroupadon p-1">
                                    <span class="bch_number_of_tokens"><?= $token_in_one_bch ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                                

                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="bch-tokens" value="<?= $token_in_one_bch ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place order and transfer payments you will see the number of purchased tokens added to the purchased tokens. After doing this you will be able to claim your purchased tokens and we will transfer the claimed tokens to your account. this normally takes 10 to 60 minutes.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>

        <div id="Neo" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "NEO") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>NEO</small>
                        </h5>
                    </div>
                    <div class="col-md-1 text-md-right col-sm-12">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                                
                        </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "neo-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="NEO">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    <img src="/img/NEO.png" alt="" style="pointer-events: none" width="50">
                                    &nbsp;NEO
                                </span>
							</div>
							<div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input neo-input" value="" data-convert-rate="<?= $token_in_one_neo ?>" type="text">
							</div>
							 <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
								=
                                </span>
                                <span class="input-group-addon inpgroupadon p-1">
                                    <span class="neo_number_of_tokens"><?= $token_in_one_neo ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span> 

                                

                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="neo-tokens" value="<?= $token_in_one_neo ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place order and transfer payments you will see the number of purchased tokens added to the purchased tokens. After doing this you will be able to claim your purchased tokens and we will transfer the claimed tokens to your account. this normally takes 10 to 60 minutes.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>

        <div id="Nem" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "XEM") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>NEM</small>
                        </h5>
                    </div>
                    <div class="col-md-1 col-sm-12 text-md-center">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                                
                        </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "nem-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="XEM">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    <img src="/img/XEM.png" alt="" style="pointer-events: none" width="50">
                                    &nbsp;NEM
                                </span>
							</div>
							<div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input nem-input" value="" data-convert-rate="<?= $token_in_one_nem ?>" type="text">
							</div>
							<div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
								=
                                </span>
                                <span class="input-group-addon inpgroupadon p-1">
                                    <span class="nem_number_of_tokens"><?= $token_in_one_nem ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                                

                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="nem-tokens" value="<?= $token_in_one_nem ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place order and transfer payments you will see the number of purchased tokens added to the purchased tokens. After doing this you will be able to claim your purchased tokens and we will transfer the claimed tokens to your account. this normally takes 10 to 60 minutes.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>

        <div id="Tron" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "TRX") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>TRX</small>
                        </h5>
                    </div>
                    <div class="col-md-1 col-sm-12 text-md-center">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                        </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "tron-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="TRX">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    <img src="/img/TRX.png" alt="" style="pointer-events: none" width="50">
                                    &nbsp;Tron
                                </span>
							</div>
							<div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input trx-input" value="" data-convert-rate="<?= $token_in_one_trx ?>" type="text">
							</div>
							<div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
								=
                                </span>
                                <span class="input-group-addon inpgroupadon p-1">
                                    <span class="trx_number_of_tokens"><?= $token_in_one_trx ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                                

                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="trx-tokens" value="<?= $token_in_one_trx ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place order and transfer payments you will see the number of purchased tokens added to the purchased tokens. After doing this you will be able to claim your purchased tokens and we will transfer the claimed tokens to your account. this normally takes 10 to 60 minutes.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>

        <div id="Dash" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "DASH") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>DASH</small>
                        </h5>
                    </div>
                    <div class="col-md-1 text-md-right col-sm-12">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                                
                            
                        </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "dash-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="DASH">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    <img src="/img/DASH.png" alt="" style="pointer-events: none" width="50">
                                    &nbsp;DASH
                                </span>
							</div>
							<div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input dash-input" value="" data-convert-rate="<?= $token_in_one_dash ?>" type="text">
							</div>
							<div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
									=
                                </span>
                                <span class="input-group-addon inpgroupadon p-1">
                                    <span class="dash_number_of_tokens"><?= $token_in_one_dash ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                                

                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="dash-tokens" value="<?= $token_in_one_dash ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place order and transfer payments you will see the number of purchased tokens added to the purchased tokens. After doing this you will be able to claim your purchased tokens and we will transfer the claimed tokens to your account. this normally takes 10 to 60 minutes.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>

        <div id="Eos" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "EOS") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>EOS</small>
                        </h5>
                    </div>
                    <div class="col-md-1 text-md-right col-sm-12">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                                
                                
                        </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "eos-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="EOS">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    <img src="/img/EOS.png" alt="" style="pointer-events: none" width="50">
                                    &nbsp;EOS
                                </span>
							</div>
							<div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input eos-input" value="" data-convert-rate="<?= $token_in_one_eos ?>" type="text">
							</div>
							<div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
									=
                                </span>
                                <span class="input-group-addon inpgroupadon p-1">
                                    <span class="eos_number_of_tokens"><?= $token_in_one_eos ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                                

                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="eos-tokens" value="<?= $token_in_one_eos ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place order and transfer payments you will see the number of purchased tokens added to the purchased tokens. After doing this you will be able to claim your purchased tokens and we will transfer the claimed tokens to your account. this normally takes 10 to 60 minutes.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>


        <div id="Busd" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "BUSD") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>BUSD ERC-20</small>
                        </h5>
                    </div>
                    <div class="col-md-1 text-md-right col-sm-12">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                        </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "busd-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="BUSD">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    <img src="/img/BUSD.jpg" alt="" style="pointer-events: none" width="50">
                                    &nbsp;BUSD ERC-20
                                </span>
                            </div>
                            <div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input busd-input" value="" data-convert-rate="<?= $token_in_one_busd ?>" type="text">
                            </div>
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    =
                                </span>
                                <span class="input-group-addon inpgroupadon p-1">
                                    <span class="busd_number_of_tokens"><?= $token_in_one_busd ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                                

                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="busd-tokens" value="<?= $token_in_one_busd ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place order and transfer payments you will see the number of purchased tokens added to the purchased tokens. After doing this you will be able to claim your purchased tokens and we will transfer the claimed tokens to your account. this normally takes 10 to 60 minutes.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>


        <div id="Busdbep20" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "BUSD.BEP20") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>BUSD.BEP20</small>
                        </h5>
                    </div>
                    <div class="col-md-1 text-md-right col-sm-12">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                                
                        </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "busd-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="BUSD.BEP20">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    <img src="/img/BUSD.jpg" alt="" style="pointer-events: none" width="50">
                                    &nbsp;BUSD.BEP20
                                </span>
                            </div>
                            <div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input busdbep20-input" value="" data-convert-rate="<?= $token_in_one_busdbep20 ?>" type="text">
                            </div>
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    =
                                </span>
                                <span class="input-group-addon inpgroupadon p-1">
                                    <span class="busdbep20_number_of_tokens"><?= $token_in_one_busdbep20 ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                                

                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="busdbep20-tokens" value="<?= $token_in_one_busdbep20 ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place order and transfer payments you will see the number of purchased tokens added to the purchased tokens. After doing this you will be able to claim your purchased tokens and we will transfer the claimed tokens to your account. this normally takes 10 to 60 minutes.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>



        <div id="Bnb" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "BNB") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>BNB Main Net</small>
                        </h5>
                    </div>
                    <div class="col-md-1 text-md-right col-sm-12">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                                                  </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "bnb-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="BNB">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    <img src="/img/BNB.png" alt="" style="pointer-events: none" width="50">
                                    &nbsp;BNB Main Net
                                </span>
                            </div>
                            <div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input bnb-input" value="" data-convert-rate="<?= $token_in_one_bnb ?>" type="text">
                            </div>
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    =
                                </span>
                                <span class="input-group-addon inpgroupadon p-1">
                                    <span class="bnb_number_of_tokens"><?= $token_in_one_bnb ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                                

                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="bnb-tokens" value="<?= $token_in_one_bnb ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place order and transfer payments you will see the number of purchased tokens added to the purchased tokens. After doing this you will be able to claim your purchased tokens and we will transfer the claimed tokens to your account. this normally takes 10 to 60 minutes.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>


        <div id="Sol" class="tabcontent">
            <?php if ($latestTransaction && $latestTransaction->currency == "SOL") { ?>
                <div class="row">
                    <div class="col-md-3 text-md-right col-sm-12">
                        <h5>
                            <small>Price :</small><br>
                            <span class="m--font-brand"><?= $latestTransaction->amount ?></span>
                            <small>SOL</small>
                        </h5>
                    </div>
                    <div class="col-md-1 text-md-right col-sm-12">
                        <h1>=</h1>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <h5>
                            <small>Tokens Amount :</small><br>
                            <span class="m--font-brand"><?php echo ((float) $latestTransaction->tokens + ((float) $latestTransaction->extra_aude - (float) $latestTransaction->extra_audb)); ?></span> 
                   
                                <small><?= Configure::read('Token.symbol') ?></small>

                           
                        </h5>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-12 text-center">
                    <img style="width: 100px;" src="<?= $latestTransaction->qrcode_url ?>" />
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label col-md-12">Transfer to the following wallet</label>
                            <div class="input-group">
                                <input value="<?= $latestTransaction->address ?>" id="payment_url" class="form-control js-copytextarea" readonly="">&nbsp;&nbsp;
                                <span class="input-group-btn">
                                    <button class="js-textareacopybtn btn btn-success copy-btn" data-clipboard-target="#payment_url">
                                        <i class="fa fa-copy"></i>
                                        <span  class="m--hidden-mobile">Copy to clipboard</span>
                                    </button>
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="text-center m--margin-top-20">
                    <a href="<?php echo $this->Url->build('/user/buy-tokens') ?>" class="btn m-btn--pill btn-warning btn-lg triggerEvent" data-type="2">Place New Order</a>
                </div>
            <?php } else { ?>
                <div class="m--hidden-mobile bitPar">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build('/user/create-transasction'), "id" => "sol-purchase-form", "class" => "form-horizontal purchase-form", "enctype" => "multipart/form-data", "novalidate"]); ?>
                    <input type="hidden" name="currency" value="SOL">
                    <div class="row">
                        <div class="col-md-12 m--margin-top-10 m--margin-top-0">
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    <img src="/img/SOL.png" alt="" style="pointer-events: none" width="50">
                                    &nbsp;SOL
                                </span>
                            </div>
                            <div class="input-group m-input-group">
                                <input name="amount" class="form-control m-input sol-input" value="" data-convert-rate="<?= $token_in_one_sol ?>" type="text">
                            </div>
                            <div class="input-group m-input-group">
                                <span class="input-group-addon inpgroupadon p-1">
                                    =
                                </span>
                                <span class="input-group-addon inpgroupadon p-1">
                                    <span class="sol_number_of_tokens"><?= $token_in_one_sol ?></span>&nbsp;<small><?= Configure::read('Token.symbol') ?></small>
                                </span>

                                

                            </div>
                        </div>

                        <div class="col-md-12" hidden>
                            <div class="input-group input-group-lg m-input-group">

                                <input name="tokens" placeholder="Tokens Amount" class="form-control" id="sol-tokens" value="<?= $token_in_one_sol ?>" type="text">

                            </div>
                        </div>
                    </div>
                    <div class="text-left">
                        <button class="submit_button btn btn-success m-btn--pill m--margin-top-20 m-btn--pill">
                            Place order
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="alert text-left m-alert--air">
                        <small>
                            <i>Once you place order and transfer payments you will see the number of purchased tokens added to the purchased tokens. After doing this you will be able to claim your purchased tokens and we will transfer the claimed tokens to your account. this normally takes 10 to 60 minutes.</i>
                        </small>
                    </div>
                    </form>
                </div>
            <?php } ?>
        </div>



    <?php } elseif ($error["status"]) { ?>
        <div class="alert alert-danger" role="alert">
            <?php echo $error["message"] ?>
        </div>
    <?php } ?>
</div>
<script>


       

    <?php if ($latestTransaction && $latestTransaction->currency == "BTC") { ?>
    document.getElementById("defaultOpen").click();
    <?php } else if ($latestTransaction && $latestTransaction->currency == "USD") { ?>
    document.getElementById("usdTab").click();
    <?php } else if ($latestTransaction && $latestTransaction->currency == "ETH") { ?>
    document.getElementById("ethTab").click();
    <?php }  else if ($latestTransaction && $latestTransaction->currency == "LTC") { ?>
        document.getElementById("ltcTab").click();
    <?php } else if ($latestTransaction && $latestTransaction->currency == "XRP") { ?>
        document.getElementById("ripTab").click();
    <?php } else if ($latestTransaction && $latestTransaction->currency == "XMR") { ?>
        document.getElementById("monTab").click();
    <?php } else if ($latestTransaction && $latestTransaction->currency == "EOS") { ?>
        document.getElementById("eosTab").click();
    <?php } else if ($latestTransaction && $latestTransaction->currency == "BCH") { ?>
        document.getElementById("bitTab").click();
    <?php } else if ($latestTransaction && $latestTransaction->currency == "NEO") { ?>
        document.getElementById("neoTab").click();
    <?php } else if ($latestTransaction && $latestTransaction->currency == "XEM") { ?>
        document.getElementById("nemTab").click();
    <?php } else if ($latestTransaction && $latestTransaction->currency == "TRX") { ?>
        document.getElementById("troTab").click();
    <?php } else if ($latestTransaction && $latestTransaction->currency == "BUSD") { ?>
    document.getElementById("busTab").click();
    <?php } else if ($latestTransaction && $latestTransaction->currency == "BUSD.BEP20") { ?>
    document.getElementById("busTabbep20").click();
    <?php } else if ($latestTransaction && $latestTransaction->currency == "BNB") { ?>
    document.getElementById("bnbTab").click();
    <?php } else if ($latestTransaction && $latestTransaction->currency == "SOL") { ?>
    document.getElementById("solTab").click();
    <?php } else if ($latestTransaction && $latestTransaction->currency == "DASH") { ?>
    document.getElementById("dasTab").click();
    <?php } else { ?>
    document.getElementById("usdTab").click();
    <?php } ?>
    $(document).ready(function () {
        $(".submit_button").attr("disabled",true);
    });

    $(".submit_button").on("click", function (e) {
        

        var that = $(this);
        var form = $(this.form);
        $(".verify-order-alert").hide();
        e.preventDefault();
        $.ajax({
            url: '<?php echo $this->Url->build('/user/verify-order') ?>',
            type: 'post',
            data: $(form).serialize(),
            dataType: 'json',
            beforeSend: function () {
                $(".submit_button").html('Verifying Order.Please wait...').attr("disabled", "disabled");
            },
            success: function (response) {
                console.log(response['status']);
                $(".submit_button").html('Place order<i class="fa fa-arrow-right"></i>').removeAttr("disabled");
                if (response['status']) {
                    $(form).submit();
                } else {
                    $(".verify-order-alert-message").text(response["message"]);
                    $(".verify-order-alert").show();
                }
            }
        });
    });

    //fucntion to show the number of tokens when the user changes the BTC amount
    $(".btc-input").on('keyup', function () {
        var btc_to_token = <?= $token_in_one_btc ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        console.log("===>",!isNaN(current_value));


        if( current_value != "" && !isNaN(current_value) ){
            var tokens = parseFloat(current_value) * parseFloat(btc_to_token);
            $(".btc_number_of_tokens").text(tokens);
            $("#btc-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);

                  //added by vibhor      
      // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
      //       if(tokens > 5000){

      //           var value = (tokens - 5000);
      //           var extra = (value * extra_tokens) / 100;
      //           var extraTokens =  extra+5000;

      //       }
      //       else{
      //           // dd($this->request->data["tokens"]);
      //           var extraTokens = (tokens * 100) / 100;

      //       }
      //   }else{

                if (extra_tokens !== "") {
                    if (extra_tokens > 0) {
                        var extraTokens = (tokens * extra_tokens) / 100;

                    }
                }
            // }

            // $(".extra_tokens_btc").text(extraTokens);
            $(".extra_tokens_btc").text(tokens);
            //end

        }else{
            $(".extra_tokens_btc").text(0);
            $(".btc_number_of_tokens").text(0);
            $("#btc-tokens").val(0);
            $(".submit_button").attr("disabled",true);
        }

    });

    //fucntion to show the number of tokens when the user changes the ETH amount
    $(".eth-input").on('keyup', function () {
        var eth_to_token = <?= $token_in_one_eth ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value)) {
            var tokens = parseFloat(current_value) * parseFloat(eth_to_token);
            $(".eth_number_of_tokens").text(tokens);
            $("#eth-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);

             //added by vibhor      
      // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
      //       if(tokens > 5000){

      //           var value = (tokens - 5000);
      //           var extra = (value * extra_tokens) / 100;
      //           var extraTokens =  extra+5000;

      //       }else{
      //           // dd($this->request->data["tokens"]);
      //           var extraTokens = (tokens * 100) / 100;

      //       }
      //   }else{

                if (extra_tokens !== "") {
                    if (extra_tokens > 0) {
                        var extraTokens = (tokens * extra_tokens) / 100;

                    }
                }
            // }

            // $(".extra_tokens_eth").text(extraTokens);
            $(".extra_tokens_eth").text(tokens);
            //end

        }else{
            $(".extra_tokens_eth").text(0);
            $(".eth_number_of_tokens").text(0);
            $("#eth-tokens").val(0);
            $(".submit_button").attr("disabled",true);
        }
    });

    //fucntion to show the number of tokens when the user changes the USD amount
    $(".usd-input").on('keyup', function () {

        var usd_to_token = <?= $token_in_one_usd ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var aud_value = <?= $aud_value ?>;
        var aude_value = <?= $aude_value ?>;
        var audb_value = <?= $audb_value ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value) ) {
            var tokens = parseFloat(current_value) * parseFloat(usd_to_token);
            $(".usd_number_of_tokens").text(tokens);
            $("#usd-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);
      //added by vibhor      
      // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
      //       if(tokens > 5000){

      //           var value = (tokens - 5000);
      //           var extra = (value * extra_tokens) / 100;
      //           var extraTokens =  extra+5000;

      //       }else{
      //           // dd($this->request->data["tokens"]);
      //           var extraTokens = (tokens * 100) / 100;

      //       }
      //   }else{

                if (extra_tokens !== "") {
                    if (extra_tokens > 0) {
                        var extraTokens = (tokens * extra_tokens) / 100;

                    }
                }
            // }

            // $(".extra_tokens").text(extraTokens);
            // $(".extra_tokens").text(tokens);//ye coooment ki jab dynamic price
            $(".extra_tokens_aude").text(parseFloat(current_value)*parseFloat(aude_value));
            $(".extra_tokens_audb").text(parseFloat(current_value)*parseFloat(audb_value));
            $(".usd_number_of_tokens").text(parseFloat(current_value)*parseFloat(aud_value));
            //end

        }else{
                $(".extra_tokens").text(0);
                $(".extra_tokens_aude").text(0);
                $(".extra_tokens_audb").text(0);
                $(".usd_number_of_tokens").text(0);
                $("#usd-tokens").val(0);
                $(".submit_button").attr("disabled",true);
            }
        });

    $(".ltc-input").on('keyup', function () {
        var usd_to_token = <?= $token_in_one_ltc ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value)  ) {
           var tokens = parseFloat(current_value) * parseFloat(usd_to_token);
            $(".ltc_number_of_tokens").text(tokens);
            $("#usd-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);

                //added by vibhor
                // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
                //     if(tokens > 5000){

                //         var value = (tokens - 5000);
                //         var extra = (value * extra_tokens) / 100;
                //         var extraTokens =  extra+5000;

                //     }else{
                //         // dd($this->request->data["tokens"]);
                //         var extraTokens = (tokens * 100) / 100;

                //     }
                // }
                // else{

                    if (extra_tokens !== "") {
                        if (extra_tokens > 0) {
                            var extraTokens = (tokens * extra_tokens) / 100;

                        }
                    }
                // }


                // $(".extra_tokens_ltc").text(extraTokens);
                $(".extra_tokens_ltc").text(tokens);
                //end added by vibhor
            }else{
                    $(".extra_tokens_ltc").text(0);
                    $(".ltc_number_of_tokens").text(0);
                    $("#ltc-tokens").val(0);
                    $(".submit_button").attr("disabled",true);
                }
            });

    $(".xrp-input").on('keyup', function () {
        var usd_to_token = <?= $token_in_one_xrp ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value)  ) {
            var tokens = parseFloat(current_value) * parseFloat(usd_to_token);
            $(".xrp_number_of_tokens").text(tokens);
            $("#xrp-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);

            //added by vibhor
                // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
                //     if(tokens > 5000){

                //         var value = (tokens - 5000);
                //         var extra = (value * extra_tokens) / 100;
                //         var extraTokens =  extra+5000;

                //     }else{
                //         // dd($this->request->data["tokens"]);
                //         var extraTokens = (tokens * 100) / 100;

                //     }
                // }
                // else{

                    if (extra_tokens !== "") {
                        if (extra_tokens > 0) {
                            var extraTokens = (tokens * extra_tokens) / 100;

                        }
                    }
                // }


                // $(".extra_tokens_xrp").text(extraTokens);
                $(".extra_tokens_xrp").text(tokens);
                //end added by vibhor

        }else{
                $(".extra_tokens_xrp").text(0);
                $(".xrp_number_of_tokens").text(0);
                $("#xrp-tokens").val(0);
                $(".submit_button").attr("disabled",true);
            }
        });

    $(".xmr-input").on('keyup', function () {
        var usd_to_token = <?= $token_in_one_xmr ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value)  ) {
            var tokens = parseFloat(current_value) * parseFloat(usd_to_token);
            $(".xmr_number_of_tokens").text(tokens);
            $("#xmr-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);

            //added by vibhor
                // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
                //     if(tokens > 5000){

                //         var value = (tokens - 5000);
                //         var extra = (value * extra_tokens) / 100;
                //         var extraTokens =  extra+5000;

                //     }else{
                //         // dd($this->request->data["tokens"]);
                //         var extraTokens = (tokens * 100) / 100;

                //     }
                // }
                // else{

                    if (extra_tokens !== "") {
                        if (extra_tokens > 0) {
                            var extraTokens = (tokens * extra_tokens) / 100;

                        }
                    }
                // }


                // $(".extra_tokens_xmr").text(extraTokens);
                $(".extra_tokens_xmr").text(tokens);
                //end added by vibhor

        }else{
                $(".extra_tokens_xmr").text(0);
                $(".xmr_number_of_tokens").text(0);
                $("#xmr-tokens").val(0);
                $(".submit_button").attr("disabled",true);
            }
        });

    $(".bch-input").on('keyup', function () {
        var usd_to_token = <?= $token_in_one_bch ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value)  ) {
            var tokens = parseFloat(current_value) * parseFloat(usd_to_token);
            $(".bch_number_of_tokens").text(tokens);
            $("#bch-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);

            //added by vibhor
                // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
                //     if(tokens > 5000){

                //         var value = (tokens - 5000);
                //         var extra = (value * extra_tokens) / 100;
                //         var extraTokens =  extra+5000;

                //     }else{
                //         // dd($this->request->data["tokens"]);
                //         var extraTokens = (tokens * 100) / 100;

                //     }
                // }
                // else{

                    if (extra_tokens !== "") {
                        if (extra_tokens > 0) {
                            var extraTokens = (tokens * extra_tokens) / 100;

                        }
                    }
                // }


                // $(".extra_tokens_bch").text(extraTokens);
                $(".extra_tokens_bch").text(tokens);
                //end added by vibhor

        }else{
                $(".extra_tokens_bch").text(0);
                $(".bch_number_of_tokens").text(0);
                $("#bch-tokens").val(0);
                $(".submit_button").attr("disabled",true);
            }
        });


     $(".neo-input").on('keyup', function () {
        var usd_to_token = <?= $token_in_one_neo ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value)  ) {
            var tokens = parseFloat(current_value) * parseFloat(usd_to_token);
            $(".neo_number_of_tokens").text(tokens);
            $("#neo-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);
            //added by vibhor
                // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
                //     if(tokens > 5000){

                //         var value = (tokens - 5000);
                //         var extra = (value * extra_tokens) / 100;
                //         var extraTokens =  extra+5000;

                //     }else{
                //         // dd($this->request->data["tokens"]);
                //         var extraTokens = (tokens * 100) / 100;

                //     }
                // }
                // else{

                    if (extra_tokens !== "") {
                        if (extra_tokens > 0) {
                            var extraTokens = (tokens * extra_tokens) / 100;

                        }
                    }
                // }


                // $(".extra_tokens_neo").text(extraTokens);
                $(".extra_tokens_neo").text(tokens);
                //end added by vibhor
        }else{
                $(".extra_tokens_neo").text(0);
                $(".neo_number_of_tokens").text(0);
                $("#neo-tokens").val(0);
                $(".submit_button").attr("disabled",true);
            }
    });

    $(".nem-input").on('keyup', function () {
        var usd_to_token = <?= $token_in_one_nem ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value)  ) {
            var tokens = parseFloat(current_value) * parseFloat(usd_to_token);
            $(".nem_number_of_tokens").text(tokens);
            $("#nem-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);

            //added by vibhor
                // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
                //     if(tokens > 5000){

                //         var value = (tokens - 5000);
                //         var extra = (value * extra_tokens) / 100;
                //         var extraTokens =  extra+5000;

                //     }else{
                //         // dd($this->request->data["tokens"]);
                //         var extraTokens = (tokens * 100) / 100;

                //     }
                // }
                // else{

                    if (extra_tokens !== "") {
                        if (extra_tokens > 0) {
                            var extraTokens = (tokens * extra_tokens) / 100;

                        }
                    }
                // }


                // $(".extra_tokens_nem").text(extraTokens);
                $(".extra_tokens_nem").text(tokens);
                //end added by vibhor

        }else{
                $(".extra_tokens_nem").text(0);
                $(".nem_number_of_tokens").text(0);
                $("#nem-tokens").val(0);
                $(".submit_button").attr("disabled",true);
            }
    });

    $(".trx-input").on('keyup', function () {
        var usd_to_token = <?= $token_in_one_trx ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value)  ) {
            var tokens = parseFloat(current_value) * parseFloat(usd_to_token);
            $(".trx_number_of_tokens").text(tokens);
            $("#trx-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);

            //added by vibhor
                // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
                //     if(tokens > 5000){

                //         var value = (tokens - 5000);
                //         var extra = (value * extra_tokens) / 100;
                //         var extraTokens =  extra+5000;

                //     }else{
                //         // dd($this->request->data["tokens"]);
                //         var extraTokens = (tokens * 100) / 100;

                //     }
                // }
                // else{

                    if (extra_tokens !== "") {
                        if (extra_tokens > 0) {
                            var extraTokens = (tokens * extra_tokens) / 100;

                        }
                    }
                // }


                // $(".extra_tokens_trx").text(extraTokens);
                $(".extra_tokens_trx").text(tokens);
                //end added by vibhor

        }else{
                $(".extra_tokens_trx").text(0);
                $(".trx_number_of_tokens").text(0);
                $("#trx-tokens").val(0);
                $(".submit_button").attr("disabled",true);
            }
    });


    $(".dash-input").on('keyup', function () {
        var usd_to_token = <?= $token_in_one_dash ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value)  ) {
            var tokens = parseFloat(current_value) * parseFloat(usd_to_token);
            $(".dash_number_of_tokens").text(tokens);
            $("#dash-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);

             //added by vibhor
                // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
                //     if(tokens > 5000){

                //         var value = (tokens - 5000);
                //         var extra = (value * extra_tokens) / 100;
                //         var extraTokens =  extra+5000;

                //     }else{
                //         // dd($this->request->data["tokens"]);
                //         var extraTokens = (tokens * 100) / 100;

                //     }
                // }
                // else{

                    if (extra_tokens !== "") {
                        if (extra_tokens > 0) {
                            var extraTokens = (tokens * extra_tokens) / 100;

                        }
                    }
                // }


                // $(".extra_tokens_dash").text(extraTokens);
                $(".extra_tokens_dash").text(tokens);
                //end added by vibhor

        }else{
                $(".extra_tokens_dash").text(0);
                $(".dash_number_of_tokens").text(0);
                $("#dash-tokens").val(0);
                $(".submit_button").attr("disabled",true);
            }
    });

    $(".eos-input").on('keyup', function () {
        var usd_to_token = <?= $token_in_one_eos ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value)  ) {
            var tokens = parseFloat(current_value) * parseFloat(usd_to_token);
            $(".eos_number_of_tokens").text(tokens);
            $("#eos-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);

            //added by vibhor
                // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
                //     if(tokens > 5000){

                //         var value = (tokens - 5000);
                //         var extra = (value * extra_tokens) / 100;
                //         var extraTokens =  extra+5000;

                //     }else{
                //         // dd($this->request->data["tokens"]);
                //         var extraTokens = (tokens * 100) / 100;

                //     }
                // }
                // else{

                    if (extra_tokens !== "") {
                        if (extra_tokens > 0) {
                            var extraTokens = (tokens * extra_tokens) / 100;

                        }
                    }
                // }


                // $(".extra_tokens_eos").text(extraTokens);
                $(".extra_tokens_eos").text(tokens);
                //end added by vibhor

        }else{
                $(".extra_tokens_eos").text(0);
                $(".eos_number_of_tokens").text(0);
                $("#eos-tokens").val(0);
                $(".submit_button").attr("disabled",true);
            }
    });


    $(".busd-input").on('keyup', function () {
        var usd_to_token = <?= $token_in_one_busd ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value)  ) {
            var tokens = parseFloat(current_value) * parseFloat(usd_to_token);
            $(".busd_number_of_tokens").text(tokens);
            $("#busd-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);

            //added by vibhor
                // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
                //     if(tokens > 5000){

                //         var value = (tokens - 5000);
                //         var extra = (value * extra_tokens) / 100;
                //         var extraTokens =  extra+5000;

                //     }else{
                //         // dd($this->request->data["tokens"]);
                //         var extraTokens = (tokens * 100) / 100;

                //     }
                // }
                // else{

                    if (extra_tokens !== "") {
                        if (extra_tokens > 0) {
                            var extraTokens = (tokens * extra_tokens) / 100;

                        }
                    }
                // }


                // $(".extra_tokens_eos").text(extraTokens);
                $(".extra_tokens_busd").text(tokens);
                //end added by vibhor

        }else{
                $(".extra_tokens_busd").text(0);
                $(".busd_number_of_tokens").text(0);
                $("#busd-tokens").val(0);
                $(".submit_button").attr("disabled",true);
            }
    });



     $(".busdbep20-input").on('keyup', function () {
        var usd_to_token = <?= $token_in_one_busdbep20 ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value)  ) {
            var tokens = parseFloat(current_value) * parseFloat(usd_to_token);
            $(".busdbep20_number_of_tokens").text(tokens);
            $("#busdbep20-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);

            //added by vibhor
                // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
                //     if(tokens > 5000){

                //         var value = (tokens - 5000);
                //         var extra = (value * extra_tokens) / 100;
                //         var extraTokens =  extra+5000;

                //     }else{
                //         // dd($this->request->data["tokens"]);
                //         var extraTokens = (tokens * 100) / 100;

                //     }
                // }
                // else{

                    if (extra_tokens !== "") {
                        if (extra_tokens > 0) {
                            var extraTokens = (tokens * extra_tokens) / 100;

                        }
                    }
                // }


                // $(".extra_tokens_eos").text(extraTokens);
                $(".extra_tokens_busdbep20").text(tokens);
                //end added by vibhor

        }else{
                $(".extra_tokens_busdbep20").text(0);
                $(".busdbep20_number_of_tokens").text(0);
                $("#busdbep20-tokens").val(0);
                $(".submit_button").attr("disabled",true);
            }
    });



    $(".bnb-input").on('keyup', function () {
        var usd_to_token = <?= $token_in_one_bnb ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value)  ) {
            var tokens = parseFloat(current_value) * parseFloat(usd_to_token);
            $(".bnb_number_of_tokens").text(tokens);
            $("#bnb-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);

            //added by vibhor
                // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
                //     if(tokens > 5000){

                //         var value = (tokens - 5000);
                //         var extra = (value * extra_tokens) / 100;
                //         var extraTokens =  extra+5000;

                //     }else{
                //         // dd($this->request->data["tokens"]);
                //         var extraTokens = (tokens * 100) / 100;

                //     }
                // }
                // else{

                    if (extra_tokens !== "") {
                        if (extra_tokens > 0) {
                            var extraTokens = (tokens * extra_tokens) / 100;

                        }
                    }
                // }


                // $(".extra_tokens_eos").text(extraTokens);
                $(".extra_tokens_bnb").text(tokens);
                //end added by vibhor

        }else{
                $(".extra_tokens_bnb").text(0);
                $(".bnb_number_of_tokens").text(0);
                $("#bnb-tokens").val(0);
                $(".submit_button").attr("disabled",true);
            }
    });


    $(".sol-input").on('keyup', function () {
        var usd_to_token = <?= $token_in_one_sol ?>;
        var extra_tokens = <?= $extra_token ?>;
        var passive_wallet = <?= $passive_wallet ?>;
        var minLimit = <?= $minLimit ?>;
        var current_value = $(this).val();
        if( current_value != "" && !isNaN(current_value)  ) {
            var tokens = parseFloat(current_value) * parseFloat(usd_to_token);
            $(".sol_number_of_tokens").text(tokens);
            $("#sol-tokens").val(tokens);
            $(".submit_button").attr("disabled",false);

            //added by vibhor
                // if(passive_wallet === "" || passive_wallet <= 0 || passive_wallet <= minLimit){
                //     if(tokens > 5000){

                //         var value = (tokens - 5000);
                //         var extra = (value * extra_tokens) / 100;
                //         var extraTokens =  extra+5000;

                //     }else{
                //         // dd($this->request->data["tokens"]);
                //         var extraTokens = (tokens * 100) / 100;

                //     }
                // }
                // else{

                    if (extra_tokens !== "") {
                        if (extra_tokens > 0) {
                            var extraTokens = (tokens * extra_tokens) / 100;

                        }
                    }
                // }


                // $(".extra_tokens_eos").text(extraTokens);
                $(".extra_tokens_sol").text(tokens);
                //end added by vibhor

        }else{
                $(".extra_tokens_sol").text(0);
                $(".sol_number_of_tokens").text(0);
                $("#sol-tokens").val(0);
                $(".submit_button").attr("disabled",true);
            }
    });


</script>
