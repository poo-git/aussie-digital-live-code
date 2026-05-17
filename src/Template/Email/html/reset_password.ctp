<?php
use Cake\View\Helper\UrlHelper;
?>
Hi <?php echo $content['username']; ?>,
<br>
<br>
Please click the below link to reset your account password
<br>
<?php echo $this->Html->link("click here", $content['reset_url']) . " to reset password" ; ?>
