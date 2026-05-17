<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Create News</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Create News</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Create News</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render() ?>
                        <?php echo $this->Form->create($news, ['url' => '', "id" => "news-form", "class" => "form-horizontal", "enctype" => "multipart/form-data"]); ?>
                        <div class="form-group has-feedback">
                            <label for="title" class="col-sm-1 control-label">Title<span class="required-star">*</span></label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->input('title', array('type' => 'text', 'class' => 'form-control', "placeholder" => "Title", 'label' => false)); ?>
                            </div>
                        </div>
                        <div class="form-group has-feedback">
                            <label for="description" class="col-sm-2 control-label">Short Description<span class="required-star">*</span></label>
                            <div class="col-sm-8">
                                <?php echo $this->Form->input('short_description', array('class' => 'form-control', "placeholder" => "Short Description", 'label' => false, 'cols' => 10, 'rows' => 10)); ?>
                            </div>
                        </div>
                        <div class="form-group has-feedback">
                            <label for="description" class="col-sm-1 control-label">Description<span class="required-star">*</span></label>
                            <div class="col-sm-8">
                                <?php echo $this->Form->input('description', array('class' => 'form-control', "placeholder" => "Description", 'label' => false, 'cols' => 10, 'rows' => 10)); ?>
                            </div>
                        </div>
                        <div class="form-group has-feedback">
                            <label for="image" class="col-sm-1 control-label">Image<span class="required-star">*</span></label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->input('image', array('type' => 'file', 'class' => 'form-control', 'label' => false)); ?>
                            </div>
                        </div>

                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" class="btn btn-info pull-right">Create News</button>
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
                short_description: {
                    required: true,
                },
                description: {
                    required: function ()
                    {
                        CKEDITOR.instances.description.updateElement();
                    },
                },
                image : {
                    required : true
                }
            },
        });

        $(function () {
            CKEDITOR.replace('description');
        })

    });
</script>    
