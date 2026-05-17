<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Create Country</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Create Country</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Create Country</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render() ?>
                        <?php echo $this->Form->create($country, ['url' => '', "id" => "country-form", "class" => "form-horizontal", "enctype" => "multipart/form-data"]); ?>
                        <div class="form-group has-feedback">
                            <label for="name" class="col-sm-1 control-label">Name<span class="required-star">*</span></label>
                            <div class="col-sm-4">
                                <?php echo $this->Form->input('name', array('type' => 'text', 'class' => 'form-control', "placeholder" => "Countyr Name", 'label' => false)); ?>
                                <span id="already_country_error" class="error"></span>
                            </div>
                        </div>

                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" class="btn btn-info pull-right" id = "create_country">Create Country</button>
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

        $("#country-form").validate({
            ignore: [],
            rules: {
                name: {
                    required: true,
                }
            },
        });

        $(document).on('keyup', "#name", function () {
            var countryname = $("#name").val();
            if (countryname) {
                $.ajax({
                    url: "<?php echo $this->Url->build(['controller' => 'Setting', 'action' => 'checkCountry']); ?>",
                    type: "post",
                    data: {
                        countryname: countryname,
                    },
                    success: function (result) {
                      console.log(result);
                        if (result == 1) {

                            $("#already_country_error").html("Country name already exist, please try another Country name.").show();
                            $("#create_country").attr("disabled", 'disabled');
                        } else {
                            $("#already_country_error").html("");
                            $("#create_country").removeAttr("disabled");
                        }
                    }
                });
            }
        });

    });
</script>
