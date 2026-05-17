<?php
use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Stake Duration</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Stake Duration</li>
        </ol>
    </section>
    <section class="content">
        <!-- Horizontal Form -->
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">Stake Duration</h3>
                <span style="float: right;">
                    <form id="durationForm" class="form-inline" action="admin/stake/addStakeDuration">
                        <div class="form-group">
                            <input type="text" class="form-control" id="duration" name="duration" placeholder="--Enter Duration (In Days)--" required>
                        </div>
                        <button type="submit" class="btn btn-success"><i class="fa fa-plus"></i> Add Duration</button>
                    </form>      
                </span>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <div class="alert alert-danger errorDanger" style="display: none;"></div>
            <div class="alert alert-success errorSuccess" style="display: none;"></div>

            <div class="my-tables clearfix">
                <div class="box-body">
                    <table id="list" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Duration</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>S.No.</th>
                                <th>Duration</th>
                                <th>Created At</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <!-- /.box -->

    </section>
</div>

<script>
    $(function () {
        $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: false,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'Stake', 'action' => 'fetchDuration']); ?>",
            fnDrawCallback: function (settings) {
                if (settings.fnRecordsDisplay() == 0) {
                    const api = new $.fn.dataTable.Api(settings);
                    const pageCount = api.page.info().pages;

                    const wrapper = $('#' + settings.sTableId).closest('.dataTables_wrapper');
                    const pagination = wrapper.find('.dataTables_paginate');
                    const info = wrapper.find('.dataTables_info');
                    const length = wrapper.find('.dataTables_length');

                    pagination.toggle(pageCount > 0);
                    info.toggle(pageCount > 0);
                    length.toggle(pageCount > 0);
                }
            }
        });

    })
    $(document).ready(function () {
        console.log("srart");
        $("#durationForm").validate({
            rules: {
                duration: {
                    required: true
                }
            },
            errorPlacement: function (error, element) {
                console.log("error");
                $(".errorDanger").html("Duration can not be empty").show();
                $(".errorSuccess").hide();
            },
            submitHandler: function () {
                console.log("SUccess");
                $.ajax({
                    url: '<?php echo $this->Url->build('/admin/addStakeDuration') ?>',
                    type: "post",
                    data: $("#durationForm").serialize(),
                    dataType: 'json',
                    beforeSend: function () {
                        $(".mint-spinner").show();
                    },
                    success: function (response) {
    
                        $(".mint-spinner").hide();
                        
                        if (response['status']) {
                            $(".errorSuccess").html(response["message"]).show();
                            $(".errorDanger").hide();
                            window.setTimeout(function(){window.location.reload()}, 500);
                        }else {
                            $(".errorDanger").html(response["message"]).show();
                            $(".errorSuccess").hide();
                        }
                    }
                });
            }
        });
    });

</script>