<?php
use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
use Slince\CakePermission\Model\Entity\Role;

$id = $Auth['id'];
$role = Role::findOrCreate("admin $id");
$user_id_unique = $this->request->session()->read('user_id_unique');
?>

<style>

	
  
.stake-points{background: #222838;margin-bottom:10px;padding:6px 0px; width:100%}
    #list_info{ color: #000;}
    #list_lengtah{ color: #fff;}
	.stake-points .audBx a span{position: relative;top: 5px;}
@media screen and (max-width: 768px){
.headingMid span { display: block;text-align: center; margin: 0 auto;}
.headingMid .audBx .audfirst { width: 150px;}
.audBx { margin-bottom: 15px;}
.headingMid .audBx .audfirst { margin-top: 2px;}
.stake-points .audBx a span { position: relative; top: 2px;}
.box-footer {padding: 10px 5px 0px 15px;  margin-bottom: 15px;
    margin-top: 20px;  border-top: 1px solid #f4f4f4;}
	}
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Transfer Token
        </h1>
</section>

<section class="content">
        <div class="box-body boxpd">
		<div class="stakHistory">
		<div class="row">
		</div>
            <div class="my-tables clearfix">
                  <table id="list" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>S.No.</th>
                        <th>Start Date</th>
                        <th>Email</th>
                        <th>Tokens</th>
                        <th>Token AUDE</th>
                        <th>Tokens AUDB</th>
                        <th style="width:78px!important;">Action</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
        </div>

        <div class="modal fade" id="assign" role="dialog">
        <div class="modal-dialog" style="max-width: 500px;">

            <!-- Modal content-->
            <div class="modal-content" >
                <div class="modal-header" style="background-color: #00c0ef;color: #fff;">
                    <h4 class="modal-title ref-report-action">Transfer Token Update</h4>
                </div>
                <div class="modal-body">
                <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">Aud Amount ($)</label>
                <input type="number" class="form-control" id="aud-amount" placeholder="Aud Amount">
                </div>

                <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">Aude Amount ($)</label>
                <input type="number" class="form-control" id="aude-amount" placeholder="Aude Amount">
                </div>

                <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">Audb Amount ($)</label>
                <input type="number" class="form-control" id="audb-amount" placeholder="Audb Amount">
                </div>

                <!-- <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">Maturity Value</label>
                <input type="text" class="form-control" id="maturity-value" placeholder="Maturity Value">
                </div> -->
                <input type="hidden" name="user_id" id="user-id" value=""> 

                
                <button type="button" class="btn btn-success" id="assign-btn">Submit</button>

                </div>
                <div class="modal-footer" style="background-color: #00c0ef;color: #fff;">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>

                </div>
            </div>

        </div>
    </div>
   
    
 </section>

</div>

<script type="text/javascript">
    $('.back').on('click',function(){
        localStorage.setItem("search_user", "search_user");
        window.location.href  = "/admin/users";
    });
    $(document).ready(function(){
        $(document).on("click",".edit-token",function () {
          
            var id = $(this).attr("data-index");
            var audToken = $(this).attr("data-aud-token");
            var audeToken = $(this).attr("data-aude-token");
            var audbToken = $(this).attr("data-audb-token");
            
            if(audToken == 'null'){
                audToken = 0;
            }

            if(audeToken == 'null'){
                audeToken = 0;
            }

            if(audbToken == 'null'){
                audbToken = 0;
            }


            $("#aud-amount").val(audToken);
            $("#aude-amount").val(audeToken);
            $("#audb-amount").val(audbToken);

            
            $("#user-id").val(id);
            $("#assign").modal();

        });

        

        

            $('#change-status').click(function() {
                if($("#change-status").prop('checked') == true){
                    $('#change-status').val(0);
                }else{
                    $('#change-status').val(1);
                }
                
            });

        $(document).on("click","#assign-btn",function () {
           // var key = $("#data-key-token").val();
           var id = $("#user-id").val();
           var audToken = $("#aud-amount").val();
           var audeToken = $("#aude-amount").val();
           var audbToken = $("#audb-amount").val();

           
           // var regex = /^[0-9]+$/;

            $.ajax({
                url : '<?php echo $this->Url->build(['controller' => 'RegisteredUsers', 'action' => 'transferTokenUpdate']); ?>',
                method : "POST",
                data : {
                    id : id,
                    audToken : audToken,
                    audeToken : audeToken,
                    audbToken:audbToken,
                },
                success:function (response) {
                    if(response){
                        alert("Successfully update token.");
                        location.reload();
                    }else{
                        alert("Sorry! Something went wrong. Please try again.");
                    }
                    console.log(response);
                }
            });

        });


        
    })

   

</script>

<script>
    $(document).on("click",".del-token",function () {

            var checkedArray = $(this).attr("data-index");
    bootbox.confirm({
        title: "Delete Stake?",
        message: "Are you sure ?",
        buttons: {
            cancel: {
                label: '<i class="fa fa-times"></i> Cancel',
                className: 'btn-danger'
            },
            confirm: {
                label: '<i class="fa fa-check"></i> Confirm',
                className: 'btn-success'
            }
        },
        callback: function (result) {
            if (result) {
                $.ajax({
                    type: "POST",
                    url: '<?php echo $this->Url->build(['controller' => 'RegisteredUsers', 'action' => 'transferTokenDelete']); ?>',
                    data: {
                        ids: checkedArray
                    },
                    dataType:'json',
                    success: function (response) {
                        console.log(response);
                        if (response.status) {
                            alert('Record has been deleted successfully!');
                            location.reload();

                        } else {
                        }
                      //  t.draw();
                    }
                })
            }
        }
    });

});
</script>
<script>
    $(function () {


        $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: true,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'RegisteredUsers', 'action' => 'transferTokenLoad']); ?>?",
            "columns": [
                {"data": null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    "data" : "created_date",
                    sortable:true
                },

                {
                    "data" : "email"
                },
                {
                    "data" : "tokens",
                },
                {
                    "data" : "token_aude",
                },
                {
                    "data" : "token_audb",
                },
                {
                    "data" : "action",
                    sortable: false,
                    render: function (data, type, row, meta) {
                        status = '<td><a href="javascript:void(0)" data-aud-token = "'+row['tokens']+'" data-aude-token = "'+row['token_aude']+'" data-audb-token = "'+row['token_audb']+'"  id="edit_'+row['id']+'" title="Edit" class="btn btn-info btn-sm status-change edit-token" data-index="'+row['id']+'" data-key="reddit" data-status="approve"><i class="fa fa-pencil"></i> </a>&nbsp;<a href="javascript:void(0)" id="del_'+row['id']+'" title="Delete" class="btn btn-danger btn-sm delete-btn status-change del-token" data-index="'+row['id']+'" data-key="reddit" data-status="reject"><i class="fa fa-trash"></i><a></td>';
                        return status;
                    }
                }
            ]
        });

    });
</script>

</div>

