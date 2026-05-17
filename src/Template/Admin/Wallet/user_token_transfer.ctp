<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
use Cake\Core\Configure;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Transfer Token
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="#"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">Transfer Token</li>
        </ol>
    </section>
    <section class="content">
        <div class="card">
            <!-- /.box-header -->
            <div class="card-body" style="min-height: 500px;">
                <div class="clearfix" style="margin-top: 30px;"></div>
                <div class="row">
                    <div class="col-sm-3"></div>
                    <div class="col-sm-5">
                        <div class="card">
                            <div class="card-header">
                                <h1 class="card-title">Transfer Token</h1>
                            </div>
                            <div class="card-body">
                                <?php echo $this->Flash->render(); ?>
                                <div class="form-group">
                                    <label for="user_wallet">Search User</label>
                                    <input type="text" class="form-control" id="user_search_wallet" placeholder="User Name" name="user_search_wallet">
                                    <div id="user_search_wallet_div"></div>
                                </div>
                                <?php echo $this->Form->create("transfer_form", ['url' => '', "id" => "wallet_transfer_form"]); ?>
                                <input type="hidden" name="user_id" value="0" id="user_id">
                                <div class="form-group">
                                    <label for="quantity">Quantity</label>
                                    <input type="number" class="form-control" id="quantity" placeholder="Quantity" name="quantity">
                                </div>
                                <div class="form-group">
                                    <label for="admin_password">Password</label>
                                    <input type="password" class="form-control" id="admin_password" placeholder="Password" name="admin_password">
                                </div>
                                <div class="form-group">
                                    <?= $this->Recaptcha->display(); ?>
                                </div>
                                <div class="form-group">
                                    <input type="submit" value="Transfer" class="btn btn-success"><i class="fa fa-spinner fa-spin" id="transfer_spin" style="display: none;"></i>
                                </div>
                                </form>
                                <div id="response_msg"></div>
                            </div>
                        </div>
                        <div class="col-sm-4"></div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
        </div>
    </section>
</div>

<script>
    $(document).ready(function () {
        $("#wallet_transfer_form").validate({
            rules: {
                user_id: {
                    required: true,
                },
                quantity: {
                    required: true,
                    min: 1
                },
                admin_password: {
                    required: true,
                }
            },

        });

        $(document).on("keyup", "#user_search_wallet", function () {
            var keyword = $("#user_search_wallet").val();
            $.ajax({
                url: '<?php echo $this->Url->build(["controller" => "Wallet", "action" => "userSearch"]) ?>',
                type: 'POST',
                data: {keyword: keyword},
                success: function (response) {
                    $(".user_search_dropdown").show();

                    $("#user_search_wallet_div").html(response);
                    console.log(response);
                    return false;
                }
            });
        });

        $(document).on("click", ".user_search_fill", function () {
            var clicke_val = $(this).attr("usrname");
            var clicke_wallet_val = $(this).attr("wallet");
            var user_id = $(this).attr("user_id");
            if (clicke_wallet_val) {
                $("#user_search_wallet").val(clicke_val);
                $("#user_wallet").val(clicke_wallet_val);
                $("#user_id").val(user_id);
                $(".user_search_dropdown").hide();
            } else {
                alert("Wallet address not found.");
            }
        });
    });

</script>