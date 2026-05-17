<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
use Cake\Core\Configure;
?>
<style>
    .socialForm-wrapper{
        padding: 15px;
    }
    .socialForm-in{
        padding-left: 15px;
        padding-right: 15px;
    }
    .form-heading {
        text-align: center;
        margin: 10px 0px 30px;
        font-size: 28px;
        line-height: 38px;
    }
    .submit-btnWrap{
        text-align: center;
    }
    .submit-btnWrap .btn {
        background: #3c8dbc;
        color: #fff;
        width: 150px;
        border-color: #3c8dbc;;
    }


</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header clearfix">
        <h1>
            Dashboard
        </h1>
        <ol class="breadcrumb">
            <li><a href="/user"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Dashboard</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">

        <?php //echo $this->Flash->render(); ?>

        <div class="row mb-4 padCover">

            <!-- <div class="col-lg-3 col-md-6 paddInner">
                <div class="currency_cont_box">
                    <h4>BTC <small>Current Price</small></h4>
                    <h2><i class="fa fa-dollar"></i> <span class="count" id="BTC_price">Loading...</span></h2>
                    <span class="bit_price_head"><i class="cc BTC"></i></i> 1.00000000</span>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 paddInner">
                <div class="currency_cont_box">
                    <h4>ETH <small>Current Price</small></h4>
                    <h2><i class="fa fa-dollar"></i> <span class="count" id="ETH_price">Loading...</span></h2>
                    <span class="bit_price_head"><i class="cc ETH"></i></i> 1.00000000</span>
                </div>
            </div> -->

            <?php if(!in_array($Auth['social_id'], ['facebook','twitter','telegram'])){ ?>

                 <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the All Time Number of AUD Tokens you have purchased.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Purchased AUD Tokens<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?= $this->User->getPurchasedTokens($Auth['id'],$type = 'aud') ?></span></h2>
                      
                    </div>
                </div>

            <?php } ?>

            <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4>
                            <small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the 10% of the sum of your Purchased, Earned and Airdrop AUD Tokens and will go up and down as you put AUD Tokens on Stake or receive more AUD Tokens.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Passive AUD Wallet<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?= /*$this->User->getPurchasedTokens($Auth['id'],$type = 'aud')*/ sprintf('%0.2f', $passive_token); ?></span></h2>


                       
                    </div>
            </div>

            <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4>
                            <small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the 90 % of passive wallet.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Locked Token AUD<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?= /*$this->User->getPurchasedTokens($Auth['id'],$type = 'aud')*/ sprintf('%0.2f', $tradedo_percent_token_aud_separate); ?></span></h2>


                       
                    </div>
            </div>
            <?php if(!in_array($Auth['social_id'], ['facebook','twitter','telegram'])){ ?>


                <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the all time number of AUD Tokens that you put on Stake.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Stake Wallet<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?= $active_tokens ?></span></h2>
                    </div>
                </div>

                <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the all time Number of AUD Tokens you have Earned with completed stake Interest.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Stake Interest<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?= $earn_aud; ?></span></h2>
                    </div>
                </div>

                <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the amount of Approved AUD Tokens you received during the Airdrop."><img src="/images/stake/info-icon.png"></a></small>
                            Airdrop AUD Tokens</h4>
                        
                         <h2><i class="fa"></i> <span class="count" id="header_usd_rate">
                        Approved: <?= 0/*$airdrop_token_approved*/ ?><br>
                        <!-- <i class="fa"></i> <span class="count" id="header_usd_rate">Unapproved: <?= $airdrop_token ?> -->
                        <h2>
                    </span>
                        </h2>
                    </span>
                        </h2>
           
                    </div>
                </div>                


                <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the amount of AUD tokens you earned from your referral’s purchases.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Referrals Purchase Commission<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?= $referralPurchasedUsersToken; ?></span></h2>
                    </div>
                </div>

                <?php if($is_user_tradezy_vendor == 'true') { ?>
                <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title=""><img src="/images/stake/info-icon.png"></a></small>
                            Tradezy passive Tokens</h4>
                        
                         <h2><i class="fa"></i> <span class="count" id="header_usd_rate">
                            <?= $tradezy_vendor_passive_details ?><br>
                        <h2>
           
                    </div>
                </div>
                <?php } ?>


                <?php if($client_email == 'peter@aussiedigital.io') { ?>
                <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title=""><img src="/images/stake/info-icon.png"></a></small>
                            Tradezy Shipping Fee</h4>
                        
                         <h2><i class="fa"></i> <span class="count" id="header_usd_rate">
                            <?= $client_shipping_fee ?><br>
                        <h2>
           
                    </div>
                </div>
                <?php } ?>

                <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the amount of AUD tokens you earned from your Chatezy post tips."><img src="/images/stake/info-icon.png"></a></small>
                            Chatezy Tokens</h4>
                        
                         <h2><i class="fa"></i> <span class="count" id="header_usd_rate">
                            Sent: <?= round($chatezy_transfer_token_sender_aud,2) ?>
                        <h2>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate">
                            Received: <?= round($chatezy_transfer_token_rcv_aud,2) ?>
                        <h2>
           
                    </div>
                </div>

               

            <?php } ?>

        </div>


        <div class="row mb-4 padCover">

            <!-- <div class="col-lg-3 col-md-6 paddInner">
                <div class="currency_cont_box">
                    <h4>BTC <small>Current Price</small></h4>
                    <h2><i class="fa fa-dollar"></i> <span class="count" id="BTC_price">Loading...</span></h2>
                    <span class="bit_price_head"><i class="cc BTC"></i></i> 1.00000000</span>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 paddInner">
                <div class="currency_cont_box">
                    <h4>ETH <small>Current Price</small></h4>
                    <h2><i class="fa fa-dollar"></i> <span class="count" id="ETH_price">Loading...</span></h2>
                    <span class="bit_price_head"><i class="cc ETH"></i></i> 1.00000000</span>
                </div>
            </div> -->

            <?php if(!in_array($Auth['social_id'], ['facebook','twitter','telegram'])){ ?>

                 <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the All Time Number of AUDE Tokens you had received when you buy AUD.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Purchased AUDE Tokens<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?= $this->User->getPurchasedTokens($Auth['id'],$type = 'aude') ?></span></h2>
                      
                    </div>
                </div>

            <?php } ?>

            <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4>
                            <small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the 10% of the sum of your Purchased, Earned and Airdrop AUDE Tokens and will go up and down as you put AUDE Tokens on Stake or receive more AUDE Tokens.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Passive AUDE Wallet<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?=sprintf('%0.2f', $passive_tokens_aude); ?></span></h2>


                       
                    </div>
            </div>

            <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4>
                            <small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the 90 % of passive wallet.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Locked Token AUDE<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?= /*$this->User->getPurchasedTokens($Auth['id'],$type = 'aud')*/ sprintf('%0.2f', $tradedo_percent_token_aude_separate); ?></span></h2>


                       
                    </div>
            </div>
            <?php if(!in_array($Auth['social_id'], ['facebook','twitter','telegram'])){ ?>

                <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the all time number of AUDE Tokens that you put on Stake.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Stake Wallet<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?=$active_tokens_aude /*$this->User->getTotalMaturityIntrest($Auth['id'],$type = 'audb')*/ ?></span></h2>
                    </div>
                </div>


                 <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the all time Number of AUDE Tokens you have Earned with completed stake Interest.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Stake Interest<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?=/*$this->User->getReferralComissionTokens($Auth['id'],$returnArray = false,$approved = true);//$this->User->getEarnedTokensFromRefferal($Auth['id'])*/ $earn_aude; ?></span></h2>
                    </div>
                </div>

                <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the amount of Approved AUDE Tokens you received during the Airdrop."><img src="/images/stake/info-icon.png"></a></small>
                            Airdrop AUDE Tokens</h4>
                        
                         <h2><i class="fa"></i> <span class="count" id="header_usd_rate">
                        Approved: <?= $airdrop_token_approved_aude; /*$airdrop_token_approved*/?><br>
                        <!-- <i class="fa"></i> <span class="count" id="header_usd_rate">Unapproved: <?=$airdrop_token?> -->
                        <h2>
                    </span>
                        </h2>
                    </span>
                        </h2>
           
                    </div>
                </div>

                


                <div class="col paddInner" >
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the amount of AUDE tokens you earned from your referral’s purchases.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Referrals Purchase Commission<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?= 0 ?></span></h2>
                    </div>
                </div>

                <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the amount of AUDE tokens you earned from your Chatezy post tips."><img src="/images/stake/info-icon.png"></a></small>
                            Chatezy Tokens</h4>
                        
                         <h2><i class="fa"></i> <span class="count" id="header_usd_rate">
                            Sent: <?= round($chatezy_transfer_token_sender_aude,2) ?>
                        <h2>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate">
                            Received: <?= round($chatezy_transfer_token_rcv_aude,2) ?>
                        <h2>
           
                    </div>
                </div>

            <?php } ?>

        </div>

        <div class="row mb-4 padCover">

            <!-- <div class="col-lg-3 col-md-6 paddInner">
                <div class="currency_cont_box">
                    <h4>BTC <small>Current Price</small></h4>
                    <h2><i class="fa fa-dollar"></i> <span class="count" id="BTC_price">Loading...</span></h2>
                    <span class="bit_price_head"><i class="cc BTC"></i></i> 1.00000000</span>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 paddInner">
                <div class="currency_cont_box">
                    <h4>ETH <small>Current Price</small></h4>
                    <h2><i class="fa fa-dollar"></i> <span class="count" id="ETH_price">Loading...</span></h2>
                    <span class="bit_price_head"><i class="cc ETH"></i></i> 1.00000000</span>
                </div>
            </div> -->

            <?php if(!in_array($Auth['social_id'], ['facebook','twitter','telegram'])){ ?>

                 <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the All Time Number of AUDB Tokens you had received when you buy AUDB.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Purchased AUDB Tokens<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?= $this->User->getPurchasedTokens($Auth['id'],$type = 'audb') ?></span></h2>
                      
                    </div>
                </div>

            <?php } ?>

            <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4>
                            <small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the 10% of the sum of your Purchased, Earned and Airdrop AUDB Tokens and will go up and down as you put AUDB Tokens on Stake or receive more AUDB Tokens.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Passive AUDB Wallet<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?= sprintf('%0.2f', $passive_tokens_audb); /*$this->User->getPurchasedTokens($Auth['id'],$type = 'aud')*/ ?></span></h2>

                       
                    </div>
            </div>

            <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4>
                            <small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the 90 % of passive wallet.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Locked Token AUDB<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?= /*$this->User->getPurchasedTokens($Auth['id'],$type = 'aud')*/ sprintf('%0.2f', $tradedo_percent_token_audb_separate); ?></span></h2>


                       
                    </div>
            </div>
            <?php if(!in_array($Auth['social_id'], ['facebook','twitter','telegram'])){ ?>

                <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the all time number of AUDB Tokens that you put on Stake.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php Configure::read("Token.symbol")?>Stake Wallet<!--<small>(Passive )</small>--></h4>
                         <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?=$active_tokens_audb /*$this->User->getTotalMaturityIntrest($Auth['id'],$type = 'audb')*/ ?></span></h2>
                     </div>
                </div> 

                 <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the all time Number of AUDB Tokens you have Earned with completed stake Interest.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Stake Interest<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"></span><?=$earn_audb?></span></h2>
                    </div>
                </div>

                <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the amount of Approved and Unapproved AUDB Tokens you received during the Airdrop."><img src="/images/stake/info-icon.png"></a></small>
                            Airdrop AUDB Tokens</h4>
                        
                         <h2><i class="fa"></i> <span class="count" id="header_usd_rate">
                        Approved: <?= $airdrop_token_approved ?><br>
                        <i class="fa"></i> <span class="count" id="header_usd_rate">Unapproved: <?= $airdrop_token ?>
                        <h2>
                    </span>
                        </h2>
                    </span>
                        </h2>
           
                    </div>
                </div>

                 

                <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the amount of AUDB tokens you earned from your referral’s purchases.">
                            <img src="/images/stake/info-icon.png"></a>&nbsp;</small>
                            <?php //Configure::read("Token.symbol")?>Referrals Purchase Commission<!--<small>(Passive )</small>--></h4>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate"><?=0 ?></span></h2>
                    </div>
                </div>

                <div class="col paddInner">
                    <div class="currency_cont_box">
                        <h4><small class="green_c" id="eur_rate"><a href="javascript:void(0)" data-toggle="tooltip" title="" data-original-title="This is the amount of AUDB tokens you earned from your Chatezy post tips."><img src="/images/stake/info-icon.png"></a></small>
                            Chatezy Tokens</h4>
                        
                         <h2><i class="fa"></i> <span class="count" id="header_usd_rate">
                            Sent: <?= round($chatezy_transfer_token_sender_audb,2)?>
                        <h2>
                        <h2><i class="fa"></i> <span class="count" id="header_usd_rate">
                            Received: <?= round($chatezy_transfer_token_rcv_audb,2) ?>
                        <h2>
           
                    </div>
                </div>

            <?php } ?>

        </div>

        <?php if(!in_array($Auth['social_id'], ['facebook','twitter','telegram'])){ ?>

        <div class="row padCover">
            <div class="col-lg-6 col-xs-6 paddInner">
                <div class="card card-warning">
                    <div class="card-heading m-3"><b>YOUR REFERRAL LINK</b></div>
                    <div class="card-body m-0 p-0">
                        <div class="col-lg-12 col-xs-12 form-group">
                            <input class="form-control" id="referral_url" type="text" readonly="readonly" value="<?php echo $this->Url->build('/referral/'.$referral_code, true); ?>">
                        </div>
                        <div class="col-lg-12 col-xs-12 form-group">
                            <!-- <a href="javascript:void(0);" data-clipboard-target="#referral_url"  class="btn btn-success col-lg-12 copy-btn">Copy To Clipboard</a> -->
                            <a href="mailto:?subject=Reference Url&body=Hi,%0D%0A %0D%0A My reference link on Aussie Digital is <?php echo $this->Url->build('/referral/'.$referral_code, true); ?> %0D%0A %0D%0A Please use the same link and register on the site. %0D%0A %0D%0A Regards, %0D%0A <?php echo ucfirst($this->request->session()->read('Auth.User.name')); ?>" class="btn btn-primary col-lg-12 copy-btn">Share Via Email</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-xs-6 paddInner">
                <div class="card card-info">
                    <!-- <div class="card-heading m-3"><b>You will be asked for your Wallet Address at the time of Withdrawal.<b></div> -->
                    <div class="card-heading m-3"><b>REFERRAL NAME</b></div> 
                    <div class="card-body m-0 p-0">
                        <?php //echo $this->Form->create('update-commission-wallet', ['url' => '', "id" => "update-commission-wallet-form", "class" => "form-horizontal"]); ?>
                        <input type="hidden" value="update_wallet" name="submit_form">
                        <div class="col-lg-12 col-xs-12 form-group">
                            <?php if(!empty($referral_user_name)){echo ucfirst($referral_user_name);} else{ echo 'N/A';} ?>
                            <!-- <input class="form-control" name="commission_wallet_address" id="commission_wallet_address" type="text"  value="<?php //echo isset($userdetail) ? $userdetail->wallet_id : ''; ?>" disabled> -->
                        </div>
                        <div class="col-lg-12 col-xs-12 form-group">
                            <?php
                            //echo $this->Form->submit("Update", ["class" => "btn btn-primary col-lg-12 copy-btn"]);
                            ?>
                        </div>
                        <!--                        </form>-->
                    </div>
                </div>
            </div>

        </div>
        <br>



        <div class="box box-success">
            <div class="box box-success socialForm-wrapper" style="margin-bottom: 1px;">

                <div>
                    <!-- /.box-header -->
                    <div class="box-body text-center">
                        <!-- <img src="/images/Airdrop_Promo.png"> -->
                        <div>
                            <div style="width:100%; text-align:center; margin-bottom:10px; margin-top:30px height:auto;">
                               <!-- <img src="<?php //echo $this->Url->build('/images/stake-banner.png'); ?>" style = "max-width:100%" alt="Aussie Digital Airdrop" />--> </div>
								
							<div class="bluiIcons">
								<div><a target="_blank" href="https://t.me/AUDOfficialGroup"><img src="<?php echo $this->Url->build('/images/Ttelegram.jpg'); ?>"> <span>Join Aussie Digital Telegram Group</span></a>
								</div>
								 <div><a target="_blank" href="https://t.me/aussiedigital"><img src="<?php echo $this->Url->build('/images/Ttelegram.jpg'); ?>"> <span>Join Aussie Digital Telegram Channel</span></a>
								</div>
                                <div><a target="_blank" href="https://www.facebook.com/aussiedigital"><img src="<?php echo $this->Url->build('/images/Tfacebook.jpg'); ?>"><span>Like & follow Aussie Digital Facebook page</span></a>
								</div>
								 <div><a target="_blank" href="https://twitter.com/aussie_digital"><img src="<?php echo $this->Url->build('/images/Tsharing.jpg'); ?>"><span>Follow Aussie Digital Twitter page</span></a>
								</div>
								<div><a target="_blank" href="https://www.youtube.com/channel/UCGoncZDbjH21YOi4i4YwroA"><img src="<?php echo $this->Url->build('/images/youtube.jpg'); ?>"><span>Subscribe Aussie Digital YouTube channel</span></a>
								</div>
								<div><a target="_blank" href="https://www.instagram.com/aussiedigital.io"><img src="<?php echo $this->Url->build('/images/instagram.jpg'); ?>"><span>Follow Aussie Digital Instagram page</span></a>
								</div>
								<div><a target="_blank" href="https://www.linkedin.com/company/aussiedigital/"><img src="<?php echo $this->Url->build('/images/Tlinkedin.jpg'); ?>"><span> Follow Aussie Digital LinkedIn Page</span></a>
								</div>
								 <!--<div><a target="_blank" href="https://aussiedigital.io"><img src="<?php echo $this->Url->build('/images/Tsignup.jpg'); ?>"><span>Register on <br/>Aussie Digital</span></a>
								</div>								 
								 <div><a target="_blank" href="https://chatezy.io/"><img src="<?php echo $this->Url->build('/images/chatezy.jpg'); ?>"><span>Join Chatezy and make an engaging post!! No spam!!</span></a>
								</div>
								 <div><a target="_blank" href="https://chatezy.io/"><img src="<?php echo $this->Url->build('/images/chatezy.jpg'); ?>"><span>Use Your Real Name/Verify your Profile on Chatezy</span></a>
								</div>
								<div><a target="_blank" href="https://www.facebook.com/Chatezy?mibextid=LQQJ4d"><img src="<?php echo $this->Url->build('/images/Tfacebook.jpg'); ?>"><span>Follow Chatezy Facebook page and share the last post</span></a>
								</div>
								<div><a target="_blank" href="https://www.facebook.com/Tradezy.io/"><img src="<?php echo $this->Url->build('/images/Tfacebook.jpg'); ?>"><span>Follow Tradezy Facebook page and share the last post</span></a>
								</div>
								 <div><a target="_blank" href="https://twitter.com/tradezy"><img src="<?php echo $this->Url->build('/images/Tsharing.jpg'); ?>"><span>Follow Tradezy Twitter page, tag two people, and Retweet the pinned message</span></a>
								</div>
								 <div><a target="_blank" href="https://twitter.com/chatezy"><img src="<?php echo $this->Url->build('/images/Tsharing.jpg'); ?>"><span>Follow Chatezy Twitter page, tag 2 people, and Retweet the pinned message</span></a>
								</div>
								<div><a target="_blank" href="https://www.reddit.com/r/AUD_COIN"><img src="<?php echo $this->Url->build('/images/reddit.jpg'); ?>"><span>Join Aussie Digital Reddit channel</span></a>
								</div>-->
                            </div>
							<div style="clear:both;"></div>
                            <p style="text-align:center; color:#000; font-weight:600; font-size:20px; margin:10px 0px 10px 0px;";>
                                Referral Code To Promote</p>
                            <input value="<?php echo $this->Url->build('/referral/'.$referral_code, true); ?>" readonly="true" type="text" style="padding:10px; width:100%; text-align: center; max-width: 420px; border:1px solid #877f7f; border-radius:5px;"><br/>
                        </div>
                    </div>
                    <!-- /.box-body -->
                </div>

                <!--<div>
                    <div class="text-center">
                        <p>Copy the below code and start sharing</p>
                        <textarea class="codeTA" cols="60"><iframe src='<?php echo $this->Url->build('/airdrop-promotion/'.$referral_code, true); ?>' style="height:800px; width:800px" frameborder=0 allowfullscreen></iframe></textarea>
                    </div>
                </div>-->

            </div>
            <!-- <div class="box box-success">
                <div class="box-header">
                    <h3 class="box-title">How Claim Tokens Works</h3>
                </div>
                /.box-header
                <div class="box-body">
                    <p>Steps to claim the token</p>
                    <ul>
                        <li>Place the order in USD, Bitcoin and Ethereum.</li>
                        <li>Get the order detail.</li>
                        <li>Do the payment on the given address with given payment amount from the order detail or pay from your card if the order is in USD.</li>
                        <li>Click the Claim Token button and provide the wallet address where you want to receive the tokens.</li>
                    </ul>
                </div>
                /.box-body
            </div> -->
            <?php } ?>

    </section>
    <!-- /.content -->

