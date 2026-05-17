<!-- ======= Header ======= -->
  <!-- End Header -->

  <!DOCTYPE html>
  <html lang="en">
      <head>
            
          <title>Aussie Digital</title>
          <link rel="icon" href="/images/favicon.ico" type="image/ico" />
          <link rel="canonical" href="https://aussiedigital.io"/>
          <link rel="shortcut icon" href="" type="image/x-icon">
          <meta charset="utf-8">
          <meta http-equiv="X-UA-Compatible" content="IE=edge">
  
          <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
  
          <!--<noscript id="deferred-styles">-->
         
<!--           <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css" />
       <link rel="stylesheet" type="text/css" href="css/stylesheet.css" />
       <link rel="stylesheet" type="text/css" href="css/style_new.css" />
          <link rel="stylesheet" type="text/css" href="css/responsive.css" />
          <link rel="stylesheet" href="css/bootstrap-icons/bootstrap-icons.css"> -->

         <?php
           echo $this->Html->css([ 
            '/webfont/css/bootstrap.min.css',
            '/css/site/stylesheet.css',
            '/css/site/style_new.css',
            '/webfont/css/responsive.css',
            '/css/bootstrap-icons/bootstrap-icons.css',
           ]);
         ?>
          
  
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-120546568-1"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'UA-120546568-1');
  </script>
  
      </head>
  <body>
        
  <!--Start Header -->
  <header id="navbar" class="fixed-top">
    <div class="container-fluid d-flex align-items-center clearfix">
      <div class="logo">
        <a href="/" ><img src="/images/aussie-logo.png" alt=""></a>
      </div>
      <nav>
        <ul class="menu itemCenter">
          <li class="dropdownWrap drop-click dropdownClickCaretICO active drop-men">
          <a href="javascript:void(0)" class="dropdownClick">Program</a><span class="drop-icon"><i class="bi bi-chevron-down"></i></span>
            <ul class="subNav">
              <li><a href="/staking">Staking</a></li>
              <li><a href="/vesting-distribution">Vesting</a></li>
              <li><a href="/reward-program">Rewards</a></li>
              <li><a href="/burning-program">Burning</a></li>
              <li><a href="/user/register">Affiliate</a></li>
            </ul>
          </li>
          <li><a href="/news">News</a></li>
          <li><a href="/app">App</a></li>
          <li class="dropdownWrap drop-click dropdownClickCaretICO active drop-men">
          <a href="javascript:void(0)" class="dropdownClick">Ecosystem</a> <span class="drop-icon"><i class="bi bi-chevron-down"></i></span>
            <ul class="subNav">
              <li><a href="https://chatezy.io">Chatezy</a></li>
              <li><a href="https://tradezy.io">Tradezy</a></li>
              <li><a href="https://tradedo.io">Tradedo</a></li>
            </ul>
          </li>
          <li class="dropdownWrap drop-click dropdownClickCaretICO active drop-men">
          <a href="javascript:void(0)" class="dropdownClick">Resources</a> <span class="drop-icon"><i class="bi bi-chevron-down"></i></span>
          <ul class="subNav">
            <li><a href="/about-us">About Us</a></li>
            <li><a href="/our-story">Our Story</a></li>
            <li><a href="/career">Careers</a></li>
            <li><a href="/contact-us">Contact</a></li>
          </ul>
          </li>
        </ul>
        <div class="header-btnwrapper">
        <ul class="loginLinks clearfix">
          <li><a href="/user/login" class="transition login-btn header-loginbtn">Login</a>
          </li>
          <li><a href="/user/register" class="transition signup-btn header-loginbtn">Register</a></li>
        </ul>
        </div>
       
        <div class="hamburger showMobMenu" onclick="myFunction(this)">
          <div class="bar1"></div>
          <div class="bar2"></div>
          <div class="bar3"></div>
        </div>
      </nav>
    </div>
  </header><!--Start Header -->
    
    
    
  <script>
  function myFunction(x) {
    x.classList.toggle("chang");
  }
  </script>
    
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
  
   
    <!-- ======= Hero Section ======= -->
  <div class="loginPage registerPage">
  <section class="slider secBg">
     <div class="social-links topSocialLinks text-center text-md-end pt-3 pt-md-0">
     <a target="_blank" href="https://www.facebook.com/aussiedigital/" class="facebook"><img src="/images/fa.png"></a>
		<a target="_blank" href="https://twitter.com/aussie_digital" class="twitter"><img src="/images/tw.png"></a>
		<!--<a target="_blank" href="#" class="aro"><img src="/images/aro.png"></a>-->
		<a target="_blank" href="https://www.linkedin.com/company/aussiedigital/" class="linkedin"><img src="/images/in.png"></a>
		<a target="_blank" href="https://www.instagram.com/aussiedigital.io/" class="instagram"><img src="/images/new-instagram.png"></a>
		<a target="_blank" href="https://www.youtube.com/channel/UCGoncZDbjH21YOi4i4YwroA" class="youtube"><img src="/images/youtube.png"></a>
		<a target="_blank" href="https://www.reddit.com/r/AUD_COIN/" class="reddit"><img src="/images/reddit.png"></a>
		<a target="_blank" href="https://steemit.com/marketplace/@aussiedigital25/aussie-digital-exchange-ecommerce-social-media-b2b-staking-affiliate" class="steemit"><img src="/images/steemit.png"></a>
     </div>
    <!--  <img src="images/slider.jpg" width="100%" alt=""> -->
     <div class="login_form">
     <div class="logind pr-md-5">
    <h2 class="tal">Sign Up</h2>
    <p>Sing up to start your session</p>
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
      <?php echo $this->Form->control('username', ["class" => "form-control input-field valid", "label" => false, "Placeholder" => "Username", "autocomplete" => "off", "id" => "register-username"]); ?>
     </div>
  </div>
   <div class="col-6">
     <div class="form-group">
      <?php echo $this->Form->control('name', ["class" => "form-control input-field valid", "label" => false, "Placeholder" => "Name"]); ?>
     </div>
  </div>
   <div class="col-6">
     <div class="form-group">
      <?php echo $this->Form->control('email', ["class" => "form-control input-field valid", "label" => false, "Placeholder" => "Email", "id" => "register-email"]); ?>
     </div>
  </div>
   <div class="col-6">
     <div class="form-group">
      <?php echo $this->Form->control('phone_number', ["class" => "form-control input-field valid", "label" => false, "Placeholder" => "Phone Number"]); ?>
     </div>
  </div>
   <div class="col-6">
     <div class="form-group">
      <?php echo $this->Form->control('password', ["class" => "form-control valid", "label" => false, "Placeholder" => "Password", "id" => "sign-password"]); ?>
     </div>
  </div>
   <div class="col-6">
     <div class="form-group">
      <?php echo $this->Form->control('referral_code', ["class" => "form-control input-field valid", readonly => "readonly", "label" => false, "Placeholder" => "Referral Code", "value" => isset($refer_code) ? $refer_code : ""]); ?>
     </div>
  </div>
   <div class="col-6">
     <div class="form-group">
      <?php echo $this->Form->control('confirm_password', ["type" => "password", "class" => "form-control valid", "label" => false, "Placeholder" => "Retype Password", "id" => "confirm_password"]); ?>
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
      <input id="login_checkbox" type="checkbox" name="rememberMe"> I agree with the Terms and Conditions.
      <span class="checkmark"></span>
     </div>
    </div>
  </div>
  <div class="form-group pt-3 mb-3">
    <button type="submit" class="btn btn-primary submit-btn btnhover-effect-2" id="user_login">Register</button>
  </div>
  <div class="form-group tac dont-have-ac">Do you already have an account? <a href="/user/login">Sign In</a>
  </div>

  </form>
  </div>
     </div>
  </section>
  </div>
  <!-- End Hero -->
  
          
  
  
  
    <!-- ======= Footer ======= -->
    <footer id="footer">
      <div class="footer-top">
        <div class="container-fluid">
          <div class="row">
  
            <div class="col-lg-3 col-md-6 footer-contact">
              <h3><img src="/images/aussie-logo.png" class="img-fluid flogo" alt=""></h3>
        <ul class="addlist">
        <li><img src="/images/msg.png" alt=""> <a href="mailto:hello@aussiedigital.io">hello@aussiedigital.io</a></li>
        <li><img src="/images/f-map.png" alt=""> Aussie Digital LLC, New Horizon Bulding<br/> <span>Groung Floor, 3.5 Miles Philip S.W Goldson</span> <br/>
             <span>Highway, Belize City, Belize</span></li>
        <li><img src="/images/f-map.png" alt=""> Aussie Digital PTY LTD Australia</li>
        </ul>
          
            </div>
  
            <div class="col-lg-2 col-md-6 col-4 footer-links">
              <h4>Program</h4>
              <ul>
                <li><i class="bx bx-chevron-right"></i> <a href="/staking">Staking</a></li>
                <li><i class="bx bx-chevron-right"></i> <a href="/vesting-distribution">Vesting</a></li>
                <li><i class="bx bx-chevron-right"></i> <a href="/reward-program">Rewards</a></li>
                <li><i class="bx bx-chevron-right"></i> <a href="/burning-program">Refferal</a></li>
                <li><i class="bx bx-chevron-right"></i> <a href="/affiliate">Affiliate</a></li>
              </ul>
            </div>
          
           <div class="col-lg-2 col-md-6 col-4 footer-links">
              <h4>Ecosystem</h4>
              <ul>
                <li><i class="bx bx-chevron-right"></i> <a href="/social-media">Chatezy</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/tradezy-ecommerce">Tradezy</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/tradeo-exchange">Tradedo</a></li>
              </ul>
            </div>
          
            <div class="col-lg-2 col-md-6 col-4 footer-links">
              <h4>Resources</h4>
              <ul>
                <li><i class="bx bx-chevron-right"></i> <a href="/about-us">About Us</a></li>
               <li><i class="bx bx-chevron-right"></i> <a href="/our-story">Our Story</a></li>
               <li><i class="bx bx-chevron-right"></i> <a href="/news">News</a></li>
               <li><i class="bx bx-chevron-right"></i> <a href="/career">Careers</a></li>
               <li><i class="bx bx-chevron-right"></i> <a href="/contact-us">Contact</a></li>
              </ul>
            </div>
  
            <div class="col-lg-3 col-md-6 footer-newsletter">
              <h4>Subscribe</h4>
             
              <form action="" method="post">
                <input type="email" name="email"><input type="submit" value="Subscribe">
              </form>
            <p>Subscribe to our newsletter to receive relivent infromation on the Aussie Digital LLC.</p>
            </div>
  
          </div>
        </div>
      </div>
  
  <div class="footer-bottom">
      <div class="container-fluid py-3">
    <div class="row">
    <div class="col-md-3">
        <div class="copyright_pt">
        <div class="copyright">
          2024 aussiedigital.io All Rights Reserved
        </div>
        </div>
        </div>
          <div class="col-md-9">
        <div class="social-links footer_social">
        <a target="_blank" href="https://www.facebook.com/aussiedigital/" class="facebook"><img src="/images/fa.png"></a>
		<a target="_blank" href="https://twitter.com/aussie_digital" class="twitter"><img src="/images/tw.png"></a>
		<!--<a target="_blank" href="#" class="aro"><img src="/images/aro.png"></a>-->
		<a target="_blank" href="https://www.linkedin.com/company/aussiedigital/" class="linkedin"><img src="/images/in.png"></a>
		<a target="_blank" href="https://www.instagram.com/aussiedigital.io/" class="instagram"><img src="/images/new-instagram.png"></a>
		<a target="_blank" href="https://www.youtube.com/channel/UCGoncZDbjH21YOi4i4YwroA" class="youtube"><img src="/images/youtube.png"></a>
		<a target="_blank" href="https://www.reddit.com/r/AUD_COIN/" class="reddit"><img src="/images/reddit.png"></a>
		<a target="_blank" href="https://steemit.com/marketplace/@aussiedigital25/aussie-digital-exchange-ecommerce-social-media-b2b-staking-affiliate" class="steemit"><img src="/images/steemit.png"></a>
        </div>
      </div>
      </div>
      </div>
    </div>
  </footer><!-- End Footer -->
  
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
    </a>
  
  
  
  
  
      <script src="/js/site/jquery.min.js"></script>
      <script src="/js/site/popper.min.js"></script>
      <script src="/js/site/bootstrap.min.js"></script>
      <script src='https://www.google.com/recaptcha/api.js'></script>
      <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js'></script>
      <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/additional-methods.min.js'></script>
     
  
  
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
  
  
   
  
  (function() {
  let backtotop = select('.back-to-top')
    if (backtotop) {
      const toggleBacktotop = () => {
        if (window.scrollY > 100) {
          backtotop.classList.add('active')
        } else {
          backtotop.classList.remove('active')
        }
      }
      window.addEventListener('load', toggleBacktotop)
      onscroll(document, toggleBacktotop)
    }
  })
  </script>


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
  