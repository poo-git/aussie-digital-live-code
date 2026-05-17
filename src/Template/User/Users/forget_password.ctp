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
              <li><i class="bx bx-chevron-right"></i> <a href="/staking">Staking</a></li>
                <li><i class="bx bx-chevron-right"></i> <a href="/vesting-distribution">Vesting</a></li>
                <li><i class="bx bx-chevron-right"></i> <a href="/reward-program">Rewards</a></li>
                <li><i class="bx bx-chevron-right"></i> <a href="/burning-program">Refferal</a></li>
                <li><i class="bx bx-chevron-right"></i> <a href="/affiliate">Affiliate</a></li>
            </ul>
          </li>
          <li><a href="/news" class="">News</a></li>
          <li><a href="/app" class="">App</a></li>
          <li class="dropdownWrap drop-click dropdownClickCaretICO active drop-men">
          <a href="javascript:void(0)" class="dropdownClick">Ecosystem</a> <span class="drop-icon"><i class="bi bi-chevron-down"></i></span>
            <ul class="subNav">
              <li><i class="bx bx-chevron-right"></i> <a href="/social-media">Chatezy</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/tradezy-ecommerce">Tradezy</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/tradeo-exchange">Tradedo</a></li>
            </ul>
          </li>
          <li class="dropdownWrap drop-click dropdownClickCaretICO active drop-men">
          <a href="javascript:void(0)" class="dropdownClick">Resources</a> <span class="drop-icon"><i class="bi bi-chevron-down"></i></span>
          <ul class="subNav">
            <li><i class="bx bx-chevron-right"></i> <a href="/about-us">About Us</a></li>
		   <li><i class="bx bx-chevron-right"></i> <a href="/our-story">Our Story</a></li>
		   <li><i class="bx bx-chevron-right"></i> <a href="/news">News</a></li>
		   <li><i class="bx bx-chevron-right"></i> <a href="/career">Careers</a></li>
		   <li><i class="bx bx-chevron-right"></i> <a href="/contact-us">Contact</a></li>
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
  <div class="loginPage forgotP">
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
     <div class="logind pr-md-5">
    <h2 class="tal">Forgot Password</h2>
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
  
            <div class="col-lg-2 col-md-6 footer-links">
              <h4>Program</h4>
              <ul>
                <li><i class="bx bx-chevron-right"></i> <a href="/staking">Staking</a></li>
                <li><i class="bx bx-chevron-right"></i> <a href="/vesting-distribution">Vesting</a></li>
                <li><i class="bx bx-chevron-right"></i> <a href="/reward-program">Rewards</a></li>
                <li><i class="bx bx-chevron-right"></i> <a href="/burning-program">Refferal</a></li>
                <li><i class="bx bx-chevron-right"></i> <a href="/affiliate">Affiliate</a></li>
              </ul>
            </div>
          
           <div class="col-lg-2 col-md-6 footer-links">
              <h4>Ecosystem</h4>
              <ul>
              <li><i class="bx bx-chevron-right"></i> <a href="/social-media">Chatezy</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/tradezy-ecommerce">Tradezy</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="/tradeo-exchange">Tradedo</a></li>
              </ul>
            </div>
          
            <div class="col-lg-2 col-md-6 footer-links">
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
      <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js'></script>
      <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/additional-methods.min.js'></script>

      <script>
    function myFunction(x) {
      // x.classList.toggle("chang");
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
  