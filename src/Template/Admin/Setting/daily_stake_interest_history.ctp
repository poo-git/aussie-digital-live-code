<?php
    use Cake\View\Helper\HtmlHelper;
    use Cake\View\Helper\FormHelper;
    use Cake\View\Helper\UrlHelper;
    
?>
<?php 
// echo "<pre>";
// print_r($allData); die;
?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
<div class="content-wrapper stakeLimit">
    <section class="content-header">
        <h1> Daily Stake Interest History </h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home </a></li>
            <li class="active"> Daily Stake Interest History</li>
        </ol>
    </section>
    <div class="box-body">
    <span class="float-right">
    <?php
                    echo $this->Html->link(
                            'Back', 'admin/setting/stake-limits', ['escape' => false, "class" => "btn btn-success"]
                    );
                    ?> 
                    </span>
    <table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <!-- <th>Start Date</th>
                <th>End Date</th> -->
                <th>Daily Interest Date</th>
                <th>AUD(%)</th>
                <th>AUDE(%)</th>
                <th>AUDB(%)</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($allData as $row){ ?>
            <tr>
                <!-- <td><?php //echo   $row->currentDate ?></td>
                <td><?php //echo    $row->endDate ?></td> -->
                <td><?php echo  $row->interestDate ?></td>
                <td><?php echo  $row->aud ?></td>
                <td><?php echo  $row->aude ?></td>
                <td><?php echo  $row->audb ?></td>
                <td><?php echo  $row->createdDate ?></td>
            </tr>
            <?php } ?>
         
                   </tbody>
        <tfoot>
           
        </tfoot>
    </table>
</div>

</div>
<script src="https://code.jquery.com/jquery-3.5.1.js">  </script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js">  </script> 
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js">  </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js">  </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js">  </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js">  </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js">  </script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js">  </script>

<script>
    $(document).ready(function() {
    $('#example').DataTable( {
        
        searching:false,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, 'All'],
        ],
        //  "pageLength": 25,
         dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                title: 'Daily Stake Interest History',
                text:' Import Excel',
            },
            {
                extend: 'csvHtml5',
                title: 'Daily Stake Interest History',
                text:' Import CSV',
            },
            'pageLength'
           
           
            
        ]
    } );
} );
    </script>