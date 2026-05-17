<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            My wallet
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="/admin"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">My wallet</li>
        </ol>
    </section>
    <section class="content">
        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">Wallet</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body" style="min-height: 500px;">
                <div class="row">
                    <div class="col-sm-4"></div>
                    <div class="col-sm-4" >
                        <form method="POST" action="" id="verify_wallet_recaptcha">
                            <?= $this->Recaptcha->display(); ?>
                            <br>
                            <input style="text-align: center;margin: auto;" class="btn btn-success" type="submit" value="Submit">
                        </form>
                    </div>
                    <div class="col-sm-4"></div>
                </div>
            </div>
            <!-- /.box-body -->
        </div>
    </section>
</div>
