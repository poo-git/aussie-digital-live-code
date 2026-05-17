<?php

use Cake\View\Helper\HtmlHelper;
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Aussie Digital</title>
        <link rel="icon" href="/images/favicon.ico" type="image/ico" />
        <link rel="canonical" href="https://aussiedigital.io"/>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
<!--         <meta property="og:title" content="Join the best company in the world!" />
        <meta property="og:url" content="http://www.sharethis.com" />
        <meta property="og:image" content="http://sharethis.com/images/logo.jpg" />
        <meta property="og:description" content="ShareThis is its people. It's imperative that we hire smart,innovative people who can work intelligently as we continue to disrupt the very category we created. Come join us!" />
        <meta property="og:site_name" content="ShareThis" />
        <meta property="og:image:width"   content="600" />
        <meta property="og:image:height"  content="400" /> -->

        <?php
        echo $this->Html->css([
            '/bower_components/bootstrap/dist/css/bootstrap.min.css',
            '/bower_components/font-awesome/css/font-awesome.min.css',
            '/bower_components/Ionicons/css/ionicons.min.css',
            '/bower_components/morris.js/morris.css',
            '/bower_components/jvectormap/jquery-jvectormap.css',
            '/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css',
            '/bower_components/bootstrap-daterangepicker/daterangepicker.css',
            '/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css',
            '/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css',
            'admin/AdminLTE_User.css',
            'admin/_all-skins_user.css',
            'https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic',
            'user/custom.css',
            'user/jquery.countdown.css',
            '/webfont/cryptocoins.css',
            '/webfont/cryptocoins-colors.css'
        ]);

        echo $this->Html->script([
            "/bower_components/jquery/dist/jquery.min.js",
//            "user/juery.min.js",
            "user/jquery.countdown.js",
            "user/script.js",
            "/bower_components/jquery-ui/jquery-ui.min.js",
            "/bower_components/popper.js/dist/umd/popper.min.js",
            "/bower_components/bootstrap/dist/js/bootstrap.min.js",
            "/bower_components/raphael/raphael.min.js",
            "/bower_components/morris.js/morris.min.js",
            "/bower_components/jquery-sparkline/dist/jquery.sparkline.min.js",
            "/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js",
            "/plugins/jvectormap/jquery-jvectormap-world-mill-en.js",
            "/bower_components/jquery-knob/dist/jquery.knob.min.js",
            "/bower_components/moment/min/moment.min.js",
            "/bower_components/bootstrap-daterangepicker/daterangepicker.js",
            "/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js",
            "/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js",
            "/bower_components/jquery-slimscroll/jquery.slimscroll.min.js",
            "/bower_components/fastclick/lib/fastclick.js",
            "/bower_components/datatables.net/js/jquery.dataTables.min.js",
            "/bower_components/datatables.net/js/dataTables.bootstrap4.min.js",
            "admin/adminlte.js",
            "admin/bootbox.min.js",
            "https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.js",
            "user/clipboard.js",
            "user/custom.js",
            "user/jquery.cropit.js",
            
        ]);
        ?>
       <!--  <script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=5dd23544a80e0e001258d6aa&product=image-share-buttons&cms=website' async='async'></script> -->
       <!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/65d498d98d261e1b5f62b5a6/1hq106uq1';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
    </head>
    <body class="hold-transition skin-blue sidebar-mini">
        <div class="wrapper">
            <header class="main-header">
                <!-- Logo -->
                <a href="/" class="logo">
                    <!-- mini logo for sidebar mini 50x50 pixels -->
                    <?php
                    if ($user = $this->User->getUserById($Auth['id'])) {
                        ?>
                        <span class="logo-mini"><img src="/images/admin-logo.png" alt="logo" /></span>
                        <!-- logo for regular state and mobile devices -->
                        <span class="logo-lg"><img height="45px" width="190px" src="/images/admin-logo.png" alt="logo" /></span>
                    <?php }
                    ?>
                </a>
                <!-- Header Navbar: style can be found in header.less -->
                <nav class="navbar navbar-static-top">
                    <!-- Sidebar toggle button-->
                    <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button" style="visibility: hidden">
                        <span class="sr-only">Toggle navigation</span>
                    </a>

                    <div class="navbar-custom-menu">
                        <?php if ($user = $this->User->getUserById($Auth['id'])) { ?>
                            <ul class="nav navbar-nav">
                                <li class="dropdown user user-menu">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                        <?php
                                        if($user->image) {
                                            echo $this->Html->image("/uploads/user/$user->image", ['alt' => 'userpic', "class" => "user-image"]);
                                        } else {
                                        echo $this->Html->image("/img/user.png", ['alt' => 'userpic', "class" => "user-image"]);
                                        }
                                        ?>
                                        <span class="hidden-xs"><?php echo ucfirst($user->name); ?></span>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <!-- User image -->
                                        <li class="user-header">
                                            <!--<img src="/img/admin/user.jpg" class="img-circle" alt="User Image">-->

                                            <p>
                                                <?php echo ucfirst($user->username); ?>
                                                <a href="/user/profile"><i class="fa fa-edit"></i></a>
                                            </p>
                                        </li>
                                        <!-- Menu Footer-->
                                        <li class="user-footer">
                                            <div class="pull-left">
                                                <?php
                                                echo $this->Html->link(
                                                        'Change Password', '/user/change-password', ['class' => 'btn btn-default btn-flat']
                                                );
                                                ?>
                                            </div>
                                            <div class="pull-right">
                                                <?php
                                                echo $this->Html->link(
                                                        'Sign out', '/user/logout', ['class' => 'btn btn-default btn-flat']
                                                );
                                                ?>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                            <?php } ?>
                        </ul>
                        <?php
                    if ($user = $this->User->getUserById($Auth['id'])) {
                        ?>
						<div class="AUD_Rate">
                        <span class="logo-mini">Today AUD Price:</span>
                        <!-- logo for regular state and mobile devices -->
                        <span class="logo-lg"><?php echo $Auth['aud_rate']; ?></span>
						</div>
                    <?php }
                    ?>
                    </div>
                </nav>
            </header>
