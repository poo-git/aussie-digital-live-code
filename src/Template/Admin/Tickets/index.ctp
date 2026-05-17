<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Support(Tickets)
        </h1>
        <ol class="breadcrumb">
            <li>
                <a href="/admin"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="active">Tickets</li>
        </ol>
    </section>

    <section class="content">

        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">List of Tickets raised by users</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">

            <span id="flash_msg"><?php echo $this->Flash->render() ?></span>
                <div class="my-tables clearfix ticketTbl">
                    <table id="list" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>&nbsp;</th>
                                <th>Title</th>
                                <th>Subject</th>
                                <th>Name</th>
                                <th>Username</th>
                                <th>Email ID</th>
                                <th>Is Replied</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Created At</th>
                                <th style="width:90px!important;">Actions</th>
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
            searching: true,
           // searchPlaceholder:'Enter name Or username or email',
            language: {
        searchPlaceholder: "Enter name Or username or email"
    },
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
               /* {
                    "data": "user.name",
                    sortable: false
                },*/
		{
                    "data": "id",
                    render : function (data, type, row) {
                        if (typeof(row.user)!="undefined" && row.user){
                            return row.user.name;
                        } else {
                            return "";
                        }
                    },
                    sortable: false
                },
                {
                    "data": "id",
                    render : function (data, type, row) {
                        if (typeof(row.user)!="undefined" && row.user){
                            return row.user.username;
                        } else {
                            return "";
                        }
                    },
                    sortable: false
                },
                {
                    "data": "id",
                    render : function (data, type, row) {
                        if (typeof(row.user)!="undefined" && row.user){
                            return row.user.email;
                        } else {
                            return "";
                        }
                    },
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
                        var html = "<a href='<?php echo $this->Url->build('/admin/view-and-reply'); ?>/" + full['id'] + "' title='View & Reply' class='btn btn-info btn-sm'><i class='fa fa-pencil'></i></a>";
                            html += " &nbsp; <a href='#' title='Close Ticket' class='btn btn-danger btn-sm closeticket' data-index='"+full['id']+"'><i class='fa fa-times'></i></a>";
                        return html;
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

        $(document.body).on("click", ".closeticket", function () {
            var current_index = $(this).attr('data-index');
            bootbox.confirm({
                title: "Close ticket?",
                message: "Do you want to close the Ticket?",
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
                            url: '<?php echo $this->Url->build('/admin/close'); ?>/' + current_index,
                            dataType: 'json',
                            type: 'post',
                            success: function (response) {
                                if (response.status) {
                                    var flash = "<div class='alert alert-success alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>Ticket closed successfully.</div>";
                                    $("#flash_msg").html(flash);
                                    $("#flash_msg").fadeIn();
                                    setTimeout(function () {
                                        $("#flash_msg").fadeOut();
                                    }, 5000);
                                    t.ajax.reload( null, false );
                                } else {
                                    var flash = "<div class='alert alert-danger alert-dismissible' onclick='this.classList.add('hidden');'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>Oops! Some error occured</div>";
                                    $("#flash_msg").html(flash);
                                    $("#flash_msg").fadeIn();
                                    setTimeout(function () {
                                        $("#flash_msg").fadeOut();
                                    }, 5000);
                                }
                            }
                        });
                    }
                }
            });
        });
    })

</script>
