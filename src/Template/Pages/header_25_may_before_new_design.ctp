<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <style type="text/css">
            @media (max-width: 1500px){
			.digit { width: 20px; font-size: 22px;}
			}
			.sticky {position:fixed;top:0; width:100%; z-index:999;background:#fff;box-shadow:0px 1px 0px #ccc;}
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
        <meta name="description" content="<?php
        if (isset($description)) {
            echo $description;
        } else {
            echo "";
        }
        ?>">
        <meta name="google-site-verification" content="z024l1-vyA8qjU5TdwvIrvMsqYe36gIFom-s3CkIaZU" />

        <title><?php
            if (isset($title)) {
                echo $title;
            } else {
                echo "Aussie Digital";
            }
            ?></title>


        <!--<noscript id="deferred-styles">-->
        <link rel="stylesheet" type="text/css" href="/css/site/stylesheet.css" />
        <link rel="stylesheet" type="text/css" href="/css/site/responsive.css" />
        <link rel="stylesheet" type="text/css" href="/css/site/bootstrap.min.css" />
        

<script async src="https://www.googletagmanager.com/gtag/js?id=UA-120546568-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'UA-120546568-1');
</script>

    </head>
    <body>
         <div class="topbar-section">
             <div class="container-fluid">
                    <div class="row">
                       <div class="col-sm-6">
                          <ul class="topbar-socialicon-box">
                             <li><a target="_blank" href="https://www.facebook.com/aussiedigital/"><img src="images/facebook.png" alt="Facebook"></a></li>
                             <li><a target="_blank" href="https://www.instagram.com/aussiedigital.io/"><img src="images/instagram.png" alt="Instagram"></a></li>
                             <li><a target="_blank" href="https://twitter.com/aussie_digital"><img src="images/twitter.png" alt="Twitter"></a></li>
                             <li><a target="_blank" href="https://www.linkedin.com/company/aussiedigital/"><img src="images/linkedin1.png" alt="LinkedIn"></a></li>
                             <li><a target="_blank" href="https://www.youtube.com/channel/UCGoncZDbjH21YOi4i4YwroA"><img src="images/youtube-icon.png" alt="Youtube"></a></li>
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
                <div class="container-fluid clearfix">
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
                                <a href="javascript:void(0);" class="dropdownClick">
                                    <i class="profileImgWrap">
                                        <img src="<?php
                                        if($Auth['image']){
                                        echo "/uploads/user/".$Auth['image'];
                                        }else{ echo "/img/user.png"; }?>" alt="" />
                                    </i>
                                    <span class="profileNameWrap"><?php
                                    echo ucfirst($Auth['username']); ?></span>
                                </a>
                                <ul class="dropdownNav">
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
