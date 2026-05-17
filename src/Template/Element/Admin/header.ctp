<?php
use Cake\View\Helper\HtmlHelper;
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Aussie Digital:: Admin</title>
        <link rel="icon" href="/images/favicon.ico" type="image/ico" />
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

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
            '/plugins/iCheck/square/blue.css',
            'admin/AdminLTE.css',
            'admin/_all-skins.css',
            'user/custom.css',
            'https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic',
        ]);

        echo $this->Html->script([
            "/bower_components/jquery/dist/jquery.min.js",
            "/bower_components/jquery-ui/jquery-ui.min.js",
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
            "/bower_components/ckeditor/ckeditor.js",
            "/plugins/iCheck/icheck.min.js",
            "admin/adminlte.js",
            "admin/bootbox.min.js",
            "admin/jquery.validate.js",
          //  "https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.js",
            "https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/additional-methods.js",
             "/bower_components/chart.js/dist/Chart.min.js",
             "admin/chart.utils.js"
        ]);
        ?>
    </head>
    <body class="hold-transition skin-blue sidebar-mini">
        <div class="wrapper">

            <header class="main-header">
                <!-- Logo -->
                <a href="/admin" class="logo">
                    <!-- mini logo for sidebar mini 50x50 pixels -->
                    <span class="logo-mini"><b>A</b></span>
                    <!-- logo for regular state and mobile devices -->
                    <span class="logo-lg"><img height="45px" width="190px" src="/images/logo.png" alt="logo" /></span>
                </a>
                <!-- Header Navbar: style can be found in header.less -->
                <nav class="navbar navbar-static-top">
                    <!-- Sidebar toggle button-->
                    <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                        <span class="sr-only">Toggle navigation</span>
                    </a>
                    <!-- <button class="btn btn-success pull-right">
                        Export Referrals
                    </button> -->
                    <div class="navbar-custom-menu">
                        <?php
                        if($user = $this->User->getUserById($Auth['id'])){ ?>
                        <ul class="nav navbar-nav">
                            <li class="dropdown user user-menu">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    <img src="/img/admin/user.jpg" class="user-image" alt="User Image">
                                    <span class="hidden-xs"><?php echo $user->name; ?></span>
                                </a>
                                <ul class="dropdown-menu">
                                    <!-- User image -->
                                    <li class="user-header">
                                        <!--<img src="/img/admin/user.jpg" class="img-circle" alt="User Image">-->

                                        <p>
                                            <?php echo $user->name; ?>
                                        </p>
                                    </li>
                                    <!-- Menu Footer-->
                                    <li class="user-footer">
                                        <div class="pull-left">
                                            <?php
                                            echo $this->Html->link(
                                                    'Change Password', '/admin/change-password', ['class' => 'btn btn-default btn-flat']
                                            );
                                            ?>
                                        </div>
                                        <div class="pull-right">
                                            <?php
                                            echo $this->Html->link(
                                                    'Sign out', '/admin/logout', ['class' => 'btn btn-default btn-flat']
                                            );
                                            ?>
                                        </div>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                        <?php } ?>
                    </div>
                </nav>
            </header>
