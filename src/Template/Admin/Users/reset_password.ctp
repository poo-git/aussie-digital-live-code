<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Ausiesdigital::User</title>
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
                <b>Aussie Digital</b> admin
            </div>
            <!-- /.login-logo -->
            <div class="login-box-body">
                <p class="login-box-msg">Reset Password</p>
                <?php echo $this->Flash->render() ?>
                <?php echo $this->Form->create('reset_password', ['url' => ['action' => 'reset_password'], "id" => "reset_password"]); ?>
                <?php
                echo $this->Form->control('token', ["type" => "hidden", "value"=> $token]);
                ?>

                <div class="form-group has-feedback">
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                    <?php echo $this->Form->control('new_password', ["type" => "password", "class" => "form-control", "label" => false, "Placeholder" => "New Password", "id" => "new_password"]); ?>
                </div>
                <div class="form-group has-feedback">
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                    <?php echo $this->Form->control('confirm_password', ["type" => "password", "class" => "form-control", "label" => false, "Placeholder" => "Confirm Password", "id" => "confirm_password"]); ?>
                </div>
                <?php
                echo $this->Form->submit("Reset", ["class" => "btn btn-primary btn-block btn-flat"]);
                ?>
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
                $("#reset_password").validate({
                    rules: {
                        new_password: {
                            required: true,
                        },
                        confirm_password: {
                            required: true,
                            equalTo: "#new_password"
                        },
                    }
                });
            });
        </script>
    </body>
</html>
