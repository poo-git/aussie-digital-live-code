
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Marketing Tools
        </h1>

    </section>

    <!-- Main content -->
    <section class="content">
        <!-- Small boxes (Stat box) -->

        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <?php
                    // $url1 =  urlencode('http://snifx.io/backend/public/assets/images/logo.png');
                    $url1 =  urlencode('http://'.$_SERVER['HTTP_HOST'].'/images/banner_4.png');
                    $url2 =  urlencode('http://'.$_SERVER['HTTP_HOST'].'/images/banner_5.png');
                    $url3 =  urlencode('http://'.$_SERVER['HTTP_HOST'].'/images/banner_6.png');

                    // $url2 =  urlencode('http://snifx.io/backend/public/assets/images/logo.png');
                    // $url3 =  urlencode('http://snifx.io/backend/public/assets/images/logo.png');
                    // $url4 =  urlencode('http://snifx.io/backend/public/assets/images/logo.png');
                    ?>
                    <span>Aussie Digital provides marketing tools to make it easy for you to promote and earn.
           Copy any banner to your social channel or email to a friend and start earning today.
           New banners will be added at regular intervals to keep up with what's going on with our latest promotions</span><br>

                    <div style="text-align: center;margin: 30px 0;">
                        <img src="/images/banner_4.png">
                    </div>
                    <span class="ban-share-icon">
                        <div class="sharethis-inline-share-buttons" data-url="<?php echo $this->Url->build('/images/banner_4.png', true);?>"></div>
                        <!--                    <a href = "http://www.facebook.com/sharer.php?u=--><?php //echo $url1; ?><!--" target="_blank" title="Click to share"><img src="/images/fb.png"></a>-->
                        <!--                    <a href = "https://plus.google.com/share?url=--><?php //echo $url1; ?><!--" target="_blank" title="Click to share"><img src="/images/gp.png"></a>-->
                        <!--                    <a href = "http://twitter.com/share?text=check&url=--><?php //echo $url1; ?><!--" target="_blank" title="Click to share"><img src="/images/twitt.png"></a>-->
                        <!--                    <a href = "mailto:?subject=shared&body=Check out this http://--><?php //echo $_SERVER['HTTP_HOST']; ?><!--/images/banner_4.png" target="_blank" title="Click to share"><img src="/images/mail.png"></a>-->
                    </span>
                    <br>
                    <div style="text-align: center;margin: 30px 0;">
                        <img src="/images/banner_5.png">
                    </div>
                    <span class="ban-share-icon">
                        <div class="sharethis-inline-share-buttons" data-url="<?php echo $this->Url->build('/images/banner_5.png', true);?>"></div>
                        <!--                    <a href = "http://www.facebook.com/sharer.php?u=--><?php //echo $url2; ?><!--" target="_blank" title="Click to share"><img src="/images/fb.png"></a>-->
                        <!--                    <a href = "https://plus.google.com/share?url=--><?php //echo $url2; ?><!--" target="_blank" title="Click to share"><img src="/images/gp.png"></a>-->
                        <!--                    <a href = "http://twitter.com/share?text=check&url=--><?php //echo $url2; ?><!--" target="_blank" title="Click to share"><img src="/images/twitt.png"></a>-->
                        <!--                    <a href = "mailto:?subject=shared&body=Check out this http://--><?php //echo $_SERVER['HTTP_HOST']; ?><!--/images/banner_5.png" target="_blank" title="Click to share"><img src="/images/mail.png"></a>-->
                    </span>
                    <br>
                    <div style="text-align: center;margin: 30px 0;">
                        <img src="/images/banner_6.png">
                    </div>
                    <span class="ban-share-icon">

<!--                    <a href = "http://www.facebook.com/sharer.php?u=--><?php //echo $url3; ?><!--" target="_blank" title="Click to share"><img src="/images/fb.png"></a>-->
                        <!--                    <a href = "https://plus.google.com/share?url=--><?php //echo $url3; ?><!--" target="_blank" title="Click to share"><img src="/images/gp.png"></a>-->
                        <!--                    <a href = "http://twitter.com/share?text=check&url=--><?php //echo $url3; ?><!--" target="_blank" title="Click to share"><img src="/images/twitt.png"></a>-->
                        <!--                    <a href = "mailto:?subject=shared&body=Check out this http://--><?php //echo $_SERVER['HTTP_HOST']; ?><!--/images/banner_6.png"><img src="/images/mail.png"></a>-->
                    <div class="sharethis-inline-share-buttons" data-url="<?php echo $this->Url->build('/images/banner_6.png', true);?>"></div>


                    </span>
                </div>
                <!-- /.box -->
            </div>
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
