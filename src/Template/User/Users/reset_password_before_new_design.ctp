<?php
      use Cake\View\Helper\HtmlHelper;
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <title>Aussie Digital</title>
	  <link rel="icon" href="/images/favicon.ico" type="image/ico" />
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
                     <li><a target="_blank" href="https://www.facebook.com/aussiedigital/"><img src="/images/facebook.png" alt="Facebook"></a></li>
                     <li><a target="_blank" href="https://www.instagram.com/aussiedigital.io/"><img src="/images/instagram.png" alt="Instagram"></a></li>
                     <li><a target="_blank" href="https://twitter.com/aussie_digital"><img src="/images/twitter.png" alt="Twitter"></a></li>
                     <li><a href="javaScript:;"><img src="/images/linkedin1.png" alt="LinkedIn"></a></li>
                     <li><a target="_blank" href="https://www.youtube.com/channel/UCGoncZDbjH21YOi4i4YwroA"><img src="/images/youtube-icon.png" alt="Youtube"></a></li>
                  </ul>
               </div>
               <div class="col-sm-6">
                  <div class="topbar-nav">
                     <ul>
                        <li><a href="/about-us">about us</a></li>
                        <li><a href="/tradeo-exchange">trading exchange</a></li>
                        <li><a href="/tradezy-ecommerce">e-commerce</a></li>
                        <li><a href="/social-media">Social Media</a></li>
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
            <div class="logo loginLog"><a href="/"><img src="/images/logo.png" alt=""></a></div>
            <nav>
               <ul class="menu itemCenter">
                  <li class="dropdownWrap drop-click dropdownClickCaretICO active drop-men">
					<a href="javascript:void(0)" class="dropdownClick <?php
					if ($this->request->controller == "Pages" && $this->request->action == "home") {
						echo "active";
					}
					?>">TOKEN SALE</a>
					 <span class="drop-icon"><img src="/images/header-dropdown-icon.png" alt=""></span>
					<ul class="subNav">
						<li><a href="/#tokenomics">Tokenomics</a></li>
						<li><a href="/#timeline-section">Timeline</a></li>
						<li><a href="/reward-program">Rewards Program</a></li>
					</ul>
                  </li>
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
               <div class="header-btnwrapper">
                  <ul>
                     <li><a href="/user/login" class="header-loginbtn">Login</a></li>
                     <li><a href="/user/register" class="header-loginbtn">Register</a></li>
                  </ul>
               </div>
               
			   
				<div class="hamburger showMobMenu" onclick="myFunction(this)">
				  <div class="bar1"></div>
				  <div class="bar2"></div>
				  <div class="bar3"></div>
				</div>
      </nav>
			
<script>
	function myFunction(x) {
	  x.classList.toggle("chang");
	}
</script>
		
			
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