 <!-- ======= Footer ======= -->
  <footer id="footer">
    <div class="footer-top">
      <div class="container-fluid">
        <div class="row">

          <div class="col-lg-3 col-md-6 footer-contact">
            <h3><img src="images/aussie-logo.png" class="img-fluid flogo" alt=""></h3>
			<ul class="addlist">
			<li><img src="images/msg.png" alt=""> <a href="mailto:hello@aussiedigital.io">hello@aussiedigital.io</a></li>
			<li><img src="images/f-map.png" alt=""> Aussie Digital LLC, New Horizon Bulding<br/> <span>Groung Floor, 3.5 Miles Philip S.W Goldson</span> <br/>
           <span>Highway, Belize City, Belize</span></li>
			<li><img src="images/f-map.png" alt=""> Aussie Digital PTY LTD AUStralia</li>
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
              <li><i class="bx bx-chevron-right"></i> <a href="#">About Us</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#">Our Story</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#">News</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#">Careers</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#">Community</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-6 footer-newsletter">
            <h4>Subscribe</h4>
           
            <form action="" method="post">
              <input type="email" name="email"><input type="submit" value="Subscribe">
            </form>
          <p>Subscribe to our newsletter to receive relevent infromation on the Aussie Digital LLC.</p>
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
			<a href="#" class="facebook"><img src="images/fa.png"></a>
			<a href="#" class="twitter"><img src="images/tw.png"></a>
			<a href="#" class="instagram"><img src="images/aro.png"></a>
			<a href="#" class="google-plus"><img src="images/in.png"></a>
			<a href="#" class="linkedin"><img src="images/new-instagram.png"></a>
			<a href="#" class="linkedin"><img src="images/youtube.png"></a>
			<a href="#" class="linkedin"><img src="images/reddit.png"></a>
			<a href="#" class="linkedin"><img src="images/steemit.png"></a>
		  </div>
	  </div>
	  </div>
    </div>
  </div>
</footer><!-- End Footer -->
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>


   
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