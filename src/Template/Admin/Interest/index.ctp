<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Interest
        </h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Interest</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Add/Edit</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render() ?>
                        <?php echo $this->Form->create('interest-form', ['url' => ['action' => ''], "id" => "interest-form", "class" => "form-horizontal"]); ?>
                        <div class="row">
                            <input type="hidden" name="record_id" id="record_id" value="0">
                            <div class="col-lg-3 col-md-3">
                                <label>Date:</label>
                                <div class="input-group date">
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input type="text" class="form-control" name="interest_date" id="interest_date" readonly>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3">
                                <label>Percentage (%):</label>
                                <input type="text" class="form-control" name="percentage" id="percentage">
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" class="btn btn-info pull-right">Submit</button>
                    </div>
                    <!-- /.box-footer -->
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>

        <div class="box">
            <div class="box-header">
                <h3 class="box-title">List of Interest</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body boxpd">
                <span id="flash_msg"></span>
                <div class="my-tables clearfix">
                    <table id="list" class="table table-bordered table-striped InterestTbl">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Date</th>
                                <th>Percentage(%)</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <!--<tfoot>
                            <tr>
                                <th>S.No.</th>
                                <th>Date</th>
                                <th>Percentage(%)</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>-->
                    </table>
                </div>
            </div>
            <!-- /.box-body -->
        </div>
    </section>

</div>

<script>
    $('#interest_date').datepicker({
        autoclose: true,
        format: "dd M yyyy"
    })

    $(function () {
        var t = $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: false,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'Interest', 'action' => 'interestList']); ?>",
            "columns": [
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        var d = new Date(row['add_date']);
                        return d.getDay() + '/' + d.getMonth() + '/' + d.getFullYear();
                    }
                },
                {"data": "percent"
                },
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return "<a href = 'javascript:void(0)' onclick='edit_record(" + row['id'] + ")' class = 'btn btn-info btn-sm'><i class = 'fa fa-pencil'></i> Edit </a><input type='hidden' id='hidden_date_" + row['id'] + "' value='" + row['add_date'] + "'><input type='hidden' id='hidden_percent_" + row['id'] + "' value='" + row['percent'] + "'>&nbsp;<a href = 'javaScript:void(0);' class = 'btn btn-danger btn-sm delete-btn' data-index='" + row['id'] + "'><i class = 'fa fa-trash'></i> Delete </a>";
                    }
                },
            ]
        });

        $(document.body).on("click", ".delete-btn", function () {
            var current_index = $(this).attr('data-index');
            bootbox.confirm({
                title: "Destroy Intrest?",
                message: "Do you want to delete the Interest? This cannot be undone.",
                buttons: {
                    cancel: {
                        label: '<i class="fa fa-times"></i> Cancel'
                    },
                    confirm: {
                        label: '<i class="fa fa-check"></i> Confirm'
                    }
                },
                callback: function (result) {
                    if (result) {
                        $.ajax({
                            url: '<?php echo $this->Url->build('/admin/interest/delete/') ?>/' + current_index,
                            dataType: 'json',
                            type: 'post',
                            success: function (response) {
                                if (response.status) {
                                    var flash = "<div class='alert alert-success alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>User deleted successfully</div>";
                                    $("#flash_msg").html(flash);
                                    $("#flash_msg").fadeIn();
                                    setTimeout(function () {
                                        $("#flash_msg").fadeOut();
                                    }, 5000);
                                } else {
                                    var flash = "<div class='alert alert-danger alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>User deleted successfully</div>";
                                    $("#flash_msg").html(flash);
                                    $("#flash_msg").fadeIn();
                                    setTimeout(function () {
                                        $("#flash_msg").fadeOut();
                                    }, 5000);
                                }
                                t.draw();
                            }
                        });
                    }
                }
            });
        });

    })

    function edit_record(id) {
        $("#interest_date").val($('#hidden_date_' + id).val());
        $("#percentage").val($('#hidden_percent_' + id).val());
        $("#record_id").val(id);
    }

    $(document).ready(function () {
        $("#interest-form").validate({
            rules: {
                interest_date: {
                    required: true,
                },
                percentage: {
                    required: true,
                    number: true,
                    max: 100
                },
            }
        });
    });
</script>    