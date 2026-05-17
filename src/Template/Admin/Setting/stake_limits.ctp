<?php
    use Cake\View\Helper\HtmlHelper;
    use Cake\View\Helper\FormHelper;
    use Cake\View\Helper\UrlHelper;
    
?>
<?php 

date_default_timezone_set('Asia/Kolkata');

$currentDate = date('Y-m-d');
     
      $date = $currentDate;
      $date = strtotime($date);
     // $date = strtotime("+6 day", $date);
      $severnDate =  date('Y-m-d', $date); 
    //    echo "<pre>";
    //    print_r($dailyStakeInterest->setting_value); die;
?>
<div class="content-wrapper stakeLimit">
    <section class="content-header">
        <h1> Define Daily Stake Limits </h1>
        <ol class="breadcrumb">
            <li><a href="/admin"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Stake Limits</li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
            <div class="box-header with-border">
<!--                        <h3 class="box-title">Stake Limits</h3>-->
                    </div>
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    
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
        
        <?php
        if(!empty($stakeConfiguration)){
            $data = json_decode($stakeConfiguration->setting_value);
        }else{
            $data = array();
        }

        ?>

<div class="col-md-12">
        <section class="content-header paddLeft">
        <!--<div class="box-header with-border">
        <h3 class="box-title"> Define Token Values </h3>
        </div>-->
       </section>
            <div class="bxx_">
                <div class="box-header with-border">
        <h3 class="box-title"> Define Token Values </h3>
        </div>
                <div class="box box-primary">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build(["controller" => "Setting", "action" => 'stakeConfiguration']), "id" => "stake-amount-percentage", "class" => "form-horizontal"]); ?>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="row mt-3">
                                    <div class="col-sm-4 text-center">
                                        <label for="min_stake_limit" class="control-label">AUD Amount</label>
                                    </div>
                                    <div class="col-sm-8">
                                        <?php echo $this->Form->input('aud_amount', array('class' => 'form-control', "onkeypress"=>"return checkValidate(this, event)", "placeholder" => "AUD Amount", 'label' => false, 'value' => isset($data->aud_amount) ? $data->aud_amount : '')); ?>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-sm-4 text-center">
                                        <label for="min_stake_limit" class="control-label">AUDE Amount</label>
                                    </div>
                                    <div class="col-sm-8">
                                        <?php echo $this->Form->input('aude_amount', array('class' => 'form-control',  "onkeypress"=>"return checkValidate(this, event)", "placeholder" => "AUDE Amount", 'label' => false, 'value' => isset($data->aude_amount) ? $data->aude_amount : '')); ?>
                                    </div>
                                </div>
                                 <div class="row mt-3">
                                    <div class="col-sm-4 text-center">
                                        <label for="min_stake_limit" class="control-label">AUDB Amount</label>
                                    </div>
                                    <div class="col-sm-8">
                                        <?php echo $this->Form->input('audb_amount', array('class' => 'form-control',   "onkeypress"=>"return checkValidate(this, event)", "placeholder" => "AUDB Amount", 'label' => false, 'value' => isset($data->audb_amount) ? $data->audb_amount : '')); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row mt-3">
                                <div class="col-sm-4 text-center">
                                    <label for="min_stake_limit" class="control-label">DGR Amount</label>
                                </div>
                                <div class="col-sm-8">
                                    <?php echo $this->Form->input('dgp_amount', array('class' => 'form-control',  "onkeypress"=>"return checkValidate(this, event)", "placeholder" => "DGR Amount", 'label' => false, 'value' => isset($data->dgp_amount) ? $data->dgp_amount : '')); ?>
                                </div>
                            </div>
                            <div class="row mt-3">
                            <div class="col-sm-4 text-center">
                            <label for="min_stake_limit" class="control-label">DGR Amount</label>
                            </div>
                            <div class="col-sm-8">
                                <?php echo $this->Form->input('dgr_amount', array('class' => 'form-control',  "onkeypress"=>"return checkValidate(this, event)", "placeholder" => "DGR Amount", 'label' => false, 'value' => isset($data->dgr_amount) ? $data->dgr_amount : '')); ?>
                            </div>
                            </div>
                            <div class="row mt-3">
                            <div class="col-sm-4 text-center">
                            <label for="min_stake_limit" class="control-label">MOQ Amount</label>
                            </div>
                            <div class="col-sm-8">
                                <?php echo $this->Form->input('moq_amount', array('class' => 'form-control',  "onkeypress"=>"return checkValidate(this, event)", "placeholder" => "MOQ Amount", 'label' => false, 'value' => isset($data->moq_amount) ? $data->moq_amount : '')); ?>
                            </div>
                            </div>
                        </div>      
                    </div>
                    </div>
                    <div class="form-group has-feedback text-right mt-20">
                        <button type="submit" class="btn btn-info">Save</button>
                    </div>
                    </form>
                
                </div>
            </div>
        </div>
