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
            <img src="/images/logo.png"><br>
                <b>Aussie Digital</b> Admin
            </div>
            <!-- /.login-logo -->
            <div class="login-box-body">
                <p class="login-box-msg">Sign in to start your session</p>
                <?php echo $this->Flash->render() ?>
                <?php echo $this->Form->create('login', ['url' => ['action' => 'login'], "id" => "login-form"]); ?>
                <div class="form-group has-feedback">
                    <span class="glyphicon glyphicon-user form-control-feedback"></span>
                    <?php echo $this->Form->control('username', ["class" => "form-control", "label" => false, "value" => $rememberMe['username'], "Placeholder" => "Username"]); ?>

                </div>
                <div class="form-group has-feedback">
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                    <?php echo $this->Form->control('password', ["type" => "password", "class" => "form-control", "label" => false, "value" => $rememberMe['password'], "Placeholder" => "Password"]); ?>

                </div>
                <div class="form-control-feedback">
                        <div class="col-xs-8">
                            <div class="checkbox icheck">
                                <label>
                                    <input type="checkbox" name="rememberMe" <?php echo!empty($rememberMe['username']) ? 'checked' : ''; ?>> Remember Me
                                </label>
                            </div>
                        </div>
                        <div class="col-xs-4">
                            <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
                        </div>
                </div>
                </form>
                <?php echo $this->Html->link("I forgot my password", "admin/forget-password"); ?>
                <br>

            </div>
        </div>

        <script>
            $(function () {
                $('input').iCheck({
                    checkboxClass: 'icheckbox_square-blue',
                    radioClass: 'iradio_square-blue',
                    increaseArea: '20%' /* optional */
                });
            });

            $(document).ready(function () {
                $("#login-form").validate({
                    rules: {
                        username: {
                            required: true,
                        },
                        password: {
                            required: true,
                        },
                    }
                });
            });
        </script>
    </body>
</html>
