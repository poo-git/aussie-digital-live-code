<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <style type="text/css">
		.sticky {position:fixed;top:0; width:100%; z-index:999;background:#fff;box-shadow:0px 1px 8px #b9b5b5;}
            @media (max-width: 1500px){	
			.digit { width: 20px; font-size: 22px;}
			}
			
        </style>
        <link rel="canonical" href="https://aussiedigital.io"/>
        <link rel="shortcut icon" href="<?php
        if ($this->request->action == "staking") {
            echo "/images/favicon.ico";
        } else {
            echo "/img/favicon.ico";
        }
        ?>" type="image/x-icon">
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">

      
		<meta name="facebook-domain-verification" content="tth16tg0wlhm7lb7fhyana8ffhpqq5" />
        <meta name="google-site-verification" content="z024l1-vyA8qjU5TdwvIrvMsqYe36gIFom-s3CkIaZU" />

        <?php if ($this->request->action == "home") { ?>

            <title>Aussie Digital: Crypto Trading Exchange | Blockchain based eCommerce platform | AUD coin</title>

            <meta name="keywords" content="blockchain-based platform, cryptocurrency trading platform, ecommerce ecosystem, crypto exchange, AUD coin, ecommerce platform, social media chat application">

            <meta name="description" content="Aussie Digital is a new data-driven blockchain-based platform where you can buy crypto coins, AUD coins, use them our eCommerce platform Tradezy, talk with B2B buyers and sellers at ease. Aussie Digital is more than just a crypto trading exchange.">

        <?php } elseif($this->request->action == "aboutUs") { ?>
            <title>About us:Blockchain-based ecosystem that allows users to buy and sell products using cryptocurrency.</title>

            <meta name="keywords" content="cryptocurrency-based ecosystem, coin exchange platform, buy AUD coin, stake and earn crypto coins, digital currency platform">

            <meta name="description" content="Aussie Digital mission is to create a secure environment for crypto users where they can buy the crypto coins, exchange them on Aussie Digital’s trading exchange, connect with B2B buyers and sellers to sell and buy products.">

        <?php } elseif($this->request->action == "tradeoExchange") { ?>
            <title>Tradedo: Crypto trading platform that allows you to buy and sell cryptocurrencies with no hassle.</title>

            <meta name="keywords" content="Crypto trading platform, buy and sell cryptocurrencies, exchange crypto coins, buy bitcoin, buy Ethereum, secure crypto exchange, trade cryptocurrency, exchange crypto coins and altcoins.">

            <meta name="description" content="Aussie Digital Tradedo is the largest, ease-to-use platform that offers a secure trading experience where you can buy and sell bitcoin, Ethereum, and other cryptocurrencies with ease.">

          <?php } elseif($this->request->action == "tradezyEcommerce") { ?>
          <title>Tradezy eCommerce: Set up your shop online and accept crypto and fiat currencies.</title>

          <meta name="keywords" content="Tradezy eCommerce platform, crypto-basedshopping platform, set up your shop online, online shopping platform, Amazon-styled ecommerce platform, blockchain based ecommerce platform, sell products online, set up your online store, B2B marketplace.">

          <meta name="description" content="Tradezy is an innovative blockchain-based eCommerce platform that allows you to set up your store online, sell and buy products online and accept payment in fiat and cryptocurrency both.">

          <?php } elseif($this->request->action == "socialMedia") { ?>
          <title>ChatezySocial Media: Connect with buyers and sellers worldwide and perform transactions online.</title>

          <meta name="keywords" content="Chatezy chat application, b2b social media platform, connect with b2b buyer and sellers, connect with businesses, B2B social media app, B2B chat application, Chatezy B2B platform">

          <meta name="description" content="Chatezy is a revolutionary chat application that allows B2B buyers and sellers to connect on a platform, interact with them, and perform transactions online.">

          <?php } elseif($this->request->action == "rewardProgram") { ?>
          <title>Aussie Digital Rewards: Ger exciting incentives and reward points on every purchase.</title>

          <meta name="keywords" content="Reward points, Aussie Digital reward program, shopping reward points, reward points on payment, earn reward points, redeem reward points.">

          <meta name="description" content="Earn lucrative reward points on every purchase on the Aussie Digital platform. Rewards will be paid in the form of AUD coins that you can use in your next purchase.">

          <?php } elseif($this->request->action == "howToBuy") { ?>
          <title>Buy AUD Coins: Step by step guide to buy AUD tokens on Aussie Digital Platform.</title>

          <meta name="keywords" content="Buy AUD coins, buy crypto coins, buy AUDE, AUDB tokens, buy cryptocurrencies, how to buy AUD coin, step by step guide to buy AUD coin.">

          <meta name="description" content="Step by step guide to buy AUD, AUDB, AUDE tokens on Aussie Digital platform.">

          <?php } elseif($this->request->action == "affiliate") { ?>
          <title>Refer and earn lucrative commissions on every purchase.</title>

          <meta name="keywords" content="affiliate program, refer and earn, earn referral points, affiliate bonus, Aussie Digital affiliate program, promote and earn bonus, earn referral commissions.">

          <meta name="description" content="Affiliate programs is an excellent way to earn some extra money. Coin purchase is not required; bonuses are paid directly in member’s account.">

        <?php } else { ?>

            <meta name="description" content="<?php
            if (isset($description)) {
                echo $description;
            } else {
                echo "";
            }
            ?>">

            <title><?php
            if (isset($title)) {
                echo $title;
            } else {
                echo "Aussie Digital";
            }
            ?></title>

        <?php } ?>

   


        <!--<noscript id="deferred-styles">-->
        <link rel="stylesheet" type="text/css" href="/css/site/stylesheet.css" />
        <link rel="stylesheet" type="text/css" href="/css/site/responsive.css" />
        <link rel="stylesheet" type="text/css" href="/css/site/bootstrap.min.css" />
        

<!-- <script async src="https://www.googletagmanager.com/gtag/js?id=UA-120546568-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'UA-120546568-1');
</script> -->

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-ZV58FBSY3V"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-ZV58FBSY3V');
</script>


    </head>
    <body>
         <div class="topbar-section">
             <div class="container">
                    <div class="row">
                       <div class="col-sm-6">
                          <ul class="topbar-socialicon-box">
                             <li><a target="_blank" href="https://www.facebook.com/aussiedigital/"><img src="/images/facebook.png" alt="Facebook"></a></li>
                             <li><a target="_blank" href="https://www.instagram.com/aussiedigital.io/"><img src="/images/instagram.png" alt="Instagram"></a></li>
                             <li><a target="_blank" href="https://twitter.com/aussie_digital"><img src="/images/twitter.png" alt="Twitter"></a></li>
                             <li><a target="_blank" href="https://www.linkedin.com/company/aussiedigital/"><img src="/images/linkedin1.png" alt="LinkedIn"></a></li>
                             <li><a target="_blank" href="https://www.youtube.com/channel/UCGoncZDbjH21YOi4i4YwroA"><img src="/images/youtube-icon.png" alt="Youtube"></a></li>
							  <li><a target="_blank" href="https://steemit.com/marketplace/@aussiedigital25/aussie-digital-exchange-ecommerce-social-media-b2b-staking-affiliate"><img src="/images/steemit1.png" style="width:23px;" alt="steemit"></a></li>
							  <li><a target="_blank" href="https://www.reddit.com/r/AUD_COIN/"><img src="/images/reddit-s-icon.png" style="width:25px;" alt="steemit"></a></li>
                          </ul>
                       </div>
                       <div class="col-sm-6">
                          <div class="topbar-nav">
                             <ul>
                                <li><a href="/about-us">about Us</a></li>
                                <li><a href="/tradeo-exchange">trading exchange</a></li>
                                <li><a href="/tradezy-ecommerce">e-commerce</a></li>
                                <li><a href="/social-media">Social Media</a></li>
                             </ul>
                          </div>               
                       </div>
                    </div>            
             </div>
      </div>
        <!--main con-->
        <div>
            <!--Start Header -->
            <header id="navbar" class="<?php
            if ($this->request->action != "home") {
                echo "innerHeader";
            }
            ?>">
                <div class="container clearfix">
                    <div class="logo"><a href="/" ><img src="/images/logo.png" alt=""></a></div>
                        <nav>
                            <ul class="menu itemCenter">
                                <li class="dropdownWrap drop-click dropdownClickCaretICO active drop-men">
                                    <a href="javascript:void(0)" class="dropdownClick <?php
                                    if ($this->request->controller == "Pages" && $this->request->action == "home") {
                                        echo "active";
                                    }
                                    ?>">TOKEN SALE</a>
                                     <span class="drop-icon"><img src="images/header-dropdown-icon.png" alt=""></span>
										<ul class="subNav">
											<li><a href="/#tokenomics">Tokenomics</a></li>
											<li><a href="/#timeline-section">Timeline</a></li>
											<!--<li><a href="/#token-sale">Token Sale</a></li>-->
											<li><a href="/reward-program">Rewards Program</a></li>
                                        </ul>
                                </li>
								<!--<li><a href="/airdrop">Airdrop</a></li>-->
                                <li><a href="/staking" class="<?php
                                    if ($this->request->controller == "Pages" && $this->request->action == "staking") {
                                        echo "active";
                                    }
                                    ?>">Staking</a></li>
                                <li><a href="/vesting-distribution" class="<?php
                                    if ($this->request->controller == "Pages" && $this->request->action == "vestingDistribution") {
                                        echo "active";
                                    }
                                    ?>">Vesting Distribution</a></li>
                                <li><a href="/howtobuy" class="<?php
                                 if ($this->request->controller == "Pages" && $this->request->action == "howToBuy") {
                                            echo "active";
                                        }
                                ?>">How to Buy</a></li>
                                <li><a href="/affiliate" class="<?php
                                    if ($this->request->controller == "Pages" && $this->request->action == "affiliate") {
                                        echo "active";
                                    }
                                    ?>">Referrals</a></li>
                                <li><a href="/news" class="<?php
                                    if ($this->request->controller == "Pages" && $this->request->action == "news") {
                                        echo "active";
                                    }
                                    ?>">News</a></li>
                                <li><a href="/our-story" class="<?php
                                    if ($this->request->controller == "Pages" && $this->request->action == "ourStory") {
                                        echo "active";
                                    }
                                    ?>">Our Story</a></li>

                            </ul>
                        
                        <?php if ($Auth) { ?>
                        <ul class="afterLoginLinks">
                            <li>
                                <a href="javascript:void(0)" class="dropdownClick" data-toggle="dropdown">
                                    <i class="profileImgWrap">
                                        <img src="<?php
                                        if($Auth['image']){
                                        echo "/uploads/user/".$Auth['image'];
                                        }else{ echo "/img/user.png"; }?>" alt="" />
                                    </i>
                                    <span class="profileNameWrap"><?php
                                    echo ucfirst($Auth['username']); ?></span>
                                </a>
                                <ul class="dropdownNav dropdown-menu">
                                    <li><a href="/user/dashboard">Dashboard</a></li>
                                    <li><a href="/user/profile">My Profile</a></li>
                                    <li><a href="/user/logout">Sign Out</a></li>
                                </ul>
                            </li>
                        </ul>
                        <?php } else { ?>
                        <div class="header-btnwrapper">
                        <ul class="loginLinks clearfix">

                            <li><a href="/user/login" class="transition login-btn header-loginbtn">Login</a></li>
                            <li><a href="/user/register" class="transition signup-btn header-loginbtn">Register</a></li>

                        </ul>
                    </div>
                        <?php } ?>
                        <!--<a href="javascript:void(0)" class="showMobMenu"><i></i><i></i><i></i></a>-->
<div class="hamburger showMobMenu" onclick="myFunction(this)">
  <div class="bar1"></div>
  <div class="bar2"></div>
  <div class="bar3"></div>
</div>
                        </nav>
                </div>
				
	<script>
		function myFunction(x) {
		  x.classList.toggle("chang");
		}
	</script>
	<style>
.hamburger {
  display: inline-block;
  cursor: pointer;
  display:none;
}
.hamburger .bar1, .hamburger .bar2, .hamburger .bar3 {
  width: 28px;
  height: 3px;
  background-color: #333;
  margin: 6px 0;
  transition: 0.4s;
}
.chang .bar1 {
  -webkit-transform: rotate(-45deg) translate(-6px, 6px);
  transform: rotate(-45deg) translate(-6px, 6px);
}
.chang .bar2 {opacity: 0;}
.chang .bar3 {
  -webkit-transform: rotate(45deg) translate(-7px, -7px);
  transform: rotate(45deg) translate(-7px, -7px);
}

 @media (max-width:768px){
.hamburger{ display:block;}
	}
	</style>
            </header>
            <!--Start Header -->
			
<script>
window.onscroll = function() {myFunction()};

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;

function myFunction() {
  if (window.pageYOffset >= sticky) {
    navbar.classList.add("sticky")
	//alert('ok');
  } else {
    navbar.classList.remove("sticky");
  }
}
</script>
