<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Create ICO Launch</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Create ICO Launch Level</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Create ICO Launch</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render() ?>
                        <?php echo $this->Form->create($token, ['url' => '', "id" => "profile-form", "class" => "form-horizontal", "enctype" => "multipart/form-data"]); ?>
                        <div class="form-group has-feedback">
                            <label for="title" class="col-sm-4 control-label">Title<span class="required-star">*</span></label>
                            <div class="col-sm-4">

                                <?php echo $this->Form->input('title', array('class' => 'form-control', "placeholder" => "ICO Launch Title", 'label' => false)); ?>

                            </div>
                        </div>

                        <div class="form-group">
                            <label for="start-range" class="col-sm-4 control-label">Start Range<span class="required-star">*</span></label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->input('start_range', array('class' => 'form-control', "placeholder" => "Start Range", 'label' => false)); ?>

                            </div>
                        </div>

                        <div class="form-group">
                            <label for="end-range" class="col-sm-4 control-label">End Range<span class="required-star">*</span></label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->input('end_range', array('class' => 'form-control', "placeholder" => "End Range", 'label' => false)); ?>

                            </div>
                        </div>

                        <div class="form-group">
                            <label for="start-date" class="col-sm-4 control-label">Start Date<span class="required-star">*</span></label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->text('start_date', array('class' => 'form-control', "placeholder" => "Start Date", 'label' => false,'id'=>'start-date')); ?>

                                <?php if ($this->Form->isFieldError('start_date')) { ?>
                                    <label id="start-date-error" class="error" for="start_date">
                                        <?php  echo $this->Form->error('start_date'); ?>
                                    </label>
                                <?php } ?>

                            </div>
                        </div>

                        <div class="form-group">
                            <label for="end-date" class="col-sm-4 control-label">End Date<span class="required-star">*</span></label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->text('end_date', array('class' => 'form-control', "placeholder" => "End Date", 'label' => false,'id'=>'end-date')); ?>

                                <?php if ($this->Form->isFieldError('end_date')) { ?>
                                    <label id="end-date-error" class="error" for="end_date">
                                        <?php  echo $this->Form->error('end_date'); ?>
                                    </label>
                                <?php } ?>

                            </div>
                        </div>

                        <div class="form-group">
                            <label for="price" class="col-sm-4 control-label">Token Price<span class="required-star">*</span></label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->input('price', array('class' => 'form-control', "placeholder" => "Token Price", 'label' => false,"step"=>'0.001')); ?>

                            </div>
                        </div>

                        <div class="form-group">
                            <label for="price" class="col-sm-4 control-label">Extra Tokens (In Percentage)<span class="required-star">*</span></label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->input('extra', array('class' => 'form-control', "placeholder" => "Extra Token In Percentage", 'label' => false, "value" => 0)); ?>

                            </div>
                        </div>

                        <div class="form-group">
                            <label for="price" class="col-sm-4 control-label">Token Type</label>
                            <div class="col-sm-4">
                                <select class = "form-control" name = "coin_type">
                                    <option value = "AUD">AUD</option>
                                    <option value = "AUDE">AUDE</option>
                                    <option value = "AUDB">AUDB</option>
                                </select>

                            </div>
                        </div>

                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" class="btn btn-info pull-right">Create ICO Launch Level</button>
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

        $.validator.addMethod("greaterThan",
            function (value, element, param) {
                  var $otherElement = $(param);
                  return parseInt(value, 10) > parseInt($otherElement.val(), 10);
        });

        $.validator.addMethod("dateGreaterThan", 
        function(value, element, params) {

            if (!/Invalid|NaN/.test(new Date(value))) {
                return new Date(value) > new Date($(params).val());
            }

            return isNaN(value) && isNaN($(params).val()) 
                || (Number(value) > Number($(params).val())); 
        },'Must be greater than Start Date.');

        $("#start-date").datepicker();
        $("#end-date").datepicker();

        $("#profile-form").validate({
            rules: {
                title: {
                    required: true,
                },
                start_range: {
                    required: true,
                    number: true
                },
                end_range: {
                    required: true,
                    number: true,
                    greaterThan: '#start-range'
                },
                start_date: {
                    required: true,
                    date: true
                },
                end_date: {
                    required: true,
                    date: true,
                    dateGreaterThan: '#start-date'
                },
                price: {
                    required: true,
                    number : true
                },
                extra: {
                    required: true,
                    number : true,
                    min : 0,
                    max : 50
                }
            },
            messages: {
                end_range: {
                    greaterThan : 'End Range should be greater than start range.'
                }
            },
            errorPlacement: function (error, element) {
                if (element.attr("name") == "title") {
                    $("#titlel").addClass("error");
                    $("input#title").after(error);
                }
                if (element.attr("name") == "start_range") {
                    $("#start-range").addClass("error");
                    $("input#start-range").after(error);
                }
                if (element.attr("name") == "end_range") {
                    $("#end-range").addClass("error");
                    $("input#end-range").after(error);
                }
                if (element.attr("name") == "start_date") {
                    $("#start-date").addClass("error");
                    $("input#start-date").after(error);
                }
                if (element.attr("name") == "end_date") {
                    $("#end-date").addClass("error");
                    $("input#end-date").after(error);
                }
                if (element.attr("name") == "price") {
                    $("#price").addClass("error");
                    $("input#price").after(error);
                }
                if (element.attr("name") == "extra") {
                    $("input[name='extra']").addClass("error");
                    $("input[name='extra']").after(error);
                }
            }
        });

    });
</script>    