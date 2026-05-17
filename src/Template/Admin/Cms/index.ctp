<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Cms Pages
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="#"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">Cms Pages</li>
        </ol>
    </section>

    <section class="content">

        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">List of Cms Pages</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body boxpd">

                <?php echo $this->Flash->render() ?>

                <table id="list" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>&nbsp;</th>
                            <th>Name</th>
                            <th>Title</th>
                            <th>Created At</th>
                            <th>Modified At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                </table>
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
            ajax: "<?php echo $this->Url->build(['controller' => 'Cms', 'action' => 'cmsList']); ?>",
            "columns": [
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {"data": "name"},
                {"data": "title"},
                {data: "created",
                    render: function (data, type, row) {
                        var date = new Date(data);
                        return date.toDateString();
                    }
                },
                {
                    data: "modified",
                    render: function (data, type, row) {
                        var date = new Date(data);
                        return date.toDateString();
                    }
                },
                {
                    data: null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        var actions = "<a href = '<?php echo $this->Url->build('admin/cms/edit'); ?>/" + row['id'] + "' class = 'btn btn-info btn-xs'><i class = 'fa fa-pencil'></i> Edit </a>";
                        return actions;
                    }

                },
            ]
        });


        $(document.body).on("click", ".delete-btn", function () {
            var current_index = $(this).attr('data-index');
            bootbox.confirm({
                title: "Destroy ICO Launch?",
                message: "Do you want to delete the ICO Launch? This cannot be undone.",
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
