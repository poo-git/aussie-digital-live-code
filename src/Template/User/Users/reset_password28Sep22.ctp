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
                        <li><a href="aboutus.html">about</a></li>
                        <li><a href="tradeo-exchange.html">trading exchange</a></li>
                        <li><a href="tradezy-ecommerce.html">e-commerce</a></li>
                        <li><a href="index.html#b2b-section">b2b</a></li>
                     </ul>
                  </div>               
               </div>
            </div>            
         </div>
      </div>
      <header>
         <div class="container">
            <div class="logo"><a href="index.html"><img src="images/logo.png" alt=""></a></div>
            <nav>
               <ul class="menu itemCenter">
                  <li class="active drop-men">
                     <a href="javaScript:;">ICO</a>
                     <span class="drop-icon"><img src="images/header-dropdown-icon.png" alt=""></span>
                     <ul class="subNav">
                        <li><a href="aboutus.html">About Us</a></li>
                        <li><a href="tradeo-exchange.html">Trading Exchange</a></li>
                        <li><a href="tradezy-ecommerce.html">Ecommerce</a></li>
                        <li><a href="reward-program.html">Rewards Program</a></li>
                        <li><a href="chatezy-social-media.html">Social Media</a></li>
                        <li><a href="index.html#advertising-section">Advertising</a></li>
                        <li><a href="index.html#b2b-section">B2B</a></li>
                        <li><a href="index.html#timeline-section">Timeline</a></li>
                        <li><a href="index.html#media-section">Media</a></li>
                        <li><a href="index.html#team-section">Team</a></li>
                     </ul>
                  </li>
                  <li><a href="staking.html">Staking</a></li>
                  <li><a href="superdrop.html">SuperDrop</a></li>
                  <li><a href="javascript:;">Referrals</a></li>
                  <li><a href="news.html">News</a></li>
                  <li><a href="our-story.html">Our Story</a></li>                 
               </ul>
               <div class="header-btnwrapper">
                  <ul>
                     <li><a href="login.html" class="/user/login">Login</a></li>
                     <li><a href="sign-up.html" class="user/register">Rigister</a></li>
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
                        <h2 class="section-HD tal">Reset Password</h2>
                        <?php echo $this->Flash->render() ?>
                        <?php echo $this->Form->create('reset_password', ['url' => ['action' => 'reset_password'], "id" => "reset_password"]); ?>
                        <?php
                        echo $this->Form->control('token', ["type" => "hidden", "value"=> $token]);
                        ?>
                           <div class="form-group">

                            <?php echo $this->Form->control('new_password', ["type" => "password", "class" => "form-control input-field", "label" => false, "Placeholder" => "New Password", "id" => "new_password"]); ?>

                           </div>
                           <div class="form-group">

                            <?php echo $this->Form->control('confirm_password', ["type" => "password", "class" => "form-control", "label" => false, "Placeholder" => "Confirm Password", "id" => "confirm_password"]); ?>
                              
                           </div>
                          
                           <div class="form-group pt-3 mb-3">
                            <?php if($user_exist_on_tradedo) { ?>
                              <input type="checkbox" id="change" name="change" value="1" checked>
                            <label for="change"> Reset this same password on tradedo</label><br>
                            <?php } ?>
                              <button type="submit" class="btn btn-primary submit-btn btnhover-effect-2">Reset</button>
                              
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
               <div><?php echo date('Y'); ?> <a href="index.html">aussiedigital.io</a> All rights reserved</div>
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
         
        $(function () {
                $('input').iCheck({
                    checkboxClass: 'icheckbox_square-blue',
                    radioClass: 'iradio_square-blue',
                    increaseArea: '20%' /* optional */
                });
            });

            $(document).ready(function () {
                $("#reset_password").validate({
                    rules: {
                        new_password: {
                            required: true,
                        },
                        confirm_password: {
                            required: true,
                            equalTo: "#new_password"
                        },
                    }
                });
            });
         
     </script>
   </body>


</html>