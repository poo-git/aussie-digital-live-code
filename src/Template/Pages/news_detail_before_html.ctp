<div class="affiliatesCon paddTop60 paddBot60 ohCon">
    <div class="container">
        <div class="mainHd" style="text-align: center;padding-top:0px;">News Detail</div>
        <div class="news-detail clearfix">
            <div class="news_heading"><b><?php echo $news->title; ?></b></div><br>
            <div class="news-detail-img clearfix"><img src="<?php echo "/uploads/news/".$news->image; ?>" alt="<?php echo $alt_tag; ?>" /></div><br>
            <div class="news_date_description"><?php echo date("d M Y", strtotime($news->created)); ?></div>
            <div class="news-para">
                <?php echo $news->description; ?>
            </div>
        </div>
    </div>
</div>