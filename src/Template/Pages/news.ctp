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
               <a href="<?php echo "news-detail/" . $new->slug; ?>">
               <div class="newsimg">
                  <img src="<?php echo "/uploads/news/" . $new->image; ?>" alt="<?php echo $new->image_alt_tag; ?>">
               </div>
			   <div class="news-text">
               <p>
                  <?php

                     $description = strlen($new->description) > 300 ? substr($new->description, 0, 506) . " " : $new->description;
                     if(!empty($new->short_description))
                         $description = strlen($new->short_description) > 300 ? substr($new->short_description, 0, 506) . " " : $new->short_description;

                     echo $description;
                  ?>
               </p>
			   </div>
               </a>
            </div>
         </div>

      <?php } } ?>
</div>
<div class="row">
     <div class="news_pagination news-pagination">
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

</main>