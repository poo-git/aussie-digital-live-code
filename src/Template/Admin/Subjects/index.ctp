<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
?>


<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Subjects (<small>Subjects for the users to raise the tickets.</small>)
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="/admin"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">Subjects</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">List of Subjects</h3>
                <span class="pull-right">
                    <?php
                    echo $this->Html->link(
                            'Add Subject', '/admin/create-ticket-subject', ['escape' => false, "class" => "btn btn-success"]
                    );
                    ?>
                </span>
            </div>
            <!-- /.box-header -->
            <div class="box-body boxpd">

                <?php echo $this->Flash->render() ?>
                <div class="my-tables clearfix">
                    <table id="list" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>&nbsp;</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                    </table>
                </div>
            </div>
            <!-- /.box-body -->
        </div>
    </section>

    <div id="myModal" class="modal fade" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Modal Header</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <iframe id="edit-subject" src="" allowtransparency="true"></iframe>
                </div>
                <div class="modal-footer" hidden="true">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>

        </div>
    </div>

</div>



<script>

    $(function () {

        var t = $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: false,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'Subjects', 'action' => 'fetchSubjects']); ?>",
            "columns": [
                {data: null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {"data": "subject"},
                {
                    data: "status",
                    render: function (data, type, full, meta) {
                        var return_h;

                        if (full['status'] == "0") {
                            return_h = '<a href="javascript:void(0)" class="change-status" data-to="1" data-id="' + full['id'] + '"><span class="badge badge-primary">Not Active</span></a>';
                        }

                        if (full['status'] == "1") {
                            return_h = '<a href="javascript:void(0)" class="change-status" data-to="0" data-id="' + full['id'] + '"><span class="badge badge-success">Active</span></a>';
                        }

                        return return_h;
                    }
                },
                {
                    data: null,
                    render: function (data, type, full, meta) {
                        return "<a href='<?php echo $this->Url->build('/admin/edit-subject'); ?>/" + full['id'] + "' title='Edit' class='btn btn-info btn-sm btn-edit-subject'><i class='fa fa-pencil'></i></a>"
                    },
                    sortable: false
                },
            ]
        });

        //change status of the subject here
        $(document.body).on("click", ".change-status", function () {
            var url = "<?php echo $this->Url->build(['controller' => 'Subjects', 'action' => 'changeStatus']); ?>" + "/" + $(this).attr("data-id");
            var to = $(this).attr("data-to");
            var _that = $(this);
            $.ajax({
                url: url,
                dataType: 'json',
                data: {
                    status: to
                },
                type: 'post',
                success: function (response) {
                    if (response['status']) {
                        if (to == '1') {
                            $(_that).attr('data-to', '0');
                            $(_that).html('<span class="badge badge-success">Active</span>');
                        } else {
                            $(_that).attr('data-to', '1');
                            $(_that).html('<span class="badge badge-primary">Not Active</span>');
                        }
                    }
                }
            });
        });
    });
</script>
