<div class="midsection">
         <div class="inner-topBanner tac">
            <img src="images/news-topBanner.png" alt="">
            <div class="topBanner-contBox">
               <div class="container">
                  <h1 class="page-HD">news</h1>
                  <div class="content-box white-text">
                     <p>This page features press releases, product launches, and the latest news about the crypto-verse <br> that will reimagine individuals, businesses, and the world at large.</p>
                  </div>
               </div>
            </div>
         </div>
         <div class="newsList-wrappers ptb-100">
            <div class="container">
               <div class="row">
                  <?php
                    if ($news) {
                        foreach ($news as $new) {

                            ?>
                  <div class="col-lg-4 col-sm-6">
                     <div class="card">
                        <img class="card-img-top" src="<?php echo "/uploads/news/" . $new->image; ?>" alt="<?php echo $new->image_alt_tag; ?>" />
                        <div class="card-body">
                              <h5 class="card-title"><?php echo $new->title; ?></h5>
                           <p class="card-text"><?php

                                    $description = strlen($new->description) > 300 ? substr($new->description, 0, 506) . " " : $new->description;
                                    if(!empty($new->short_description))
                                        $description = strlen($new->short_description) > 300 ? substr($new->short_description, 0, 506) . " " : $new->short_description;

                                    echo $description;
                                    ?></p>
                           <a class="news-readmore" href="<?php echo "news-detail/" . $new->slug; ?>">Read More ..</a>
                        </div>
                        <div class="card-footer">
                           <div class="cf-inner flexBox justify-content-between">
                              <div class="newspost-by">By John Deo</div>
                              <div class="newspost-date"><?php echo date("d M Y", strtotime($new->created)); ?></div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <?php
                        }
                    }
                    ?>
                  </div>
               <!-- Pagination -->
               <div class="row">
                  <div class="col-12">
                     <div class="news-pagination mt-3">
                        <nav aria-label="...">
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
                     </div>
                  </div>
               </div>
            </div>
         </div>         
      </div>