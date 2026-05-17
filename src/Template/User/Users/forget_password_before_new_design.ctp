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
                     <li><a target="_blank" href="https://www.linkedin.com/company/aussiedigital/"><img src="/images/linkedin1.png" alt="LinkedIn"></a></li>
                     <li><a target="_blank" href="https://www.youtube.com/channel/UCGoncZDbjH21YOi4i4YwroA"><img src="/images/youtube-icon.png" alt="Youtube"></a></li>
					  <li><a target="_blank" href="https://steemit.com/marketplace/@aussiedigital25/aussie-digital-exchange-ecommerce-social-media-b2b-staking-affiliate"><img src="/images/steemit1.png" style="width:23px;" alt="steemit"></a></li>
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
            <div class="logo"><a href="/"><img src="/images/logo.png" alt="logo"></a></div>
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
         </div>
      </header> 
	  
 
 
      <div class="login-midsection">
         <div class="login-midWrapper forgot fullWidth">
            <div class="container">
               <div class="row">
                  <div class="col-md-6 pr-lg-5">
                     <div class="login-leftBox pr-md-5">
                        <h2 class="section-HD tal">Forgot Password</h2>
                        <p>Enter the Email registered to your Account</p>
                        <label id="forget_msg" class="text-center error"></label>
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
	  <div class="mobileviewimg"><img src="/images/login-image.png" alt="img"></div>
      <div class="footer-wrappers">
         <div class="footer-copyright tac">
            <div class="container">
               <div><?php echo date('Y'); ?> <a href="/">aussiedigital.io</a> All rights reserved</div>
            </div>
         </div>
      </div>     
      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.min.js"></script>
      <script src='https://www.google.com/recaptcha/api.js'></script>
      <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js'></script>
      <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/additional-methods.min.js'></script>

<script>
	function myFunction(x) {
	  x.classList.toggle("chang");
	}
</script>
  <script type="text/javascript">
         $(document).ready (function(){
            $('.showMobMenu').click(function(){
               $(this).toggleClass('change');
               $('.menu').toggleClass('open-menu')
            });
            // Toggle sub menu
            $(".drop-icon").click(function(){  
             $(".subNav").hide(); 
             if($(this).parent(".drop-men").hasClass("active-2")){
               $(".drop-men").removeClass("active-2"); 
               $(this).next(".subNav").hide();

             }
             else{
               $(".drop-men").removeClass("active-2");
               $(this).parent(".drop-men").addClass("active-2");
               $(this).next(".subNav").show();
             }       
           });

         });
      </script>	
      <script type="text/javascript">
        
        $("#forget_password").validate({
            rules: {
                forget_email: {
                    required: true,
                    email: true
                },
            },
            submitHandler: function(form) {
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        $("#forget_loader").show();
                        $("#forget_submit").val("loading...");
                        $("#forget_submit").attr("disabled", true);
                    },
                    success: function(response) {
                        $("#forget_loader").hide();

                        if (response.status) {
                            $("#forget_msg").removeClass("error");
                            $("#forget_msg").css("color", "#75f9a0");
                            $("#forget_msg").text(response.message);
                        } else {
                            $("#forget_msg").addClass("error");
                            $("#forget_msg").text(response.message);
                        }
                        $("#forget_submit").val("submit");
                        $("#forget_submit").attr("disabled", false);
                    }
                });
            }
        });

      </script>
   </body>


</html>