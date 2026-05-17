<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
use Slince\CakePermission\Model\Entity\Role;

$role = Role::findOrCreate("admin $id");
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Update Permission</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Update Permission</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Edit Permission</h3>
                    </div>
                    <?php echo $this->Flash->render() ?>
                    <div class="box-header with-border" style="background-color:#fff;">
                        <div class="">
                            <label>
                                <input type="checkbox" name="all_permission" id="check-all"> All
                            </label>
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php
                        echo $this->Form->create('user', ['url' => '', "id" => "user-permission-form", "class" => "form-horizontal"]);
                        ?>
                        <div> 
                            <div class="row">
                                <div class="col-md-4">
                                    <label>
                                        <input type="checkbox" name="permission[RegisteredUsers]" class="check" <?php echo $role->hasPermission("RegisteredUsers") ? "checked" : ''; ?>> Users
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label>
                                        <input type="checkbox" name="permission[Interest]" class="check" <?php echo $role->hasPermission("Interest") ? "checked" : ''; ?>> Interest
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label>
                                        <input type="checkbox" name="permission[Ico]" class="check" <?php echo $role->hasPermission("Ico") ? "checked" : ''; ?>> ICO
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label>
                                        <input type="checkbox" name="permission[Transaction]" class="check" <?php echo $role->hasPermission("Transaction") ? "checked" : ''; ?>> Transaction
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label>
                                        <input type="checkbox" name="permission[Tickets]" class="check" <?php echo $role->hasPermission("Tickets") ? "checked" : ''; ?>> Tickets
                                    </label>
                                </div>
                            
                                <div class="col-md-4">
                                    <label>
                                        <input type="checkbox" name="permission[Subjects]" class="check" <?php echo $role->hasPermission("Subjects") ? "checked" : ''; ?>> Subject
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label>
                                        <input type="checkbox" name="permission[News]" class="check" <?php echo $role->hasPermission("News") ? "checked" : ''; ?>> News
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label>
                                        <input type="checkbox" name="permission[ContactUs]" class="check" <?php echo $role->hasPermission("ContactUs") ? "checked" : ''; ?>> Contact Us
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label>
                                        <input type="checkbox" name="permission[Setting]" class="check" <?php echo $role->hasPermission("Setting") ? "checked" : ''; ?>> Settings
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label>
                                        <input type="checkbox" name="permission[SubAdmin]" class="check" <?php echo $role->hasPermission("SubAdmin") ? "checked" : ''; ?>> Sub Admin
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label>
                                        <input type="checkbox" name="permission[Wallet]" class="check" <?php echo $role->hasPermission("Wallet") ? "checked" : ''; ?>> Wallet
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label>
                                        <input type="checkbox" name="permission[Referral]" class="check" <?php echo $role->hasPermission("Referral") ? "checked" : ''; ?>> Referral
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label>
                                        <input type="checkbox" name="permission[TransferToken]" class="check" <?php echo $role->hasPermission("TransferToken") ? "checked" : ''; ?>> Transfer Token
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" class="btn btn-info pull-right" id="permission_submit">Update</button>
                    </div>
                    <!-- /.box-footer -->
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>

</div>

<script>

    $(document).ready(function () {

        $('#check-all').on('ifChecked', function (event) {
            $('.check').iCheck('check');
        });
        $('#check-all').on('ifUnchecked', function (event) {
            $('.check').iCheck('uncheck');
        });
// Removed the checked state from "All" if any checkbox is unchecked
        $('#check-all').on('ifChanged', function (event) {
            if (!this.changed) {
                this.changed = true;
                $('#check-all').iCheck('check');
            } else {
                this.changed = false;
                $('#check-all').iCheck('uncheck');
            }
            $('#check-all').iCheck('update');
        });
        $(function () {
            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%' /* optional */
            });
        });
        $("#user-form").validate({
            rules: {
                username: {
                    required: true,
                },
                name: {
                    required: true,
                },
                email: {
                    required: true,
                },
                password: {
                    required: true,
                },
                confirm_password: {
                    required: true,
                    equalTo: "#password"
                },
            },
        });
        $(document).on('keyup', "#username", function () {
            var username = $("#username").val();
            if (username) {
                $.ajax({
                    url: "<?php echo $this->Url->build('admin/subAdmin/checkUsername'); ?>",
                    type: "post",
                    data: {
                        username: username,
                    },
                    beforeSend: function () {
                        $("#username_loader").attr("src", "<?php echo $this->Url->build('/images/loader.gif'); ?>");
                    },
                    success: function (result) {
                        console.log(result);
                        if (result == 1) {
                            $("#username_status").css("color", "red");
                            $("#username_status").css("display", "block");
                            $("#username_status").removeClass("glyphicon-ok");
                            $("#username_status").addClass("glyphicon-remove");
                            $("#already_username_error").html("Username already used, please try another username.");
                            $("#register_submit").attr("disabled", 'disabled');
                        } else {
                            $("#username_status").css("color", "green");
                            $("#username_status").css("display", "block");
                            $("#username_status").removeClass("glyphicon-remove");
                            $("#username_status").addClass("glyphicon-ok");
                            $("#already_username_error").html("");
                            $("#register_submit").removeAttr("disabled");
                        }
                    }
                });
            }
        });
        $(document).on('keyup', "#email", function () {
            var email = $("#email").val();
            if (email) {
                $.ajax({
                    url: "<?php echo $this->Url->build('admin/subAdmin/checkEmail'); ?>",
                    type: "post",
                    data: {
                        email: email,
                    },
                    beforeSend: function () {
                        $("#email_loader").attr("src", "<?php echo $this->Url->build('/images/loader.gif'); ?>");
                    },
                    success: function (result) {
                        if (result == 1) {
                            $("#email_status").css("color", "red");
                            $("#email_status").css("display", "block");
                            $("#email_status").removeClass("glyphicon-ok");
                            $("#email_status").addClass("glyphicon-remove");
                            $("#already_email_error").html("Email already used, please try another email.");
                            $("#register_submit").attr("disabled", 'disabled');
                        } else {
                            $("#email_status").css("color", "green");
                            $("#email_status").css("display", "block");
                            $("#email_status").removeClass("glyphicon-remove");
                            $("#email_status").addClass("glyphicon-ok");
                            $("#already_email_error").html("");
                            $("#register_submit").removeAttr("disabled");
                        }
                    }
                });
            }
        });

    });
</script>    