</div>



<div class="modal fade show" id="NotiFModal" role="dialog" style="padding-right: 10px;">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="modal-header">
                    <h4 class="modal-title text-info">Alert!</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                
                </div>
                
                <div class="modal-body">
                
                Hello <?=ucfirst($Auth["name"]); ?>       
                <br>
                <p>Based on the recent migration of AUD Erc20 to AUD Bsc , you are required to transfer whatever AUD you are having in Tradedo Account Balance to Tradedo Passive wallet.This action needs to be done as soon as possible in next few days, Aussie Digital will not be liable for any loss as a result of this migration as we've announced this information on all our social media channels for the past 3 weeks.  </p>
                <br>
                Thank you for your cooperation 
                <br>
                Aussie digital team
                <br>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
                
            </div>
        </div>
</div>
<!-- /.content-wrapper -->

<script>
    $('document').ready(function(){
        var authID = '<?php echo $Auth["id"]; ?>';
        // var ids = ['19172'];
        // if(ids.indexOf(authID) >= 0){
            // $("#NotiFModal").modal('show');
        // }

        $(".close").click(function(){
            $("#NotiFModal").modal('hide');
        })
        //load the content of changedata div here and replace the current content
        // window.setInterval(function(){
        //     $.ajax({
        //         url : '<?php //echo $this->Url->build('/user/fetch-currency-prices') ?>',
        //         dataType : 'json',
        //         success: function(response){
        //             if(typeof(response['data']['BTC']) != "undefined") {
        //                 $("#BTC_price").html(response['data']['BTC']);
        //             }

        //             if(typeof(response['data']['ETH']) != "undefined") {
        //                 $("#ETH_price").html(response['data']['ETH']);
        //             }
        //         }
        //     });
        // },2000);

        $.ajax({
            url : '<?php echo $this->Url->build('/user/fetch-currency-prices') ?>',
            dataType : 'json',
            success: function(response){
                if(typeof(response['data']['BTC']) != "undefined") {
                    $("#BTC_price").html(response['data']['BTC']);
                }

                if(typeof(response['data']['ETH']) != "undefined") {
                    $("#ETH_price").html(response['data']['ETH']);
                }
            }
        });


        //function to fetch the users ethereum wallet id if the wallet doesn't exists then creating it for the user...
        // $.ajax({
        //     url : '<?php //echo $this->Url->build('/user/fetch-ether-wallet'); ?>',
        //     dataType: 'json',
        //     success : function (response){
        //         if(response['status']) {

        //         }
        //     }
        // });

        // fetch token from bloack chain added by niraj lal rahi
        $.ajax({
            url : 'http://localhost:3010/api/get_token_balance',
            type : 'GET',
            headers:{
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'Access-Control-Allow-Origin': '*'
            },
            data : {
                wallet_address : '0x78468586368E709d69D7811e2DDE4e267A327F4d',
                token_type : 'AUD'
            },
            success: function(response){

                console.log("responseok");
                console.log("responseok2",response);
                //alert(response);
            },
            error: function(error){
                console.log(error);
            }
        });

        /** end here**/
        var fbCounter = '<?php echo $fbCount > 6 ? $fbCount : $fbCount+1; ?>';
        var twitterCounter = '<?php echo $twitterCount > 6 ? $twitterCount : $twitterCount+1; ?>';
        var linkedInCounter  = '<?php echo $linkedInCount > 6 ? $linkedInCount : $linkedInCount+1; ?>';
        var redditCounter  = '<?php echo $redditCount > 6 ? $redditCount : $redditCount+1; ?>';
        var youtubeCounter =  '<?php echo $youtubeCount > 6 ? $youtubeCount : $youtubeCount+1; ?>';
        var articleCounter = '<?php echo $articleCount > 11 ? $articleCount : $articleCount+1;?>';

        $(document).on("click",".addmore",function () {

            if($(this).hasClass("fb")) {
                if (fbCounter >= 7)
                    return;
                var textInput = '<div class="ps_rel"><input type="text" class="form-control" name="facebook[]" placeholder="Enter Facebook post url" value=""><span class="remove fbRemove"><img src="/images/delete.png"> </span></div>';
                $(this).before(textInput);
                fbCounter++;
            }else if($(this).hasClass("twitter")){
                if (twitterCounter >= 7)
                    return;
                var textInput = '<div class="ps_rel"><input type="text" class="form-control" name="twitter[]" placeholder="Enter twitter post url" value=""><span class="remove twitterRemove"><img src="/images/delete.png"> </span></div>';
                $(this).before(textInput);
                twitterCounter++;
            }else if($(this).hasClass("reddit")){
                if (redditCounter >= 7)
                    return;
                var textInput = '<div class="ps_rel"><input type="text" class="form-control" name="redit[]" placeholder="Enter reddit post url" value=""><span class="remove redditRemove"> <img src="/images/delete.png"></span><div>';
                $(this).before(textInput);
                redditCounter++;
            }else if($(this).hasClass("youtube")){
                if (youtubeCounter >= 7)
                    return;
                var textInput = '<div class="ps_rel"><input type="text" class="form-control" name="youtube[]" placeholder="Enter youtube video url" value=""><span class="remove youtubeRemove"><img src="/images/delete.png"> </span></div>';
                $(this).before(textInput);
                youtubeCounter++;
            }else if($(this).hasClass("linkedIn")){
                if (linkedInCounter >= 7)
                    return;
                var textInput = '<div class="ps_rel"><input type="text" class="form-control" name="linkedIn[]" placeholder="Enter linkedIn post url" value=""><span class="remove linkedInRemove"><img src="/images/delete.png"> </span></div>';
                $(this).before(textInput);
                linkedInCounter++;
            }else if($(this).hasClass("article")){
                if (articleCounter >= 12)
                    return;
                var textInput = '<div class="ps_rel"><input type="text" class="form-control" name="article[]" placeholder="Enter other content url" value=""><span class="remove articleRemove"><img src="/images/delete.png"> </span></div>';
                $(this).before(textInput);
                articleCounter++;

            }

        });
        $(document).on("click",".remove",function () {



            if($(this).hasClass("fbRemove")){

                if(fbCounter == '1')
                    return;
                fbCounter--;
            }

            if($(this).hasClass("twitterRemove")){
                if(twitterCounter == '1')
                    return;
                twitterCounter--;
            }

            if($(this).hasClass("redditRemove")){
                if(redditCounter == '1')
                    return;
                redditCounter--;
            }

            if($(this).hasClass("youtubeRemove")){
                if(youtubeCounter == '1')
                    return;
                youtubeCounter--;
            }

            if($(this).hasClass("linkedInRemove")){
                if(linkedInCounter == '1')
                    return;
                linkedInCounter--;
            }
            if($(this).hasClass("articleRemove")){

                if(articleCounter == '1')
                    return;
                articleCounter--;
            }
            $(this).prev("input").remove();
            $(this).remove();

        });

    });
    function formSubmit(){
        return true;
        var urlRegex = '(http[s]?:\/\/)?([^\/\s]+\/)(.*)';

        if($("#blogger").val().trim() != ""){
            //alert($("#blogger").val().trim());
            //return false;
            if(!$("#blogger").val().trim().match(urlRegex)){
                alert("Blog does not have correct url");
                return false;
            }
        }
        if($("#video_for_us").val().trim() != ""){
            //alert($("#blogger").val().trim());
            //return false;
            if(!$("#video_for_us").val().trim().match(urlRegex)){
                alert("Video does not have correct url");
                return false;
            }
        }
        return true;
    }

    function  superDropFormValidation(){
        var flag = true;
        $.each($("input[name='linkedIn[]']"),function () {
            var data_value = $(this).val().trim();
            if( data_value!= ''){
                if(data_value.indexOf('https://www.linkedin.com/') > -1){

                }else{
                    alert("Please enter valid url for linkedIn");
                    $(this).focus();
                    flag =  false;
                }
            }
        });
        $.each($("input[name='facebook[]']"),function () {
            var data_value = $(this).val().trim();
            if( data_value!= ''){
                if(data_value.indexOf('https://www.facebook.com/') > -1){

                }else{
                    alert("Please enter valid url for facebook");
                    $(this).focus();
                    flag =  false;
                }
            }
        });
        $.each($("input[name='twitter[]']"),function () {
            var data_value = $(this).val().trim();
            if( data_value!= ''){
                if(data_value.indexOf('https://twitter.com/') > -1){

                }else{
                    alert("Please enter valid url for twitter");
                    $(this).focus();
                    flag =  false;
                }
            }
        });
        $.each($("input[name='redit[]']"),function () {
            var data_value = $(this).val().trim();
            if( data_value!= ''){
                if(data_value.indexOf('https://www.reddit.com/') > -1){

                }else{
                    alert("Please enter valid url for reddit.");
                    $(this).focus();
                    flag =  false;
                }
            }
        });
        $.each($("input[name='youtube[]']"),function () {
            var data_value = $(this).val().trim();
            if( data_value!= ''){
                if(data_value.indexOf('https://www.youtube.com/') > -1){

                }else{
                    alert("Please enter valid url for youtube.");
                    $(this).focus();
                    flag =  false;
                }
            }
        });
        return flag;
    }


