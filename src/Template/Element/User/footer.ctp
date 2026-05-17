
<!-- Trigger the modal with a button -->
<div class="">
    <!-- Modal -->
    <div class="modal fade" id="stake-modal" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title text-center">Enter amount of coins you wish to send to your staking wallet</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body text-center input-text">
                    <form method="POST" action="<?php echo $this->Url->build('/user/stake-new');?>" onsubmit="return validateToken();">
                        <!-- <input name="tokens" class="tokens-popup" value="" placeholder="Enter token"><br/> -->

                        <!-- <input type = "hidden" name = 'purchased_type' value = "purchased" id = "purchased_type"> -->

                            <input name="tokens" type="text" id="exampleForm2" class="form-control tokens-popup" value="" placeholder="Enter token">

                        <button type="submit" name="submit" value="Submit" class="btn btn-primary" >Submit </button>
                    </form>
                </div>
<!--                <div class="modal-footer">-->
<!--                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
<!--                </div>-->
            </div>

        </div>
    </div>
    <!--earned modal-->

    <!-- Modal -->
    <div class="modal fade" id="stake-modal-earn" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title text-center">Enter amount of coins you wish to send to your staking wallet</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body text-center input-text">
                    <form method="GET" action="<?php echo $this->Url->build('/user/stake-new');?>" onsubmit="return validateToken2();">
                        <!-- <input name="tokens" class="tokens-popup" value="" placeholder="Enter token"><br/> -->

                        <!-- <input type = "hidden" name = 'earned_type' value = "earned" id = "earned_type"> -->

                            <input name="tokens" type="text" id="exampleForm2" class="form-control tokens-popup1" value="" placeholder="Enter token">

                        <button type="submit" name="submit" value="Submit" class="btn btn-primary" >Submit </button>
                    </form>
                </div>
<!--                <div class="modal-footer">-->
<!--                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
<!--                </div>-->
            </div>

        </div>
    </div>




<footer class="main-footer">
    <strong>Copyright &copy; <?php echo date('Y') ?> <a href="/">AussieDigital</a>.</strong> All rights
    reserved.
</footer>

</div>
<!-- ./wrapper -->


<script>


    $.widget.bridge('uibutton', $.ui.button);


    function validateToken2() {

         var val = $('#earned_token').text();
        var val1 = $(".tokens-popup1").val();
        

        if(parseFloat(val1) > parseFloat(val)){
            alert("You can not put on stake more value in earned tokens.");
            return false;
        }
        var tokens = $(".tokens-popup1").val();
        var regex = /^[1-9]\d*(\.\d+)?$/;
        if(regex.test(tokens))
           return true;
        else
            alert("Please enter valid token.");
        return false;



    }

    function validateToken() {

         var val = $('#passive_wallet').text();
        var val1 = $(".tokens-popup").val();

        if(parseFloat(val1) > parseFloat(val)){
            alert("You can not put on stake more value in passive walllet.");
            return false;
        }
        var tokens = $(".tokens-popup").val();
        var regex = /^[1-9]\d*(\.\d+)?$/;
        if(regex.test(tokens))
           return true;
        else
            alert("Please enter valid token.");
        return false;



    }
</script>

</body>
</html>