<?php  /**
 * Added By Ashutosh
 * 
 */ ?>
        <div class="col-md-12">
        <section class="content-header paddLeft">
        <h1> Define Daily Stake Interest </h1>
       </section>
        <?php  $dailyIntst = json_decode($dailyStakeInterest->setting_value);
       // echo "<pre>"; print_r($dailyIntst);
       // echo $dailyIntst->endDate; die;
       $endDate = $dailyIntst->endDate;
        ?>
            <div class="bxx_">
            <div class="box-header with-border">
                    <h3 class="box-title">Select Week Days</h3>
                    <span class="float-right">
                     <?php
                    echo $this->Html->link(
                            'Daily Stake Interest History', '/admin/setting/daily_stake_interest_history', ['escape' => false, "class" => "btn btn-success"]
                    );
                    ?> 
                    </span> 
            </div>
                <div class="box box-primary">
                    <?php echo $this->Form->create('', ['url' => $this->Url->build(["controller" => "Setting", "action" => 'stakeConfigurationNew']), "id" => "stake-amount-percentage-new", "class" => "form-horizontal"]); ?>
                    <div class="form-group">
                    
                    <?php if(strtotime($endDate)<=strtotime($currentDate)){ ?>
                    <input type="text" class="form-control" name="daterange" id="daterange" aria-describedby="dateHelp" placeholder="Enter Date">
                    <?php }else{ ?>
                        <span><?php echo date('Y-m-d l',strtotime($dailyIntst->currentDate)); ?> - <?php echo date('Y-m-d l',strtotime($endDate)); ?></span>
                        <?php } ?>
                    </div>
                 
                    <div class="form-group">
        <div class="table-responsive stake_Limits">
          <table class="table" cellspacing="0" align="center" id="myTable">
          <?php
            $cudate = $currentDate;
              if($currentDate<=$dailyIntst->endDate && !empty($dailyIntst->endDate)){  
                $severnDate = $dailyIntst->endDate;
                $cudate = $dailyIntst->currentDate;
               // echo  $severnDate; die;
              }
        // echo $severnDate; die;
          if(!empty($dailyStakeInterest->setting_value)){
           
              
              ?>
              <tr>
                <td align="center" width="220"><b>Day</b></br></td>
                <td align="center" width="100"><b>Date</b> </td>
                <td align="center" width="100"><b>AUD(%)</b>   </td>
                <td align="center" width="100"><b>AUDE(%)</b>  </td>
                <td align="center" width="100"><b>AUDB(%)</b></td>
            </tr>
            <?php 
            // echo "<pre>";
            // print_r($dailyIntst->dayData); die;
            $i=0;
            foreach($dailyIntst->dayData as $dalyInt){
                $intDate = date('l',strtotime($dalyInt->interestDate));
                $type ='text';
                $css = '';
                if(strtotime($currentDate) >= strtotime($dalyInt->interestDate)){
                    $css = 'disabled'; 
                    $type ='hidden';
                }
                $au = $dalyInt->aud;
                if(empty($dalyInt->aud)){
                    $au=0;
                }
                $aue = $dalyInt->aude;
                if(empty($dalyInt->aude)){
                    $aue=0;
                }
                $aub = $dalyInt->audb;
                if(empty($dalyInt->audb)){
                    $aub=0;
                }
            ?> 
        <tr><td>
        <b id="<?php echo $intDate; ?>">Daily Interest Rate - <?php echo $intDate; ?></b></td>
        <td align="center" id="<?php echo $intDate; ?>"><?php echo $dalyInt->interestDate; ?>
                <input type="hidden" name="intSDate[]" value="<?php echo $dalyInt->interestDate; ?>" >
    </td>
        <td align="center">
            <?php if(!empty($css)){  ?>
                <input type ="text" value="<?php echo $au; ?>"  disabled>
      
         <?php    } ?>
            <input type ="<?php echo $type; ?>" value="<?php echo $au; ?>" onkeypress="return checkValidate(this, event)" class="number" id="23_<?php echo $i; ?>" autocomplete="off" stake_type="aud"  name="aud[]">
        </td>
        <td align="center">
        <?php if(!empty($css)){  ?>
                <input type ="text" value="<?php echo $aue ?>"  disabled>
      
         <?php    } ?>
            <input type ="<?php echo $type; ?>" value="<?php echo $aue; ?>"  id="24_<?php echo $i; ?>" stake_type="aude" onkeypress="return checkValidate(this, event)" class="number" autocomplete="off"  name="aude[]">
        </td>
        <td align="center">
        <?php if(!empty($css)){  ?>
                <input type ="text" value="<?php echo $aub ?>"  disabled>
      
         <?php    } ?>
            <input type ="<?php echo $type; ?>" value="<?php echo $aub; ?>"  id="25_<?php echo $i; ?>" stake_type="audb  " onkeypress="return checkValidate(this, event)" class="number" autocomplete="off"  name="audb[]">
        </td>
        </tr>
        
    <?php $i++;} } ?>
    </table>
   </div>
                    </div>


                    <div class="form-group has-feedback text-right mt-20">
                        <button type="submit" class="btn btn-info">Save</button>
                    </div>
                    </form>
                </div>
            </div>
        
        </div>
        </div>
    </section>
