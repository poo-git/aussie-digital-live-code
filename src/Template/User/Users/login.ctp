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
         
          <!-- <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css" />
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

      <?php
           // echo $this->Html->script([ 
           //  '/webfont/js/bootstrap.min.js',
           //  '/webfont/js/jquery.min.js',
           //  '/webfont/js/popper.min.js',
           // ]);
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
  <div class="loginPage bg_image">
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
   
     <div class="login_form">

      <div id="second_step_login" style="display: none;"  class="login-forms loginPage pr-md-5">
                      <h2 class="section-HD tal">2FA Verification</h2>
                        <p>Please enter your 6-digit verification code below</p>
                        <?php echo $this->Form->create('second_step_login', ['url' => "user/login_second_step_verification", "id" => "secondStepLoginForm"]); ?>
                        <div class="form-group clearfix">
                            <div class="half mobile-half pull-left" style="width: 100%;">
                                <div class="relative input-loader-box clearfix">
                                    <?php echo $this->Form->control('login_verification_code', ["class" => "form-control", "label" => false, "id" => "login_verification_code", "Placeholder" => "verification Code"]); ?>
                                </div>
                                <label id="second_step_error" class="error"></label>
                            </div>
                            <?php echo $this->Form->control("user_id", ["type" => "hidden", "id" => "user_id"]); ?>

                        </div>
                        <div class="form-group clearfix">
                            <div class="submit-btn relative">
                                <input type="submit" value="Verify" class = "btn btn-primary submit-btn btnhover-effect-2" id="second_login_submit">
                                <div class="loader"><img id="login_verify_loader" src="/images/loader.gif" alt="loder" style="display: none;"></div>
                            </div>
                        </div><!--Sign In with Market Place-->
                        </form>
                      </div>
      
     <div class="logind pr-md-5">
    <h2 class="tal">Log In</h2>
    <p>Enter your login ID and Password</p>
    <?php echo $this->Form->create('login', ['url' => 'user/login', "id" => "login-form"]); ?>
  <div class="form-group">
  <?php echo $this->Form->control('username', ["class" => "form-control input-field valid", "label" => false, "value" => isset($_COOKIE['username']) ? $_COOKIE['username'] : '', "Placeholder" => "Username"]); ?>
  </div>
  <div class="form-group">
    <?php echo $this->Form->control('password', ["type" => "password", "class" => "form-control valid", "label" => false, "value" => isset($_COOKIE['password']) ? $_COOKIE['password'] : '', "Placeholder" => "Password"]); ?>
  </div>
  <div class="form-group">
      <?= $this->Recaptcha->display(); ?>
      <label class="error-message error" style="display: none"></label>
  </div>
  <div class="form-group flexBox">
    <div class="flexBox spacebetween fullWidth">
     <div class="rm">
  
      <input id="login_checkbox" type="checkbox" name="rememberMe"> Remember Me
      <span class="checkmark"></span>
  
       <!--  <input type="checkbox" name="rememberMe" > --> 
     </div>
     <div class="fp">
      <a href="/user/forget-password">Forgot Password</a>
     </div>
    </div>
  </div>
  <div class="form-group pt-3 mb-3">
    <button type="submit" class="btn btn-primary submit-btn btnhover-effect-2" id="user_login">Sign In</button>
  </div>
  <div class="form-group tac dont-have-ac">Don’t have an Account ? <a href="/user/register">Sign Up</a>
  </div>
  
  <div class="form-group tac dont-have-ac">Want to login with tradedo ? <a href="/user/login?type=tradedo">Click Here</a></div>
  
  <div class="form-group tac dont-have-ac">Want to login with chatezy ? <a href="/user/login?type=chatezy">Click Here</a></div>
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

        $("#secondStepLoginForm").validate({
            rules: {
                login_verification_code: {
                    required: true,
                }
            },
            submitHandler: function(form) {
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        $("#second_step_error").html('').hide();
                        // $('#login_verify_loader').show();
                        $("#second_login_submit").val("loading...");
                        $("#second_login_submit").attr("disabled", true);
                    },
                    success: function(response) {
                        $('#login_verify_loader').hide();
                        if (response.status) {
                            window.location.href = "<?php echo $this->Url->build('/user'); ?>"
                        } else {
                            $("#second_step_error").html("Invalid code").show();
                        }
                        $("#second_login_submit").val("Verify");
                        $("#second_login_submit").attr("disabled", false);
                    }
                });
            }
        });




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
                            $(".login-leftBox").hide();
                            $("#second_step_login").show();
                            $("#user_id").val(response.user_id);
                            if (rememberMe) {
                                setCookie('username', username, 7);
                                setCookie('password', password, 7);
                            } else {
                                delete_cookie('username');
                                delete_cookie('password');
                            }

                             // window.location.href = "<?php //echo $this->Url->build('/user/register-second-verification'); ?>"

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
  