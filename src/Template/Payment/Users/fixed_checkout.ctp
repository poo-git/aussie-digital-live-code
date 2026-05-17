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
                <p class="login-box-msg">Payment</p>
                <?php echo $this->Flash->render() ?>
                <?php //echo $this->Form->create('two_factor', ['url' => ['action' => ''], "id" => "two_step"]); ?>
                <form action="/payment/checkout" method="post" >
                <div class="form-group has-feedback">
                  Total tokens in your wallet is : <?php echo $airdrop_tokens; ?>
                </div>
                <div class="form-group has-feedback">
                  Number of tokens you need to pay  : <?php echo $deduct_token; ?>
                </div>
                    <input type="hidden" name="total_token" value="<?php echo $airdrop_tokens; ?>">
                    <input type="hidden" name="deduct_token" value="<?php echo $deduct_token; ?>">
                    <input type="hidden" name="id" value="<?php echo $hidden_id; ?>">
                    <input type="hidden" name="domain" value="<?php echo $domain; ?>">
                    <input type="hidden" name="marketplace_user_id" value="<?php echo $marketplace_user_id; ?>">
                <button name="submit" type="submit" class="btn btn-primary btn-block btn-flat">Pay</button>
                <!-- <a href = "<?php //echo str_replace("/process","",$domain)."?type=failed&user_id=".$marketplace_user_id; ?>"><button class="btn btn-primary btn-block btn-flat">Cancel</button></a> -->

                <button name="submit" type="submit" value = "cancel" class="btn btn-primary btn-block btn-flat">Cancel</button>


                </form>
            </div>
            <!-- /.login-box-body -->
        </div>
        <!-- /.login-box -->

    </body>
</html>
