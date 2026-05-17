<?php

use Cake\View\Helper\HtmlHelper;
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Aussie Digital::Admin</title>
        <link rel="icon" href="img/favicon.ico" type="image/ico" />
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <?php
        echo $this->Html->css([
            '/bower_components/bootstrap/dist/css/bootstrap.min.css',
            '/bower_components/font-awesome/css/font-awesome.min.css',
            '/bower_components/Ionicons/css/ionicons.min.css',
            'admin/AdminLTE.css',
            '/plugins/iCheck/square/blue.css',
            'https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic',
        ]);

        echo $this->Html->script([
            "/bower_components/jquery/dist/jquery.min.js",
            "/bower_components/bootstrap/dist/js/bootstrap.min.js",
            "/plugins/iCheck/icheck.min.js",
            "https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.js",
        ]);
        ?>
    </head>
    <body class="hold-transition login-page">
        <div class="login-box">
            <div class="login-logo">
                <b>Ausiesdigital</b> User
            </div>
            <!-- /.login-logo -->
            <div class="login-box-body">
                <p class="login-box-msg">Verification Code</p>
                <?php echo $this->Flash->render() ?>
                <?php //echo $this->Form->create('two_factor', ['url' => ['action' => ''], "id" => "two_step"]); ?>
                <form action="" method="post" id="two_step">
                <div class="form-group has-feedback">
                    <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                    <?php echo $this->Form->control('otp', ["class" => "form-control", "label" => false, "Placeholder" => "Otp"]); ?>
                    <input type="hidden" name="user_id" value="<?php echo $this->request->query('index'); ?>">
                </div>
                <button name="submit" type="submit" class="btn btn-primary btn-block btn-flat">Submit</button>
                <?php echo $this->Html->link("Back to Login", "admin/login", ["class" => "btn btn-primary btn-block btn-flat"]); ?>

                </form>
            </div>
            <!-- /.login-box-body -->
        </div>
        <!-- /.login-box -->
        <script>
            $(function () {
                $('input').iCheck({
                    checkboxClass: 'icheckbox_square-blue',
                    radioClass: 'iradio_square-blue',
                    increaseArea: '20%' /* optional */
                });
            });

            $(document).ready(function () {
                $("#two_step").validate({
                    rules: {
                        otp: {
                            required: true,
                        },
                    }
                });
            });
        </script>
    </body>
</html>
