<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Update Page</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Update Page</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Edit Page</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render() ?>
                        <?php echo $this->Form->create($cms, ['url' => '', "id" => "cms-form", "class" => "form-horizontal"]); ?>
                        <div class="form-group has-feedback">
                            <label class="col-sm-6 control-label"><?php echo $cms->name; ?></label>
                        </div>
                        <div class="form-group has-feedback">
                            <label for="title" class="col-sm-1 control-label">Title</label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->input('title', array('type' => 'text', 'class' => 'form-control', "placeholder" => "Title", 'label' => false)); ?>
                            </div>
                        </div>
                        <div class="form-group has-feedback">
                            <label for="description" class="col-sm-1 control-label">Description<span class="required-star">*</span></label>
                            <div class="col-sm-8">
                                <?php echo $this->Form->input('description', array('class' => 'form-control', "placeholder" => "Description", 'label' => false)); ?>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" class="btn btn-info pull-right">Update</button>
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

        $("#news-form").validate({
            ignore: [],
            rules: {
                title: {
                    required: true,
                },
            },
        });

        $(function () {
            CKEDITOR.replace('description');
        })

    });
</script>