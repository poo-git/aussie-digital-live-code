<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Queries/Feedback
        </h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Queries/Feedback</li>
        </ol>
    </section>

    <section class="content">

        <div class="box box-success">
            <div class="box-header">
                <h3 class="box-title">List of Queries/Feedback</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body boxpd">
                <?php echo $this->Flash->render() ?>
                <span id="flash_msg"></span>
                <div class="my-tables clearfix">
                    <table id="list" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone No.</th>
                                <th>Created At</th>
                                <th>Is Viewed</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                       <!--<tfoot>
                            <tr>
                                <th>S.No.</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone No.</th>
                                <th>Created At</th>
                                <th>Is Viewed</th>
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

    $(function () {
        var t = $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: true,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'ContactUs', 'action' => 'contactList']); ?>",
            "columns": [
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {"data": "contact_name",sortable: true},
                {"data": "contact_email",sortable: true},
                {"data": "contact_phone",sortable: true},
                {"data": 'joining_date',
                    sortable: true,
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
                        var status = "";
                        if (row['is_view'] == 1) {
                            status = "<span class='badge badge-success'>Viewed</span>";
                        } else {
                            status = "<span class='badge badge-danger'>Not viewed</span>";
                        }

                        return status;
                    }
                },
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        var actions = "<a href = '<?php echo $this->Url->build('admin/contact-us/view'); ?>/" + row['id'] + "' title='View' class = 'btn btn-info btn-sm'><i class = 'fa fa-pencil'></i>  </a>";
                        return actions;
                    }
                },
            ]
        });

    })
</script>
