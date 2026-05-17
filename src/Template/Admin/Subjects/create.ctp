<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Create Subject(<small>Users will raise the tickets to the subjects created here.</small>)</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Create Subject</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Create Subject</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render() ?>
                        <?php echo $this->Form->create($subject, ['url' => '', "id" => "subject-form", "class" => "form-horizontal", "enctype" => "multipart/form-data"]); ?>
                        <div class="form-group has-feedback">
                            <label for="title" class="col-sm-4 control-label">Subject<span class="required-star">*</span></label>
                            <div class="col-sm-4">

                                <?php echo $this->Form->input('subject', array('class' => 'form-control', "placeholder" => "Subject", 'label' => false)); ?>

                            </div>
                        </div>

                        <div class="form-group">
                            <label for="start-date" class="col-sm-4 control-label">Status<span class="required-star">*</span></label>
                            <div class="col-sm-4">

                                <?php echo $this->Form->select('status',['1'=>'Active','0' => 'Not Active'],['class' => 'form-control']); ?>

                            </div>
                        </div>

                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" class="btn btn-info pull-right">Create Subject</button>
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

        $("#subject-form").validate({
            rules: {
                subject: {
                    required: true,
                },
                status: {
                    required: true
                },
            },
            errorPlacement: function (error, element) {
                if (element.attr("name") == "subject") {
                    $("#subject").addClass("error");
                    $("textarea#subject").after(error);
                }
                if (element.attr("name") == "status") {
                    $("#status").addClass("error");
                    $("input#status").after(error);
                }
            }
        });

    });
</script>
