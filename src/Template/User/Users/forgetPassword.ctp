<?php
      use Cake\View\Helper\HtmlHelper;
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <title>Aussie Digital</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="stylesheet" type="text/css" href="css/style.css">
      <link rel="stylesheet" type="text/css" href="css/responsive.css">
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <?php
           echo $this->Html->css([ 
            '/webfont/css/bootstrap.min.css',
            '/webfont/css/responsive.css',
            '/webfont/css/style.css',
           ]);
      ?>
      <?php
           echo $this->Html->script([ 
            '/webfont/js/bootstrap.min.js',
            '/webfont/js/jquery.min.js',
            '/webfont/js/popper.min.js',
           ]);
      ?>
   </head>
   <body>
      <div class="topbar-section">
         <div class="container">
            <div class="row">
               <div class="col-sm-6">
                  <ul class="topbar-socialicon-box">
                     <li><a href="javaScript:;"><img src="/images/facebook.png" alt="Facebook"></a></li>
                     <li><a href="javaScript:;"><img src="/images/instagram.png" alt="Instagram"></a></li>
                     <li><a href="javaScript:;"><img src="/images/twitter.png" alt="Twitter"></a></li>
                     <li><a href="javaScript:;"><img src="/images/linkedin.png" alt="LinkedIn"></a></li>
                     <li><a href="javaScript:;"><img src="/images/youtube-icon.png" alt="Youtube"></a></li>
                  </ul>
               </div>
               <div class="col-sm-6">
                  <div class="topbar-nav">
                     <ul>
                        <li><a href="/about-us">about</a></li>
                        <li><a href="/tradeo-exchange">trading exchange</a></li>
                        <li><a href="/tradezy-ecommerce">e-commerce</a></li>
                        <li><a href="/#b2b-section">b2b</a></li>
                     </ul>
                  </div>               
               </div>
            </div>            
         </div>
      </div>
      <header class = "<?php
            if ($this->request->action != "home") {
                echo "innerHeader";
            }
            ?>">
         <div class="container clearfix">
            <div class="logo"><a href="/"><img src="images/logo.png" alt=""></a></div>
            <nav>
               <ul class="menu itemCenter">
                  <li class="dropdownWrap drop-click dropdownClickCaretICO active drop-men">
                                    <a href="javascript:void(0)" class="dropdownClick <?php
                                    if ($this->request->controller == "Pages" && $this->request->action == "home") {
                                        echo "active";
                                    }
                                    ?>">ICO</a>
                                     <span class="drop-icon"><img src="images/header-dropdown-icon.png" alt=""></span>
                                    <ul class="subNav">
                        <li><a href="/about-us" >About Us</a></li>
                        <li><a href="/tradeo-exchange">Trading Exchange</a></li>
                        <li><a href="/tradezy-ecommerce">Ecommerce</a></li>
                        <li><a href="/reward-program">Rewards Program</a></li>
                        <li><a href="/social-media">Social Media</a></li>
                        <li><a href="/#advertising-section">Advertising</a></li>
                        <li><a href="/#b2b-section">B2B</a></li>
                        <li><a href="/#timeline-section">Timeline</a></li>
                        <li><a href="/#media-section">Media</a></li>
                        <li><a href="/#team-section">Team</a></li>
                     </ul>
                  </li>
                  <li><a href="/staking" class="<?php
                    if ($this->request->controller == "Pages" && $this->request->action == "staking") {
                        echo "active";
                    }
                    ?>">Staking</a></li>
                <li><a href="/superdrop" class="<?php
                 if ($this->request->controller == "Pages" && $this->request->action == "superdrop") {
                            echo "active";
                        }
                ?>">SuperDrop</a></li>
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
               <div class="header-btnwrapper">
                  <ul>
                     <li><a href="/user/login" class="header-loginbtn">Login</a></li>
                     <li><a href="/user/register" class="header-loginbtn">Rigister</a></li>
                  </ul>
               </div>
               <a href="javascript:void(0)" class="showMobMenu">
                  <i class="bar1"></i>
                  <i class="bar2"></i>
                  <i class="bar3"></i>
               </a>
            </nav>
         </div>
      </header>      
      <div class="login-midsection">
         <div class="login-midWrapper fullWidth">
            <div class="container">
               <div class="row">
                  <div class="col-md-6 pr-lg-5">
                     <div class="login-leftBox pr-md-5">
                        <h2 class="section-HD tal">Forgot Password</h2>
                        <p>Enter the Email registerd to your Account</p>
                        <?php echo $this->Form->create('forget_password', ['url' => 'user/forget-password', "id" => "forget_password"]); ?>
                           <div class="form-group">

                            <input type="email" class="form-control input-field" name="forget_email" placeholder="Email">


                           </div>
                           <div class="form-group pt-3 mb-3">
                              <button type="submit" class="btn btn-primary submit-btn btnhover-effect-2" id="forget_submit">Submit</button>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="footer-wrappers">
         <div class="footer-copyright tac">
            <div class="container">
               <div>2021 <a href="index.html">aussiedigital.io</a> All rights reserved</div>
            </div>
         </div>
      </div>     
      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.min.js"></script>
      <script src='https://www.google.com/recaptcha/api.js'></script>
      <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js'></script>
      <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/additional-methods.min.js'></script>


      <script type="text/javascript">
        
      </script>
   </body>


</html>