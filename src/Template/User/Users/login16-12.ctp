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
            <div class="logo loginLog"><a href="/"><img src="/images/logo.png" alt=""></a></div>
            <nav>
               <ul class="menu itemCenter">
                  <li class="dropdownWrap drop-click dropdownClickCaretICO active drop-men">
                                    <a href="javascript:void(0)" class="dropdownClick <?php
                                    if ($this->request->controller == "Pages" && $this->request->action == "home") {
                                        echo "active";
                                    }
                                    ?>">ICO</a>
                                     <span class="drop-icon"><img src="/images/header-dropdown-icon.png" alt=""></span>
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
                     <div class="login-leftBox loginPage pr-md-5">
                        <h2 class="section-HD tal">SIGN IN</h2>
                        <p>Enter your login ID and password</p>
                        <?php echo $this->Form->create('login', ['url' => 'user/login', "id" => "login-form"]); ?>
                           <div class="form-group">

                              <?php echo $this->Form->control('username', ["class" => "form-control input-field", "label" => false, "value" => isset($_COOKIE['username']) ? $_COOKIE['username'] : '', "Placeholder" => "Username"]); ?>

                           </div>
                           <div class="form-group">
                              <?php echo $this->Form->control('password', ["type" => "password", "class" => "form-control", "label" => false, "value" => isset($_COOKIE['password']) ? $_COOKIE['password'] : '', "Placeholder" => "Password"]); ?>
                           </div>
                           <div class="form-group">
                              <!-- <div class="g-recaptcha" id="rcaptcha"  data-sitekey="site key"></div>
                              <span id="captcha" style="color:red" /></span> -->

                              <?= $this->Recaptcha->display(); ?>

                       <!--<h2 type="text" id="mainCaptcha"></h2>
                       <p><input type="button" id="refresh"  value = "REFRESH" onclick="Captcha();"/></p>
                       <input type="text" id="txtInput" class="form-control" style="width:42%" autocomplete="off"/>
-->
<!--                       <span style="color:red" id="error-captcha"></span>-->
                          <label class="error-message error" style="display: none"></label>
                           </div>
                           <div class="form-group flexBox">
                              <div class="flexBox spacebetween fullWidth">
                                 <div class="rm">

                                    <input id="login_checkbox" type="checkbox" name="rememberMe" <?php echo isset($_COOKIE['username']) && isset($_COOKIE['password']) ? 'checked' : ''; ?>> Remember Me
                                    <span class="checkmark"></span>

                                   <!--  <input type="checkbox" name="rememberMe" <?php //echo!empty($rememberMe['username']) ? 'checked' : ''; ?>> --> 
                                 </div>
                                 <div class="fp">
                                    <a href="/user/forget-password">Forgot Password</a>
                                 </div>
                              </div>
                           </div>
                           <div class="form-group pt-3 mb-3">
                              <button type="submit" class="btn btn-primary submit-btn btnhover-effect-2" id = "user_login">Sign In</button>
                              
                           </div>
                           <div class="form-group tac dont-have-ac">Don’t have an Account ? <a href="/user/register">Sign Up</a></div>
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


      <script>
         function get_action(form) 
         {
             var v = grecaptcha.getResponse();
             if(v.length == 0)
             {
                 document.getElementById('captcha').innerHTML="You can't leave Captcha Code empty";
                 return false;
             }
             else
             {
                  document.getElementById('captcha').innerHTML="Captcha completed";
                 return true; 
             }
         }
      </script>

      <script type="text/javascript">
          
        function setCookie(cname, cvalue, exdays) {
        var d = new Date();
        d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
        var expires = "expires=" + d.toUTCString();
        document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
        }

        function getCookie(cname) {
            var name = cname + "=";
            var decodedCookie = decodeURIComponent(document.cookie);
            var ca = decodedCookie.split(';');
            for (var i = 0; i < ca.length; i++) {
                var c = ca[i];
                while (c.charAt(0) == ' ') {
                    c = c.substring(1);
                }
                if (c.indexOf(name) == 0) {
                    return c.substring(name.length, c.length);
                }
            }
            return "";
        }

      function delete_cookie(name) {
          document.cookie = name + '=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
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
        $("#login-form").validate({
            rules: {
                username: {
                    required: true,
                },
                password: {
                    required: true,
                },
            },
            submitHandler: function(form) {
             /* var string1 = removeSpaces(document.getElementById('mainCaptcha').value);

              var string2 = removeSpaces(document.getElementById('txtInput').value);

              if (string1 != string2){
                     $('#error-captcha').text("Invalid captcha");
                     return false;
                   }*/


                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        $(".error-message").html('').hide();
                        $('#login_loader').show();
                        // $("#user_login").val("loading...");
                        $("#user_login").text("loading...");
                        $("#user_login").attr("disabled", true);
                    },
                    success: function(response) {
                        var username = $(form).find("input[name='username']").val();
                        var password = $(form).find("input[name='password']").val();
                        var rememberMe = $(form).find("input[name='rememberMe']").is(":checked");

                        $('#login_loader').hide();
                        if (response.status == -1) {
                            $(".error-message").html(response["message"]).show();
                            grecaptcha.reset();
                        } else if (response.status == 1) {
                            // $("#user_login_form").hide();
                            // $("#second_step_login").show();
                            $("#user_id").val(response.user_id);
                            if (rememberMe) {
                                setCookie('username', username, 7);
                                setCookie('password', password, 7);
                            } else {
                                delete_cookie('username');
                                delete_cookie('password');
                            }

                             window.location.href = "<?php echo $this->Url->build('/user'); ?>"

                        } else if (response.status == 2) {
                          
                            if (rememberMe) {
                                setCookie('username', username, 7);
                                setCookie('password', password, 7);
                            } else {
                                delete_cookie('username');
                                delete_cookie('password');
                            }

                            window.location.href = "<?php echo $this->Url->build('/user'); ?>"

                            
                        } else {
                            $(".error-message").html(response["message"]).show();
                        }
                        // $("#user_login").val("Sign In");
                        $("#user_login").text("Sign In");
                        $("#user_login").attr("disabled", false);
                    }
                });
            }
        });
      </script>
   </body>


</html>