<?php
session_start();
require "UserInfo.php";
$errors = array();
date_default_timezone_set('Africa/Lagos');
$time = date('h:i:s');
/*
$from = "mymail@samadesco.com" . " Samadesco"; //Mail created from your site
$to = "vicdonadesco@gmail.com"; //Receiver Address
$subject = " 🔔 New Visitor Alert: Someone Just Visited Flodom Farm Website ";
$body = '<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <table width="100%" height="100%" border="0" cellspacing="0" cellpadding="10" align="center" style="background-color:#ececec;">
        <tbody>

            <td>
                <table width="600" border="0" cellspacing="0" cellpadding="10" align="center" style="font-family:HelveticaNeue-Light," Helvetica Neue Light","Helvetica Regular",Arial,sans-serif;font-size:12px;line-height:21px">
                    <tbody style="background:#fff;">

                        <tr>
                            <td align="center" style="padding-bottom:5%">
                                <img src="https://samadesco.com/resources/img/logo.png" alt="Samadesco Logo" width="61" height="61">
                            </td>
                        </tr>

                        <tr>
                            <td style="padding-left:8%;padding-right:8%;padding-top:5%">
                                <article>
                                    <section>

                                        <p>Dear Adesco, </p>
                                        <p>Just a quick heads-up 🔔 someone has just visited  Flodom Farm website:</p>
                                        
                                        <h2 align="center" style="border-width:2px;font-size:1rem;line-height:1.3;border-style:dashed;border-radius:0.5rem;padding:0.75rem;border-color:crimson;color:crimson;margin-bottom:0.75rem">Visitor Details</h2>
                                        <ul>
                                            <li>Visit time: ' . $time . '</li>
                                            <li>Ip Address: ' . UserInfo::get_ip() . '</li>
                                            <li>Device: ' . UserInfo::get_device() . '</li>
                                        </ul>
                                    </section>
                                </article>
                            </td>
                        </tr>

                        <tr>
                            <td align="center" style="font-size:10px;line-height:18px ">
                                <table width="auto" border="0" cellspacing="0" cellpadding="0">
                                    <tbody>
                                        <p>Connect with the Sam-adesco community</p>
                                        <tr align="center" style="width:100%; margin:auto;padding-top:1%;padding-bottom:1%">
                                            <td style="width:auto;float:left ; font-size:10px;text-align:center">
                                                <a href="https://www.instagram.com/adescovicdon/" target="_blank">
                                                    <img src="https://samadesco.com/resources/img/email/instagram.png"
                                                        width="30" class="CToWUd" data-bit="iit">
                                                </a>
                                            </td>

                                            <td style="width:auto;float:left;font-size:10px;text-align:center">
                                                <a href="https://www.facebook.com/vicdon.adesco" target="_blank">
                                                    <img src="https://samadesco.com/resources/img/email/facebook%402x.png"
                                                        width="30" class="CToWUd" data-bit="iit">
                                                </a>
                                            </td>
                                            <td style="width:auto;float:left;font-size:10px;text-align:center">
                                                <a href="mailto:samadescocomputer@gmail.com" target="_blank">
                                                    <img src="https://samadesco.com/resources/img/email/mail%402x.png"
                                                        width="30" class="CToWUd" data-bit="iit">
                                                </a>
                                            </td>
                                            <td style="width:auto;float:left;font-size:10px;text-align:center">
                                                <a href="https://api.whatsapp.com/send/?phone=2348035628059" target="_blank">
                                                    <img src="https://samadesco.com/resources/img/email/whatsapp.png"
                                                        width="30" class="CToWUd" data-bit="iit">
                                                </a>
                                            </td>
                                            <td style="width:auto;float:left;font-size:10px;text-align:center">
                                                <a href="https://x.com/adesco_vicdon" target="_blank">
                                                    <img src="https://samadesco.com/resources/img/email/x.png"
                                                        width="30" class="CToWUd" data-bit="iit">
                                                </a>
                                            </td>
                                            <td style="width:auto;float:left;font-size:10px;text-align:center">
                                                <a href="https://www.youtube.com/@adescovicdon" target="_blank">
                                                    <img src="https://samadesco.com/resources/img/email/youtube@2x.png"
                                                        width="30" class="CToWUd" data-bit="iit">
                                                </a>
                                            </td>

                                        </tr>
                                    </tbody>
                                </table>
                                <p>Ã‚Â©2025 Email by Sam-Adesco</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </td>

        </tbody>
    </table>
</body>

</html>';

$headers = "From:" . $from . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= "Reply-To: Apprentice email <$email>\r\n";

mail($to, $subject, $body, $headers);
*/
?>