</script>

<style>
    .db_tabs .nav-tabs li{width:50%;text-align:center;border: 1px solid #ddd;border-bottom;0}
    .db_tabs .nav-tabs li a{padding: 9px 0px;  width: 100%;      display: inline-block;        color: #000;        font-size: 17px}
    .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {border-radius: 0;border:1px solid #222838;background: #222838;color:#fff}

    .mt-30{margin-top:20px}
    .socialForm-in .noticeTxt_{color:#019101; font-size: 13px; text-transform: capitalize; margin-left: 3px;
        font-weight: 500; letter-spacing: .5px;
    }

.socialForm-wrapper .box-body img {width:90%; }
.bluiIcons{display: flex;flex-wrap: wrap;width:100%;justify-content: center; margin:40px auto; text-align:center;}
.bluiIcons>div{width:160px;margin-bottom: 25px;}
.bluiIcons a{display: block; }
.bluiIcons a img{width:75px!important;}
.bluiIcons a span{display:block;font-size:15px;color:#000;font-weight:500;padding:0px 2px;line-height: 18px;}
.paddInner .card.card-info{min-height:170px;}



@media(max-width:1520px){	
	.bluiIcons>div{ width:150px; margin-bottom: 25px; }
}
@media(max-width:1400px){	
	.bluiIcons>div{ width:138px; margin-bottom: 25px; }
}

@media(max-width:768px){
.bluiIcons{display: block;justify-content: center;}
.bluiIcons>div{float:left;width:50%;;margin-bottom: 15px;height: 120px;}
.bluiIcons a span {font-size: 13px; padding: 0px 5px;}
.paddInner .card.card-info{min-height:auto;}
}
</style>