</div>
<script type="text/javascript" src="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.js"></script>
<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.css" />
<?php
//echo $severnDate; die;
$todayDate = date('Y-m-d');
if(strtotime($severnDate)>=strtotime($todayDate)){
 //  $todayDate =  date('Y-m-d',  strtotime($severnDate . ' +1 day'));
 $todayDate =  $severnDate;
}
//echo $severnDate;
//echo  $todayDate ; die;
?>

<script>

$(function() {
    $('input[name="daterange"]').daterangepicker(
{

     minDate:'<?php echo $todayDate; ?>',
    locale: {
      format: 'YYYY-MM-DD',
      "separator": " to ",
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
    startDate: '<?php echo $cudate; ?>',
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
var newdate = daysdifference(dateOne,dateTwo);
//alert(newdate); 
if(newdate<=5){
alert('Please select 7 days data');
return false;
}
if(newdate<=5){
alert('Please select 7 days data');
return false;
}

let htm = '<tr><td align="center" width="100"><b>Day</b></br></td>';
 htm +='<td align="center" width="100"> <b>Date</b> </td>';
 htm +='<td align="center" width="100"><b>AUD(%)</b>   </td>';
 htm +='<td align="center" width="100"><b>AUDE(%)</b>  </td>';
 htm +='<td align="center" width="100"><b>AUDB(%)</b></td>';
 htm +='</tr>';
    var j=1;
    for(var i = dateOne; i<= dateTwo; i.setDate(i.getDate()+1)){
        // variable i will be used to get all dates in range
        const newD =  String(i.toISOString().slice(0, 10));
        const dayName = getDayName(i.getDay());
        if(j==8){
            break;
        }

      
        //console.log(dayName);
        htm += '<tr><td align="center">';
        htm += '<b id="'+dayName+'">Daily Interest Rate - '+dayName+'</b></td>'
        htm += '<td align="center" id="mon">'+newD+'<input type="hidden" name="intSDate[]" value="'+newD+'" ></td>'
        htm +=  '<td align="center"><input type ="text"  onkeypress=';
        htm += "'return checkValidate(this, event)'";
        htm += 'class="number" id="23_'+j+'" autocomplete="off" stake_type="aud" name="aud[]"></td>'
        htm +=  '<td align="center"><input type ="text" id="24_'+j+'" stake_type="aude" onkeypress=';
        htm += "'return checkValidate(this, event)'";
        htm +='class="number" autocomplete="off" name="aude[]"></td>'
        htm +=    '<td align="center"><input type ="text" id="25_'+j+'" stake_type="audb  " onkeypress=';
        htm += "'return checkValidate(this, event)'";
        htm +=   'class="number" autocomplete="off" name="audb[]"></td>'
            
        htm += '</tr>';
        $("#myTable").html(htm);
        j++;
       
    }  
 

});
});
function daysdifference(firstDate, secondDate){  
    var startDay = new Date(firstDate);  
    var endDay = new Date(secondDate);  
  
// Determine the time difference between two dates     
    var millisBetween = startDay.getTime() - endDay.getTime();  
  
// Determine the number of days between two dates  
    var days = millisBetween / (1000 * 3600 * 24);  
  
// Show the final number of days between dates     
    return Math.round(Math.abs(days));  
}  

function checkValidate(el, evt) { 
    var charCode = (evt.which) ? evt.which : event.keyCode;
    var number = el.value.split('.');
    if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
       
    
    //just one dot
    if(number.length>1 && charCode == 46){
         return false;
    }
   
    //get the carat position
    var caratPos = getSelectionStart(el);
    var dotPos = el.value.indexOf(".");
    if( caratPos > dotPos && dotPos>-1 && (number[1].length > 1)){
        return false;
    }
    return true;
}

//thanks: http://javascript.nwbox.com/cursor_position/
function getSelectionStart(o) {
    if (o.createTextRange) {
        var r = document.selection.createRange().duplicate()
        r.moveEnd('character', o.value.length)
        if (r.text == '') return o.value.length
        return o.value.lastIndexOf(r.text)
    } else return o.selectionStart
}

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

        $.validator.addMethod("notOnlyZero", function (value, element, param) {
    return this.optional(element) || parseInt(value) > 0;
});


        $("#stake-amount-percentage-new").validate({
            rules: {
                "aud[]": {
                    required: true,
                    number: true,
                    min: 0.0001,
                },
                "aude[]": {
                    required: true,
                    number: true,
                    min: 0.0001,
                   
                },
                "audb[]": {
                    required: true,
                    number: true,
                    min: 0.0001,
                   
                }
            },
            messages: {
                "aud[]": {
                min:'Please enter a value greater than or equal to 0.01.'
                },
                "aude[]": {
                min:'Please enter a value greater than or equal to 0.01.'
                },
                "audb[]": {
                min:'Please enter a value greater than or equal to 0.01.'
                },
            }
        });


    });
</script>
<script>

</script>

<style>
    .bxx_{width:100%}
    .bxx_ .box-primary{padding: 15px;}
    .mt-20{margin-top:20px}
    .paddLeft{padding-left:0px;}
    .paddLeft h1{padding-bottom:8px;}
	.stake_Limits table tr td b{font-size:14px;}
	.stake_Limits table tr:nth-child(1){background:#c2d6fb;}
	.stake_Limits table{border:1px solid #ccc;}
	.stake_Limits table tr td{padding:0.5rem .75rem}
	
    @media(max-width:768px){
        .stakeLimit .text-center{text-align:left!important;}
        .box-header {margin-bottom: 0px;}
        .content-header.paddLeft{padding-top:10px}
		.stake_Limits table tr td input{width:110px;}
		.stake_Limits table{max-width: 730px;width: 730px;}
    }
</style>
