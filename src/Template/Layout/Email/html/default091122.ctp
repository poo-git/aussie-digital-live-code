<?php
use Cake\Routing\Router;
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <style>
            @media only screen and (max-width: 600px) {
                .tableCon {width:100% !important;}
                .logo {width:180px !important; margin: 0 auto!important;}
                .bannerImg img {width:100% !important;}
                .mainHd {font-size:18px !important;}
                .subHd {font-size:17px !important;}
                .pad80{padding: 0 40px!important;}
            }
        </style>

    </head>
    <body>

        <table border="0" cellspacing="0" cellpadding="0" class="tableCon" style="width:70%;margin:0 auto;font-family:Arial, Helvetica, sans-serif; border:#e5e5e5 solid 1px;">
            <tbody>
                <tr>
                    <td>
                        <table  border="0" cellspacing="0" width="100%" cellpadding="0" bgcolor="#39c" >
                            <tr><td style="height:75px"></td></tr>
                            <tr>
                                <td style="text-align: center;" >
                                    <img class="logo" src="<?php echo Router::url('images/mailer.png', true);  ?>">
                                    <!--<h4 class="mainHd" style="font-size: 24px; font-family:Arial, Helvetica, sans-serif; margin: 10px 0 5px 0; text-align: center; color: #ed7c44;">Giving The World Confidence to </h4>
                                    <h6 class="subHd" style="font-size: 35px; font-family:Arial, Helvetica, sans-serif; margin: 0; text-align: center; color: #ed7c44; font-weight: 600;">Pay & <span style="color: #ed7c44;">EXCHANGE</span></h6>-->
                                </td>
                            </tr>
                            <tr><td style="height:75px"></td></tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table  border="0" cellspacing="0" width="100%" cellpadding="0"  >
                            <tr><td style="height:20px"></td></tr>
                            <tr>
                                <td >
                                    <table  border="0" cellspacing="0" width="100%" cellpadding="0" style=" color: #000; margin:0 auto; font-family:Arial, Helvetica, sans-serif;" >
                                        <tr>
                                            <td style="padding: 0 20px;" >
                                                <p style="color: #333333; line-height: 24px; font-family:Arial, Helvetica, sans-serif; padding-top: 5px; font-size: 13px; margin: 0;">




                                                    <?= $this->fetch('content') ?>




                                                    <br><br>
                                                    Regards,
                                                    <br>
                                                    Aussie Digital Team.
                                                </p>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr><td style="height:20px"></td></tr>
                        </table>
                    </td>
                </tr>
                <!--<tr>
                    <td>
                        <table  border="0" cellspacing="0" width="100%" cellpadding="0" bgcolor="#39c"  >
                            <tr><td style="height: 30px;"></td></tr>
                            <tr>
                                <td >
                                    <table  border="0" cellspacing="0" width="100%" cellpadding="0" style=" color: #000; margin:0 auto; font-family:Arial, Helvetica, sans-serif; text-align: center;" >
                                        <tr>
                                            <td class="pad80" style="padding: 0 80px;" >
                                                <span style="color: #fff; font-size: 13px; font-family:Arial, Helvetica, sans-serif; font-weight: 600">Want to stop getting emails from deals? </span>
                                                <br>
                                                <br>
                                                <p style="color: #fff; line-height: 18px; font-family:Arial, Helvetica, sans-serif; font-size: 13px; margin: 0;">We can help you unsubscribe from their newsletter so you won’t get emails from
                                                    <a href="javascipt:;" style="color: #ed7c44; font-family:Arial, Helvetica, sans-serif; text-decoration: none;">hello@aussiedigital.io</a> anymore. Learn More</p>
                                                <br>
<!--                                                <a href="javascipt:;"><img src="<?php //echo Router::url('images/btn.png', true);  ?>"> </a>--
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr><td style="height: 30px;"></td></tr>
                        </table>
                    </td>
                </tr>-->
                <tr>
                    <td>
                        <table  border="0" cellspacing="0" width="100%" cellpadding="0" bgcolor="#28303c" >
                            <tr>
                                <td style="padding: 10px 25px; text-align: center;" >
                                    <a style="padding: 0 5px" href="javascipt:;"><img src="<?php echo Router::url('images/face.png', true);  ?>"></a>
                                    <a style="padding: 0 5px" href="javascipt:;"><img src="<?php echo Router::url('images/tw.png', true);  ?>"></a>
                                    <a style="padding: 0 5px" href="javascipt:;"><img src="<?php echo Router::url('images/instra.png', true);  ?>"></a>
                                    <a style="padding: 0 5px" href="javascipt:;"><img src="<?php echo Router::url('images/youtube.png', true);  ?>"></a>
                                    <a style="padding: 0 5px" href="javascipt:;"><img src="<?php echo Router::url('images/link.png', true);  ?>"></a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table  border="0" cellspacing="0" width="100%" cellpadding="0" bgcolor="#fff" >
                            <tr>
                                <td style="width: 20px;"></td>
                                <td style="padding: 20px 0;" >
                                    <table  border="0" cellspacing="0" width="100%" cellpadding="0" style=" color: #000; margin:0 auto; font-family:Arial, Helvetica, sans-serif;" >
                                        <tr>
                                            <td style="font-size: 12px;font-family:Arial, Helvetica, sans-serif; color: #111928;">2018 © aussiedigital.io All rights reserved</td>
                                            <td align="right"  style="font-size: 12px;text-decoration: none;color: #ed7c44;">
                                                <a href="<?php echo Router::url('/privacy-policy', true); ?>" style="font-size: 12px;font-family:Arial, Helvetica, sans-serif;text-decoration: none;color: #ed7c44;"> Privacy Policy</a>
                                                /
                                                <a href="<?php echo Router::url('/terms-conditions', true); ?>" style="font-size: 12px;font-family:Arial, Helvetica, sans-serif;text-decoration: none;color: #ed7c44;">Terms and Conditions</a>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                                <td style="width: 20px;"></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>

    </body>
</html>
