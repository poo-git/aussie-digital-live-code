<?php
use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>View Queries/Feedback</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Queries/Feedback</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">view Queries/Feedback</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render() ?>
                        <table class="table table-striped">
                            <tr>
                                <td><b>Name</b></td>
                                <td><?php echo $detail->contact_name; ?></td>
                            </tr>
                            <tr>
                                <td><b>Email</b></td>
                                <td><?php echo $detail->contact_email; ?></td>
                            </tr>
                            <tr>
                                <td><b>Phone No.</b></td>
                                <td><?php echo $detail->contact_phone; ?></td>
                            </tr>
                            <tr>
                                <td><b>Created At</b></td>
                                <td><?php echo $detail->created; ?></td>
                            </tr>
                            <tr>
                                <td><b>Comment</b></td>
                                <td><?php echo $detail->contact_comment; ?></td>
                            </tr>
                        </table>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>
</div>
