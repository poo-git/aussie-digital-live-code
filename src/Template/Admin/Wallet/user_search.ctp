<div class="user_search_dropdown">
    <ul>
        <?php
        if ($data) {
            foreach ($data as $da) {
                ?>
                <li class="user_search_fill" usrname="<?php echo $da['name']; ?>" wallet="<?php echo $da['wallet_id']; ?>" user_id="<?php echo $da['id']; ?>"><?php echo $da['name']; ?> <small><?php echo $da['wallet_id']; ?></small></li>
                    <?php
                }
            } else {
                ?>
            <li><a href="javaScript:void(0);">No Record Found.</a></li>
        <?php } ?>
    </ul>
</div>