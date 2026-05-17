<main id="main">
 <section class="aussie-inner tradedo-exchange">
  
         <div class="inner-topBanner">
            <img src="images/news-banner.png" alt="">
            <div class="container">
         <div class="page-HD text-center">
               <h1>AUSSIE DIGITAL NEWS</h1>
            <p>This page features press releases, product launches, and the latest news about the crypto-verse that will reimagine individuals, businesses, and the world at large.</p>
            </div>
            </div>
         </div>
   <div class="news_section_page mt-5">
   <div class="container">
   <div class="row">
      <?php
            
         if ($news) {
            foreach ($news as $new) { 
      ?>

         <div class="col-md-4">
            <div class="news-items">
               <a href="/news-detail">
               <div class="newsimg">
                  <img src="<?php echo "/uploads/news/" . $new->image; ?>" alt="<?php echo $new->image_alt_tag; ?>">
               </div>
               <p>
                  <?php

                     $description = strlen($new->description) > 300 ? substr($new->description, 0, 506) . " " : $new->description;
                     if(!empty($new->short_description))
                         $description = strlen($new->short_description) > 300 ? substr($new->short_description, 0, 506) . " " : $new->short_description;

                     echo $description;
                  ?>
               </p>
               </a>
            </div>
         </div>

      <?php } } ?>

     <div class="news_pagination">
      <nav aria-label="Page navigation example">
        <ul class="pagination">
         

         <?php
                    $this->Paginator->options(array('url' => array('controller' => 'Pages', 'action' => 'news')));
                    // the 'first' page button
                    $paginator = $this->Paginator;
                    echo $paginator->first("First");

                    if ($paginator->hasPrev()) {
                        echo $paginator->prev("Prev");
                    }

                    // the 'number' page buttons
                    echo $paginator->numbers(array('modulus' => 2));

                    // for the 'next' button
                    if ($paginator->hasNext()) {
                        echo $paginator->next("Next");
                    }

                    // the 'last' page button
                    echo $paginator->last("Last");
                    ?>

        </ul>
      </nav>
      <div>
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