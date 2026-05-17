<!DOCTYPE html>
<html lang="en">
   <head>
      <title>Aussie Digital</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="stylesheet" type="text/css" href="/css/style.css">
      <link rel="stylesheet" type="text/css" href="/css/responsive.css">
      <link rel="stylesheet" href="/css/bootstrap.min.css">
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
                     <li><a target="_blank"href="https://www.facebook.com/aussiedigital/"><img src="/images/facebook.png" alt="Facebook"></a></li>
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
            <div class="logo"><a href="/"><img src="/images/logo.png" alt=""></a></div>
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
                     <li><a href="/user/register" class="header-loginbtn">Rigister</a></li>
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
      <div class="login-midsection signUp-page">
         <div class="login-midWrapper fullWidth">
            <div class="container">
               <div class="row">
                  <div class="col-md-6 pr-lg-5">
                     <div class="login-leftBox">
                        <h2 class="section-HD tal">SIGN UP</h2>
                        <p>Sign up to start your session</p>
                        <div id="second_step" style="display: none;"  class="login-forms">
                            <span style = "color:green">Note: You have successfully registered. Please check your mail to verify your account.</span>
                        </div>

                        <div id="api_error" style="display: none;"  class="login-forms">
                            <span style = "color:red" class = "api_error"></span>
                        </div>
                        <?php echo $this->Form->create('user', ['url' => 'user/register', "id" => "registerForm"]); ?>
                           <div class="row">
                              <div class="col-6">
                                 <div class="form-group">
                                    <?php echo $this->Form->control('username', ["class" => "form-control input-field", "label" => false, "Placeholder" => "Username", "autocomplete" => "off", "id" => "register-username"]); ?>
                                    <!-- <div class="input-loader"><img id="username_loader" alt="loader" style="display: none;" src="/images/loader.gif"></div> -->
                                 </div>
                                 <label id="already_username_error" class="error"></label>
                              </div>
                              <div class="col-6">
                                 <div class="form-group">
                                    <?php echo $this->Form->control('name', ["class" => "form-control input-field", "label" => false, "Placeholder" => "Name"]); ?>
                                 </div>
                              </div>
                              <div class="col-6">
                                 <div class="form-group">
                                    <?php echo $this->Form->control('email', ["class" => "form-control input-field", "label" => false, "Placeholder" => "Email", "id" => "register-email"]); ?>
                                    <!-- <div class="input-loader"><img id="email_loader" alt="loader" style="display: none;" src="/images/loader.gif"></div> -->
                                 </div>
                                 <label id="already_email_error" class="error"></label>
                              </div>
                              <div class="col-6">
                                 <div class="form-group">
                                    <?php echo $this->Form->control('phone_number', ["class" => "form-control input-field", "label" => false, "Placeholder" => "Phone Number"]); ?>
                                    <!-- <div class="input-loader"><img id="phone_loader" alt="loader" style="display: none;" src="/images/loader.gif"></div> -->
                                 </div>
                                 <label id="already_phone_error" class="error"></label>
                              </div>
                              <div class="col-6">
                                 <div class="form-group">
                                    <?php echo $this->Form->control('password', ["class" => "form-control", "label" => false, "Placeholder" => "Password", "id" => "sign-password"]); ?>
                                 </div>
                              </div>
                              <div class="col-6">
                                 <div class="form-group">
                                    <?php echo $this->Form->control('referral_code', ["class" => "form-control", "label" => false, "Placeholder" => "Referral Code", "value" => isset($refer_code) ? $refer_code : ""]); ?>
                                 </div>
                              </div>
                              <div class="col-6">
                                 <div class="form-group">
                                    <?php echo $this->Form->control('confirm_password', ["type" => "password", "class" => "form-control", "label" => false, "Placeholder" => "Retype Password", "id" => "confirm_password"]); ?>
                                 </div>
                              </div>                              
                              <div class="col-6">
                                 <div class="form-group">
                                    <?php echo $this->Form->control('country', ['options' => $countries, "class" => "form-control country_dropdown", "label" => false, "id" => "country", "empty" => "--Select Country--"]); ?>
                                <span class = "select_error error"></span>
                                 </div>
                              </div>

                           </div>
                           <div class="form-group">
                              <?= $this->Recaptcha->display(); ?>
                                <!--<h2 type="text" id="mainCaptcha1"></h2>
                                <p><input type="button" id="refresh1"  value = "REFRESH" onclick="Captcha();"/></p>
                                <input type="text" id="txtInput1" class="form-control" style="width:110%" autocomplete="off"/>

                                <span style="color:red" id = "error-captcha1"></span>-->
                                 <label class="error_msg error" id = "register_error_msg" style="display: none"></label>
                           </div>
                           <div class="form-group flexBox">
                              <div class="flexBox spacebetween fullWidth">
                                 <div class="rm">
                                    <input type="checkbox" name="agree_condition" id="agree_condition" > I agree with the <a href="/terms-conditions" target="_blank" >Terms &amp; Conditions.</a>
                                 </div>
                              </div>
                              <span class="checkmark" style="color:red"></span>
                           </div>
                           <div class="form-group pt-3 mb-3">
                              <button type="submit" class="btn btn-primary submit-btn btnhover-effect-2" id="register_submit">Register</button>
                           </div>
                           <div class="form-group tac dont-have-ac">Do you already have an account? <a href="/user/login">Sign in</a></div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
	  <div class="mobileviewimg"><img src="/images/signUp-image.png" alt="img"></div>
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
		function myFunction(x) {
		  x.classList.toggle("chang");
		}
	</script>
	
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
           $("#registerForm").validate({
            rules: {
                username: {
                    required: true,
                },
                email: {
                    required: true,
                    email: true
                },
                password: {
                    required: true,
                },
                name: {
                    required: true,
                },
                phone_number: {
                    required: true,
                    number: true,
                    minlength: 8,
                    maxlength:12
                },
                country:{
                    selectcheck: true
                },
                confirm_password: {
                    required: true,
                    equalTo: "#sign-password"
                },
                agree_condition: {
                    required: true,
                }
            },
            errorPlacement: function(error, element) {
                if (element.attr("name") == "username") {
                    $("#register-username").addClass("error");
                    $("input#register-username").after(error);
                }
                if (element.attr("name") == "email") {
                    $("#register-email").addClass("error");
                    $("input#register-email").after(error);
                }
                if (element.attr("name") == "password") {
                    $("#sign-password").addClass("error");
                    $("input#sign-password").after(error);
                }
                if (element.attr("name") == "name") {
                    $("#name").addClass("error");
                    $("input#name").after(error);
                }
                if (element.attr("name") == "phone_number") {
                    $("#phone-number").addClass("error");
                    $("input#phone-number").after(error);
                }
                if (element.attr("name") == "confirm_password") {
                    $("#confirm_password").addClass("error");
                    $("input#confirm_password").after(error);
                }

                if (element.attr("name") == "agree_condition") {
                    $("#agree_condition").addClass("error");
                    $("input#agree_condition").after(error);
                }
            },
            submitHandler: function(form) {

              /*var string1 = removeSpaces(document.getElementById('mainCaptcha1').value);

              var string2 = removeSpaces(document.getElementById('txtInput1').value);
              if (string1 != string2){
                     $('#error-captcha1').text("Invalid captcha");
                     return false;
                   }*/
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        $("#register_loader").show();
                        $("#register_error_msg").html("").hide();
                        // $("#register_submit").val("loading...");
                        $("#register_submit").text("loading...");
                        $("#register_submit").attr("disabled", true);
                    },
                    success: function(response) {
                        console.log(response);
                        $("#register_loader").hide();
                        // alert(response.status);
                        if (response.status == -1) {
                            // grecaptcha.reset();
                            $("#register_error_msg").html(response.message).show();
                        } else if (response.status == 1) {
                            $("#user_register_form").hide();
                            // $("#qrImage").attr("src", response.qrImage);
                            // $("#secret_key").val(response.secretKey);
                            // $("#second_step_id").val(response.user_id);
                            // $("#2FA_msg").html(response.message);
                            // $("#verification-code").val("");
                            $('#registerForm').trigger("reset");
                            $("#second_step").show();
                        } else if (response.status == 2) {
                            $("#api_error").show();
                            $(".api_error").html(response.message);
                        } else {
                            $("#register_error_msg").html(response.message).show();
                        }
                        // $("#register_submit").val("Register");
                        $("#register_submit").text("Register");
                        $("#register_submit").attr("disabled", false);
                    }
                });
            }
        });

         jQuery.validator.addMethod('selectcheck', function (value) {

                if(value == ''){
                $('.select_error').text("This field is required.");
                return false;
                }else{
                $('.select_error').text("");
                return true;
                }
        });



         $(document).on('keyup', "#register-username", function() {
            var username = $("#register-username").val();
            if (username) {
                $.ajax({
                    url: "<?php echo $this->Url->build('user/users/checkUsername'); ?>",
                    type: "post",
                    data: {
                        username: username,
                    },
                    beforeSend: function() {
                        $("#username_loader").show();
                    },
                    success: function(result) {
                        $("#username_loader").hide();
                        if (result == 1) {

                            $("#already_username_error").html("Username already used, please try another username.").show();
                            $("#register_submit").attr("disabled", 'disabled');
                        } else {
                            //                            $("#already_username_error").html("");
                            $("#register_submit").removeAttr("disabled");
                        }
                    }
                });
            }
        });

        $(document).on('keyup', "#phone-number", function() {
            var phone = $("#phone-number").val();
            if (phone) {
                $.ajax({
                    url: "<?php echo $this->Url->build('user/users/checkPhonenumber'); ?>",
                    type: "post",
                    data: {
                        phone: phone,
                    },
                    beforeSend: function() {
                        $("#phone_loader").show();
                    },
                    success: function(result) {
                        $("#phone_loader").hide();
                        if (result == 1) {

                            $("#already_phone_error").html("phone number already used.").show();
                            $("#register_submit").attr("disabled", 'disabled');
                        } else {
                             $("#already_phone_error").html("");
                            $("#register_submit").removeAttr("disabled");
                        }
                    }
                });
            }
        });

        $(document).on('keyup', "#register-email", function() {
            var email = $("#register-email").val();
            if (email) {
                $.ajax({
                    url: "<?php echo $this->Url->build('user/users/checkEmail'); ?>",
                    type: "post",
                    data: {
                        email: email,
                    },
                    beforeSend: function() {
                        $("#email_loader").show();
                    },
                    success: function(result) {
                        $("#email_loader").hide();
                        if (result == 1) {
                            $("#already_email_error").html("Email already used, please try another email.").show();
                            $("#register_submit").attr("disabled", 'disabled');
                        } else {
                            $("#already_email_error").html("");
                            $("#register_submit").removeAttr("disabled");
                        }
                    }
                });
            }
        });

        $(document).on("keydown", "#register-username", function(e) {
            $("#already_username_error").html("");
            if (e.which == 32) {
                $("#already_username_error").html("Space is not allowed in username.").show();
                return false;
            }
        });

        $(document).on("click", ".email_verification_code", function() {
            var id = $("#second_step_id").val();
            if (id) {
                $.ajax({
                    url: "<?php echo $this->Url->build('/sendcode'); ?>",
                    type: "post",
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(response) {
                        $(".second_verification_msg").fadeIn();
                        $(".second_verification_msg").html(response.message);
                        setTimeout(function() {
                            $(".second_verification_msg").fadeOut();
                        }, 5000);
                    }
                });
            }
        });
      </script>



   </body>


</html>