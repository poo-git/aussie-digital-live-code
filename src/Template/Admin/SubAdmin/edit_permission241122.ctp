<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;

?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Add Permissions</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Add Permissions</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Add Permissions</h3>
                    </div>
                    <?php echo $this->Flash->render() ?>
                    <div class="box-header with-border">
                        <div class="col-md-12">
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
                                <div class="col-md-6">
                                    <div class="col-md-12">
                                        <label>
                                            <input type="checkbox" name="permission[RegisteredUsers]" class="check"> Users
                                        </label>
                                    </div>
                                    <div class="col-md-12">
                                        <label>
                                            <input type="checkbox" name="permission[Interest]" class="check"> Interest
                                        </label>
                                    </div>
                                    <div class="col-md-12">
                                        <label>
                                            <input type="checkbox" name="permission[Ico]" class="check"> ICO
                                        </label>
                                    </div>
                                    <div class="col-md-12">
                                        <label>
                                            <input type="checkbox" name="permission[Transaction]" class="check"> Transaction
                                        </label>
                                    </div>
                                    <div class="col-md-12">
                                        <label>
                                            <input type="checkbox" name="permission[Tickets]" class="check"> Tickets
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="col-md-12">
                                        <label>
                                            <input type="checkbox" name="permission[Subjects]" class="check"> Subject
                                        </label>
                                    </div>
                                    <div class="col-md-12">
                                        <label>
                                            <input type="checkbox" name="permission[News]" class="check"> News
                                        </label>
                                    </div>
                                    <div class="col-md-12">
                                        <label>
                                            <input type="checkbox" name="permission[ContactUs]" class="check"> Contact Us
                                        </label>
                                    </div>
                                    <div class="col-md-12">
                                        <label>
                                            <input type="checkbox" name="permission[Setting]" class="check"> Settings
                                        </label>
                                    </div>
                                    <div class="col-md-12">
                                        <label>
                                            <input type="checkbox" name="permission[SubAdmin]" class="check"> Sub Admin
                                        </label>
                                    </div>
                                    <div class="col-md-12">
                                        <label>
                                            <input type="checkbox" name="permission[Wallet]" class="check"> Wallet
                                        </label>
                                    </div>
                                    <div class="col-md-12">
                                    <label>
                                        <input type="checkbox" name="permission[Referral]" class="check"> Referral
                                    </label>
                                    </div>
                                    <div class="col-md-12">
                                    <label>
                                        <input type="checkbox" name="permission[TransferToken]" class="check"> Transfer Token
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
