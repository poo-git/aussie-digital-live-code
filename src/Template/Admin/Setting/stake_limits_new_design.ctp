<?php
    use Cake\View\Helper\HtmlHelper;
    use Cake\View\Helper\FormHelper;
    use Cake\View\Helper\UrlHelper;
    
?>
<?php $currentDate = date('Y-m-d');
     
      $date = $currentDate;
      $date = strtotime($date);
      $date = strtotime("+7 day", $date);
      $severnDate =  date('Y-m-d', $date); 
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Stake Limits</h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Stake Limits</li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
<!--                        <h3 class="box-title">Stake Limits</h3>-->
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <div class="box-body">
                        <?php echo $this->Flash->render(); ?>
                        <?php echo $this->Form->create('', ['`url' => '', "id" => "stake-limit-form", "class" => "form-horizontal"]); ?>
						<div class="row">
                            <div class="form-group col-sm-6 has-feedback">
                                <label for="min_stake_limit" class="control-label">Minimum Stake Limit</label>
                                
                                    <?php echo $this->Form->input('min_stake_limit', array('class' => 'form-control', "placeholder" => "Minimum Stake Limit", 'label' => false, 'value' => $minStakeLimit)); ?>
                                    <small><i class="fa fa-info-circle"></i></i><i> Minimum stake limit is the number of minimum tokens that a user can put on stake.</i></small>
                                
                            </div>
                            <div class="form-group col-sm-6 has-feedback">
                                <label for="max_stake_limit" class="control-label">Maximum Stake Limit</label>
                                
                                    <?php echo $this->Form->input('max_stake_limit', array('class' => 'form-control', "placeholder" => "Maximum Stake Limit", 'label' => false, 'value' => $maxStakeLimit)); ?>
                                    <small><i class="fa fa-info-circle"></i></i><i> Maximum stake limit is the number of maximum tokens that a user can put on stake. 0 means that the no maximum limit will be applicable.</i></small>
                                
                            </div>
							</div>
                            <div class="form-group has-feedback">
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-info pull-right">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                    </div>
                </div>
            </div>
        </div>
        <?php
        if(!empty($stakeConfiguration)){
            $data = json_decode($stakeConfiguration->setting_value);
        }else{
            $data = array();
        }

        ?>
        <div class="container">
        <div class="row">
            <div class="bxx_">
                <div class="box box-primary">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build(["controller" => "Setting", "action" => 'stakeConfiguration']), "id" => "stake-amount-percentage", "class" => "form-horizontal"]); ?>
                    <div class="form-group">
                    <label for="daterange">Select Week Days</label>
                    <input type="text" class="form-control" name="daterange" id="daterange" aria-describedby="emailHelp" placeholder="Enter email">
                   
                    </div>
                 
                    <div class="form-group">
                        <div class="row">
                       
                        <table border="2" class="table" cellspacing="0" align="center" id="myTable">
		
		<tr>
			<td align="center" height="50"
				width="100">
				<b>Day</b></br>
			</td>
			<td align="center" height="50"
				width="100">
				<b>Date</b>
			</td>
			<td align="center" height="50"
				width="100">
				<b>AUD</b>
			</td>
			<td align="center" height="50"
				width="100">
				<b>AUDE</b>
			</td>
			<td align="center" height="50"
				width="100">
				<b>AUDB</b>
			</td>
			
		</tr>
	
	</table>
                        </div>
                    </div>


                    <div class="form-group has-feedback text-right mt-20">

                            <button type="submit" class="btn btn-info">Save</button>

                    </div>

                </div>
            </div>
        </div>
        </div>
    </section>
</div>
<script type="text/javascript" src="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.js"></script>
<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.css" />
<script>

$(function() {
    $('input[name="daterange"]').daterangepicker(
{
    locale: {
      format: 'YYYY-MM-DD',
      "separator": " - ",
        "applyLabel": "Apply",
        "cancelLabel": "Cancel",
        "fromLabel": "From",
        "toLabel": "To",
        "customRangeLabel": "Custom",
        "weekLabel": "W",
        "daysOfWeek": [
            "Su",
            "Mo",
            "Tu",
            "We",
            "Th",
            "Fr",
            "Sa"
        ],
    },
    startDate: '<?php echo date('Y-m-d'); ?>',
    endDate: '<?php echo $severnDate; ?>'
}, 
function(start, end, label) {
  //  alert("A new date range was chosen: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
    var sDate = start.format('YYYY-MM-DD');
    let dateOne = new Date(start.format('YYYY-MM-DD'));
    let dateTwo = new Date(end.format('YYYY-MM-DD'));
    const getDayName = (dayIndex) =>{
	const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
	return days[dayIndex];
}
    var j=1;
    for(var i = dateOne; i<= dateTwo; i.setDate(i.getDate()+1)){
        // variable i will be used to get all dates in range
        const newD =  String(i.toISOString().slice(0, 10));
        const dayName = getDayName(i.getDay());
        
        //console.log(dayName);
        let htm = '<tr><td align="center" height="50">';
        htm += '<b id="'+dayName+'">Daily Interest Rate - '+dayName+'('+j+')</b></td>'
        htm += '<td align="center" id="mon" height="50">'+newD+'</td>'
		htm += 	'<td align="center" height="50"><input type ="text" name="aud[]"></td>'
		htm += 	'<td align="center" height="50"><input type ="text" name="aude[]"></td>'
        htm +=    '<td align="center" height="50"><input type ="text" name="audb[]"></td>'
			
		htm += '</tr>';
        $("#myTable").append(htm);
        j++;
    }  
 

});
});
    $(document).ready(function () {

        $.validator.addMethod("greaterThan",
            function (value, element, param) {
                var $otherElement = $(param);
                return parseInt(value, 10) > parseInt($otherElement.val(), 10);
            },'This should be greater then Minimum Stake Limit.');

        $.validator.addMethod('ge', function(value, element, param) {

            return this.optional(element) || value >= $(param).val();
        }, 'This should be greater then Minimum Stake Limit Or Leave it blank.');

        $("#stake-limit-form").validate({
            rules: {
                min_stake_limit: {
                    required: true,
                    number: true,
                },
                max_stake_limit: {
                    required: false,
                    number: true,
                    greaterThan: "#min-stake-limit"
                }
            },
        });

    });
</script>
<script>

</script>


<style>
    .bxx_{width:100%}
    .bxx_ .box-primary{padding: 15px;}
    .mt-20{margin-top:20px}
</style>
