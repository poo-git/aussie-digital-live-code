<?php

use Cake\View\Helper\HtmlHelper;
use Cake\View\Helper\FormHelper;
use Cake\View\Helper\UrlHelper;
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Referral
        </h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Referral</li>
        </ol>
    </section>

    <section class="content">
        <div class="box">
            <div class="box-header">
                <div class="pull-right">
                </div>
                <h3 class="box-title">User Referral Report</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-4"></div>
                    <div class="col-sm-4">
                        <div style="margin-left: 15px;">
                            <button class="btn btn-success" id="fetch_data">Synchronize</button>
                            <i class="fa fa-spinner fa-spin" style="display: none;" id="shrink_spinner"></i>
                            <div id="flash_msg"></div>
                        </div>
                        <br>
                       <?php echo $this->Form->create("referral-report", ['url' => '/admin/referral-report', "id" => "referral-report", "target" => "_blank"]); ?>
                               <!--  <div class="form-group">
                                    <label for="from_range">From Range (In digit)</label>
                                    <input type="number" class="form-control" id="from_range" placeholder="From Range (In digit)" name="from_range" value="1">
                                </div>
                                <div class="form-group">
                                    <label for="to_range">To Range (In digit)</label>
                                    <input type="number" class="form-control" id="to_range" placeholder="To Range (In digit)" name="to_range" value="500">
                                </div> -->
                                <div class="form-group">
                                    <input type="submit" value="Generate Report" class="btn btn-success">
                                </div>
                         </form>
                     </div>
                     <div class="col-sm-4"></div>
                 </div>
            </div>
            <!-- /.box-body -->
        </div>
    </section>

</div>
<script type="text/javascript">
    // $(document).ready(function(){
    //     $(document).on("change keyup", "#from_range", function(){
    //         var from_range = parseInt($("#from_range").val());
    //         if(from_range < 1){
    //             $("#from_range").val(1)
    //         }
    //     });
    //     $(document).on("change keyup", "#to_range", function(){
    //         var to_range = parseInt($("#to_range").val());
    //         if(to_range < 1){
    //             $("#to_range").val(1)
    //         }
    //     });
    // });


        // function validateRange(){
        //      var from_range = parseInt($("#from_range").val());
        //      var to_range = parseInt($("#to_range").val());

        //      if(from_range > to_range){
        //         alert("To range should be greater than From range.");
        //         return false;
        //      }

        //      var diff = to_range - from_range;

        //      if(diff > 500){
        //         alert("You can only generate 500 records report at once.");
        //         return false;
        //      }

        //      return true;
        // }


    $(document).on('click', '#fetch_data', function(){
         $.ajax({
                url: '<?php echo $this->Url->build('/admin/shrink-social-sharing') ?>',
                type: 'get',
                beforeSend: function () {
                    $("#shrink_spinner").show();
                    $("#fetch_data").attr("disabled", true);
                },
                success: function (response) {
                    $("#shrink_spinner").hide();
                    $("#fetch_data").attr("disabled", false);
                    $("#flash_msg").html("Synchronize completed.");
                    $("#flash_msg").fadeIn();
                    setTimeout(function () {
                        $("#flash_msg").fadeOut();
                    }, 5000);
                }
            });
    });
</script>