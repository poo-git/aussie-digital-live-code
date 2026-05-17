<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Daily Purchase Limit</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Daily Purchase Limit</li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Daily Purchase Limit</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render(); ?>
                        <?php echo $this->Form->create($dailyLimit, ['url' => '', "id" => "purchase-limit-form", "class" => "form-horizontal"]); ?>

                            <label for="daily_purcahse" class="col-sm-6 control-label">Daily Purchase Limit</label>
                            <div class="col-sm-6">
                                <?php echo $this->Form->input('setting_value', array('id'=>'setting_value', 'class' => 'form-control', "placeholder" => "Daily purchase limit", 'label' => false, 'disabled'=> true)); ?>
                            </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="button" class="btn btn-info pull-right" id="edit">Edit</button>
                        <button type="submit" class="btn btn-info pull-right" id="update" style="display: none;">Update</button>

                        <button type="button" class="btn btn-default pull-right" id="cancel" style="display: none;padding-right: 5px;">Cancel</button>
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
        $(document).on('click','#edit', function(){
            $("#setting_value").attr("disabled", false);
            $("#update").css("display", "block");
            $("#cancel").css("display", "block");
            $("#edit").css("display", "none");
        });

        $(document).on('click','#cancel', function(){
            $("#setting_value").attr("disabled", true);
            $("#update").css("display", "none");
            $("#cancel").css("display", "none");
            $("#edit").css("display", "block");
        });

        $("#purchase-limit-form").validate({
            rules: {
                setting_value: {
                    required: true,
                    number : true
                }
            },
        });
    });
</script>
