<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Ausiesdigital:: Reset Password</title>
        <link rel="icon" href="img/favicon.ico" type="image/ico" />
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <?php
        echo $this->Html->css([
            '/bower_components/bootstrap/dist/css/bootstrap.min.css',
            '/bower_components/font-awesome/css/font-awesome.min.css',
            '/bower_components/Ionicons/css/ionicons.min.css',
            'admin/AdminLTE.css',
            'https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic',
        ]);

        echo $this->Html->script([
            "/bower_components/jquery/dist/jquery.min.js",
            "/bower_components/bootstrap/dist/js/bootstrap.min.js",
        ]);
        ?>
    </head>
    <body class="hold-transition login-page">
        <div class="login-box">
            <div class="login-logo">
                <b>Aussie Digital</b> User
            </div>
            <!-- /.login-logo -->
            <div class="login-box-body">
                Congratulations. Your password has been reset sucessfully.
                <a href="/user/login">Login</a>
            </div>
            <!-- /.login-box-body -->
        </div>
        <!-- /.login-box -->
    </body>
</html>
