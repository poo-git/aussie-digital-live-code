<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>ICO Transactions Update</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Edit Transaction</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">

                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Edit ICO Transaction</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render() ?>
                        <?php echo $this->Form->create($transaction, ['url' => '', "id" => "profile-form", "class" => "form-horizontal", "enctype" => "multipart/form-data"]); ?>

                        <div class="form-group has-feedback">
                            <label for="title" class="col-sm-4 control-label">User<span class="required-star">*</span></label>
                            <div class="col-sm-4">

                                <?php echo $this->Form->input('user.name', array('class' => 'form-control', "placeholder" => "User", 'label' => false,"readonly"=>true)); ?>

                            </div>
                        </div>

                        <?php if($transaction->currency == "USD"){ ?>

                            <div class="form-group">
                                <label for="start-range" class="col-sm-4 control-label">Transaction ID<span class="required-star">*</span></label>
                                <div class="col-sm-4">
                                    <?php echo $this->Form->text('txn_id', array('class' => 'form-control', "placeholder" => "Transaction ID", 'label' => false,"readonly"=>false,'id'=>'txn_id')); ?>

                                </div>
                            </div>

                        <?php } else{ ?>

                            <div class="form-group">
                                <label for="start-range" class="col-sm-4 control-label">Transaction ID<span class="required-star">*</span></label>
                                <div class="col-sm-4">
                                    <?php echo $this->Form->text('txn_id', array('class' => 'form-control', "placeholder" => "Transaction ID", 'label' => false,"readonly"=>true,'id'=>'txn_id')); ?>

                                </div>
                            </div>

                        <?php } ?>

                        <div class="form-group">
                            <label for="end-range" class="col-sm-4 control-label">Amount<span class="required-star">*</span></label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->text('amount', array('class' => 'form-control', "placeholder" => "Amount", 'label' => false,"readonly"=>true,"id"=>"amount")); ?>

                            </div>
                        </div>

                        <div class="form-group">
                            <label for="is_claimed" class="col-sm-4 control-label">Is Claimed<span class="required-star">*</span></label>
                            <div class="col-sm-4">

                                <?php echo $this->Form->select('is_claimed',['0'=>'Not Claimed','1' => 'Claimed'],['class' => 'form-control']); ?>

                            </div>
                        </div>

                        <div class="form-group">
                            <label for="start-date" class="col-sm-4 control-label">Status<span class="required-star">*</span></label>
                            <div class="col-sm-4">

                                <?php echo $this->Form->select('status',['pending'=>'pending','confirmed' => 'confirmed', 'cancelled'=> 'cancelled'],['class' => 'form-control']); ?>

                            </div>
                        </div>

                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" class="btn btn-info pull-right">Update Transaction</button>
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

        $("#profile-form").validate({
            rules: {
                txn_id: {
                    required: true
                },
                amount: {
                    required: true,
                },
                status : {
                    required : true
                }
            },
            errorPlacement: function (error, element) {
                if (element.attr("name") == "user[name]") {
                    $("#user-name").addClass("error");
                    $("input#user-name").after(error);
                }
                if (element.attr("name") == "txn_id") {
                    $("#txn_id").addClass("error");
                    $("input#txn_id").after(error);
                }
                if (element.attr("name") == "amount") {
                    $("#amount").addClass("error");
                    $("input#amount").after(error);
                }
                if (element.attr("name") == "status") {
                    $("#status").addClass("error");
                    $("input#status").after(error);
                }
            }
        });

    });
</script>
