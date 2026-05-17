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

<main id="main">
 <section class="aussie-inner tradezy-ecommerce">
         <div class="top_bg_color tradezyEcommerce-topBanner ptb-100">
            <div class="container">
               <div class="row">
                  <div class="col-md-6 flexBox itemselfCenter pr-lg-5">
              <div class="trading-images">
                     <h2 class="section-HD white-text">tradezy ecommerce</h2>
                     <div class="content-box white-text">
                        <p>As a trusted e-commerce platform, Tradezy empowers business owners to set up shop online and accept fiat and cryptocurrencies. Additionally, the platform offers a suite of tools to boost business growth online.</p>
                  <div class="knowmore-btn ecosystem-btn" style="text-align:center;">
                      <a href="https://tradezy.io/" target="_blank" class="btn btn-primary btn-custom">EXPLORE MORE</a> 
                        </div>
                     </div>
                  </div>
                  </div>
                  <div class="col-md-6 flexBox itemselfCenter">
                     <div><img src="images/tradezy-ecommerce-topbanner-image.png" alt=""></div>
                  </div>
               </div>
            </div>
         </div>
         <div class="ptb-100">
            <div class="container">
               <div class="row">
                  <div class="col-lg-6 flexBox itemselfCenter order-lg-2">
                     <h2 class="section-HD tal">Making Shopping Eazy</h2>
                     <div class="pr-md-3">
                        <div class="content-box">
                           <p>Tradezy is an eBay-inspired and an Amazon-styled ecommerce platform that will transform the way buyers and sellers interact and transact. This ecommerce platform is specifically designed for small business owners to take their retail shop online in no time and at low costs. The platform is fully loaded with many features, including SEO.</p>
                           <p>For both buyers and shoppers, Tradezy brings amazing reward programs that will improve the experience of shopping and selling. The platform will make selling wholesale products cost-effective, search engine smart, and user friendly. All in all, this new-age ecommerce platform, with all its bells and whistles, will make the process of buying and selling streamlined, fast, and easy.</p>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="about-imageBox rgt-lightblue-border pr-lg-5 mt-lg-0 mt-4">
                        <img src="images/eazy-shopping-image.png" alt="">
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="lightblue-bg2 mt-3 ptb-100 tac">
            <div class="container">
               <div class="row">
                  <div class="col-12">
                     <h2 class="section-HD">Redefining selling and shopping</h2>
                     <div class="content-box pd-md-5">
                        <p class="text-center">For shoppers and small businesses alike, Tradezy helps them redefine the way they shop and sell stuff online. Besides, the ecommerce platform brings not just an Amazon-like store builder pack but even a range of digital marketing tools along with a B2B trading ecosystem.</p>
                        <p class="text-center">The platform has the most robust processes to help minimize the costs for both retailers and shoppers. Eventually, to help make the buying and shopping experiences fun, both shoppers and merchants receive amazing rewards.</p>
                        <div class="tac mt-xl-5 mt-3">
                  <img src="images/tradezy-ecommerce-image-2.png" alt="">
                  </div>
                     </div>
                  </div>
               </div>               
            </div>
         </div>
       
 </section>
 <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container">
        <div class="section-title">
          <h2><span>Get in Touch</span> To Find Out More</h2>
        </div>

        <div class="row">

          <div class="col-lg-12">
            <form action="forms/contact.php" method="post" role="form" class="email-form">
              <div class="row">
                <div class="col form-group">
            <label class="white" for="label">Name</label>
                  <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required>
                </div>
                <div class="col form-group">
            <label class="white" for="label">Email</label>
                  <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required>
                </div>
              </div>
           <label class="white" for="label">Let's Discuss</label>
              <div class="form-group checkbb">
                <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
            <div><p class="formcheck"><input type="checkbox"></p> As part of our terms of use, you acknowledge you will receive occasional updates via email relating to your activity or requests. For further details read our terms and privacy policy.</div>
              </div>
              <div class="my-3">
                <div class="loading">Loading</div>
                <div class="error-message"></div>
                <div class="sent-message">Your message has been sent. Thank you!</div>
              </div>
              <div class="float-end"><button type="submit">Submit</button></div>
            </form>
          </div>

        </div>

      </div>
    </section><!-- End Contact Section -->
</main>