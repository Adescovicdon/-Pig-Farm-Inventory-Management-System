<?php
header("refresh:2;url=purchased-feed");
include "header.php";
// Inialize session
session_start();
// Check, if username session is NOT set then this page will jump to login page

$todelete = mysqli_real_escape_string($con, $_GET["id"]);

$result = mysqli_query($con, "DELETE FROM purchased_feed WHERE id='$todelete' and user_id = '$user_id' ");
if ($result) {
    //print "<center> Pig Breed deleted<br/>Redirecting in 2 seconds...</center>";
    print "<script>alert('Purchased Record deleted. Redirecting in 2 seconds...');</script>";
} else {
    //print "<center>Action could not be performed, check back again<br/>Redirecting in 2 seconds...</center>";
    print "<script>alert('Action could not be performed, check back again. Redirecting in 2 seconds...');</script>";
}
