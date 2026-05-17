<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Sub Admin
        </h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Sub Admin</li>
        </ol>
    </section>

    <section class="content">

        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">List of Sub Admin</h3>
                <span class="pull-right">
                    <?php
                    echo $this->Html->link(
                            'Create Sub Admin', '/admin/sub-admin/create', ['escape' => false, "class" => "btn btn-success"]
                    );
                    ?>
                </span>
            </div>
            <!-- /.box-header -->
            <div class="box-body boxpd">
                <?php echo $this->Flash->render() ?>
                <span id="flash_msg"></span>
                <div class="my-tables clearfix">
                <table id="list" class="table table-bordered table-striped" style="width:1120px;">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>User Name</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone No.</th>
                            <th>Date of Registration</th>
                            <th style="width:120px!important;">Action</th>
                        </tr>
                    </thead>

                </table>
                </DIV>
            </div>
            <!-- /.box-body -->
        </div>
    </section>

</div>

<script>

    $(function () {
        var t = $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: false,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'SubAdmin', 'action' => 'subAdminsList']); ?>",
            "columns": [
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {"data": "username",sortable: true},
                {"data": "name",sortable: true},
                {"data": "email",sortable: true},
                {"data": "phone_number",sortable: true},
                {"data": 'joining_date',
                    sortable: true
                    // render: function (data, type, row, meta) {
                    //     var monthNames = [
                    //         "Jan", "Feb", "Mar",
                    //         "Apr", "May", "Jun", "Jul",
                    //         "Aug", "Sep", "Oct",
                    //         "Nov", "Dec"
                    //     ];
                    //     var d = new Date(row['created']);
                    //     var day = d.getDate();
                    //     var monthIndex = d.getMonth();
                    //     var year = d.getFullYear();
                    //     return day + ', ' + monthNames[monthIndex] + ' ' + year;
                    // }
                },
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {

                        var actions = "<a href = '<?php echo $this->Url->build('admin/sub-admin/edit'); ?>/" + row['id'] + "' title='Edit' class = 'btn btn-info btn-sm'><i class = 'fa fa-pencil'></i></a>&nbsp; <a href = '<?php echo $this->Url->build('admin/sub-admin/update-permission'); ?>/" + row['id'] + "' title='Edit permissions' class = 'btn btn-info btn-sm' ><i class = 'fa fa-lock'></i> </a>&nbsp; <a href = 'javaScript:void(0);' title='Delete' class = 'btn btn-danger btn-sm delete-btn' data-index='" + row['id'] + "'><i class = 'fa fa-trash'></i></a>";
                        return actions;
                    }
                },
            ]
        });

        $(document.body).on("click", ".delete-btn", function () {
            var current_index = $(this).attr('data-index');
            bootbox.confirm({
                title: "Delete user?",
                message: "Do you want to delete the User?",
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
                            url: '<?php echo $this->Url->build('/admin/subAdmin/delete') ?>/' + current_index,
                            dataType: 'json',
                            type: 'post',
                            success: function (response) {
                                if (response.status) {
                                    var flash = "<div class='alert alert-success alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close btn-danger' data-dismiss='alert' aria-hidden='true'>×</button>Sub Admin has been deleted successfully.</div>";
                                    $("#flash_msg").html(flash);
                                    $("#flash_msg").fadeIn();
                                    setTimeout(function () {
                                        $("#flash_msg").fadeOut();
                                    }, 5000);
                                } else {
                                    var flash = "<div class='alert alert-danger alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>Sub Admin has been deleted successfully.</div>";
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
</script>
