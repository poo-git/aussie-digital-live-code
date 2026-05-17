<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Raised Tickets
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="/user"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">Tickets</li>
        </ol>
    </section>

    <section class="content">

        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">List of Tickets raised by You</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body boxpd">

                <?php echo $this->Flash->render() ?>
                <div class="my-tables clearfix">
                    <table id="list" class="table table-bordered table-striped text-center">
                        <thead>
                            <tr>
                                <th>&nbsp;S.No.</th>
                                <th>Title</th>
                                <th>Subject</th>
                                <th>User</th>
                                <th>Is Support Replied</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Created At</th>
                                <th style="width:100px!important">Actions</th>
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
            ajax: "<?php echo $this->Url->build(['controller' => 'Tickets', 'action' => 'fetchTickets']); ?>",
            "columns": [
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {"data": "title"},
                {
                    "data": "subject.subject",
                    sortable: false
                },
                {
                    "data": "user.name",
                    sortable: false
                },
                {
                    data: "is_replied",
                    render: function (data, type, row) {
                        var _return;
                        if (data == '1') {
                            return "<span class='badge badge-success'>Yes</span>";
                        } else {
                            return "<span class='badge badge-danger'>No</span>";
                        }
                    }
                },
                {
                    data: "status",
                    render: function (data, type, row) {
                        if (data == '1') {
                            return "<span class='badge badge-info'>Open</span>";
                        } else {
                            return "<span class='badge badge-danger'>Closed</span>";
                        }
                    }
                },
                {
                    data: "priority",
                    render: function (data, type, row) {
                        if (data == '0') {
                            return "<span class='badge badge-warning'>Low</span>";
                        } else if (data == '1') {
                            return "<span class='badge badge-warning'>Medium</span>";
                        } else if (data == '2') {
                            return "<span class='badge badge-warning'>High</span>";
                        } else if (data == '3') {
                            return "<span class='badge badge-danger'>Very High</span>";
                        }
                    }
                },
                {
                    data: "created",
                    render: function (data, type, row) {
                        var date = new Date(data);
                        return date.toDateString();
                    }
                },
                {
                    data: null,
                    render: function (data, type, full, meta) {
                        var _return = "<a href='<?php echo $this->Url->build('/user/view-and-reply'); ?>/" + full['id'] + "' title='View & Reply' class='btn btn-primary btn-sm'><i class='fa fa-pencil'></i></a>";
                        if (full['status'] == "1") {
                            _return = _return + "&nbsp;<a href='javascript:void()' data-index='" + full['id'] + "' title='Close Ticket' class='btn btn-danger btn-sm btn-close-ticket'><i class='fa fa-trash'></i></a>";
                        }
                        return _return;
                    },
                    sortable: false
                },
            ],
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

        //Mark the ticket as closed
        $(document.body).on("click", ".btn-close-ticket", function () {
            var current_index = $(this).attr('data-index');
            bootbox.confirm({
                title: "Close Ticket?",
                message: "Do you really want to close this ticket?",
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
                            url: '<?php echo $this->Url->build('/user/close-ticket') ?>/' + current_index,
                            dataType: 'json',
                            type: 'post',
                            success: function (response) {
                                if (response['status']) {
                                    t.draw();
                                }
                            }
                        });
                    }
                }
            });
        });
    });

</script>
