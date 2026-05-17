<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            ICO Launches
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="#"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">ICO</li>
        </ol>
    </section>

    <section class="content">

        <div class="box box-success iocTable">
            <div class="box-header">
                <h3 class="box-title">List of ICO Launches</h3>
                <span style="float: right;">
                    <?php
                    echo $this->Html->link(
                            'Create ICO Launch', '/admin/create-ico-launch', ['escape' => false, "class" => "btn btn-success"]
                    );
                    ?>
                </span>
            </div>
            <!-- /.box-header -->
            <div class="box-body boxpd">

                <?php echo $this->Flash->render() ?>
                <div class="my-tables clearfix subadmintbl">
                    <table id="list" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>&nbsp;</th>
                                <th>Title</th>
                                <th>Start Range</th>
                                <th>End Range</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Price</th>
                                <th>Extra (In Percentage)</th>
                                <th>Coin Type</th>
                                <th style="width:86px!important;">Actions</th>
                            </tr>
                        </thead>

                    </table>
                </div>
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
            ajax: "<?php echo $this->Url->build(['controller' => 'Ico', 'action' => 'fetchLaunches']); ?>",
            "columns": [
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {"data": "title"},
                {"data": "start_range"},
                {"data": "end_range"},
                {
                    data: "start_date",
                    render: function (data, type, row) {
                        var date = new Date(data);
                        return date.toDateString();
                    }
                },
                {
                    data: "end_date",
                    render: function (data, type, row) {
                        var date = new Date(data);
                        return date.toDateString();
                    }
                },
                {
                    data: "price",
                    render: function (data, type, full, meta) {
                        return full["price"] + " USD";
                    }
                },
                {
                    data: "extra"
                },
                {
                    data: "coin_type"
                },
                {
                    data: null,
                    render: function (data, type, full, meta) {
                        return "<a title='Edit' href='<?php echo $this->Url->build('/admin/edit-ico'); ?>/" + full['id'] + "' class='btn btn-info btn-sm'><i class='fa fa-pencil'></i></a> &nbsp;<a href='javascript:void(0);' title='Delete' class='btn btn-danger btn-sm delete-btn' data-index='" + full['id'] + "'><i class='fa fa-trash'></i></a>"
                    },
                    sortable: false
                },
            ]
        });


        $(document.body).on("click", ".delete-btn", function () {
            var current_index = $(this).attr('data-index');
            bootbox.confirm({
                title: "Destroy ICO Launch?",
                message: "Do you want to delete the ICO Launch?",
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
                            url: '<?php echo $this->Url->build('/admin/delete-ico') ?>/' + current_index,
                            dataType: 'json',
                            type: 'post',
                            success: function (response) {
                                t.draw();
                            }
                        });
                    }
                }
            });
        });
    })

</script>    
