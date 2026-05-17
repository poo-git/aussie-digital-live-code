<!--Start Social -->
<div class="footer-wrappers">
         <footer style="background:url(/images/adversizement.png) no-repeat center;background-size: cover;">
            <div class="container">
               <div class="row">
                        <div class="footer-box footer-logoBox itemselfCenter">
                           <div class="footerlogo">
                              <a href="/">
                                 <img src="/images/footer-logo.png" alt="">
                              </a>
                           </div>
                        </div>
                        <div class="footer-box footer-addressBox">
                           <div class="footer-boxInner contact-info-box">
                              <div class="footer-HD">Contact Info</div>
                              <ul class="footer-nav">
                                 <!--<li><a href="javascript:;"><img src="/images/phone.png" alt="">
                                    <span>123 - 456 - 789</span></a>
                                 </li>-->
                                 <li><a href="mailto:hello@aussiedigital.io"><img src="/images/mail.png" alt="">
                                    <span>hello@aussiedigital.io</span></a>
                                 </li>
                                 <li><a href="javascript:;"><img src="/images/location.png" alt="">
                                    <span>Aussie Digital LLC, New Horizon Building, Ground Floor, 3.5 Miles Philip S.W Goldson Highway, Belize City, Belize
<br/> Aussie Digital PTY LTD Australian 

</span></a>
                                 </li>
                              </ul>
                           </div>
                        </div>
                        <div class="footer-box">
                           <div class="footer-boxInner">
                              <div class="footer-HD">Quick Links</div>
                              <ul class="footer-nav">
                                 <!--<li><a href="javascript:;">Token Sale</a></li>-->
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
                           </div>
                        </div>
                        <div class="footer-box footer-aussiedigitalBox">
                           <div class="footer-boxInner">
                              <div class="footer-HD">aussie digital</div>
                              <ul class="footer-nav">
                                <li><a href="/about-us" >About Us</a></li>
                        <li><a href="/tradeo-exchange">Trading Exchange</a></li>
                        <li><a href="/tradezy-ecommerce">E-Commerce</a></li>
                        <li><a href="/reward-program">Rewards Program</a></li>         <li><a href="/#b2b-section">B2B</a></li>
                         <li><a href="/#timeline-section">Timeline</a></li>
                              </ul>
                           </div>
                        </div>
                        <div class="footer-box footer-socialBox">
                           <div class="footer-boxInner">
                              <div class="footer-HD">SOCIAL</div>
                              <ul class="footer-nav social-info-box">
                                 <li><a target="_blank" href="https://www.facebook.com/aussiedigital/"><img src="/images/fb.png" alt="">Facebook</a></li>
                                 <li><a target="_blank" href="https://www.instagram.com/aussiedigital.io/"><img src="/images/insta.png" alt="">Instagram</a></li>
                                 <li><a target="_blank" href="https://www.linkedin.com/company/aussiedigital/"><img src="/images/linked-in.png" alt="">Linked In</a></li>
								 <li><a target="_blank" href="https://twitter.com/aussie_digital"><img src="/images/twitterIcon.png" alt="twitter">Twitter</a></li>
                                 <li><a target="_blank" href="https://www.youtube.com/channel/UCGoncZDbjH21YOi4i4YwroA"><img src="/images/youtube.png" alt="">YouTube</a></li>
								 <li><a target="_blank" href="https://steemit.com/marketplace/@aussiedigital25/aussie-digital-exchange-ecommerce-social-media-b2b-staking-affiliate"><img src="/images/steemit1.png" style="width:33px;" alt="">Steemit</a></li>
								 <li><a target="_blank" href="https://www.reddit.com/r/AUD_COIN/"><img src="/images/reddit-s-icon.png" style="width:33px;" alt="">Reddit</a></li>
								 
                              </ul>
                           </div>
                        </div>
               </div>
            </div>         
         </footer>
         <div class="footer-copyright tac">
            <div class="container">
               <div><?php echo date('Y'); ?> <a href="/">aussiedigital.io</a> All rights reserved</div>
            </div>
         </div>
      </div> 


<?php
echo $this->Html->script([
    "site/jquery.min.js",
    "site/popper.min.js",
    "site/bootstrap.min.js",
    "site/main_new.js",
    "site/aos.js",
    "site/bootstrap.bundle.min.js",
    "site/glightbox.min.js",
    "site/isotope.pkgd.min.js",
    "site/swiper-bundle.min.js"    
]);
?>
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


</body>

</html>
