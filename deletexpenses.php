<?php
header( "refresh:2;url=expenses" );
include_once ("z_db.php");
// Inialize session
session_start();
// Check, if username session is NOT set then this page will jump to login page

$todelete= mysqli_real_escape_string($con,$_GET["id"]);

$result=mysqli_query($con,"DELETE FROM expenses WHERE id='$todelete' ");
if ($result)
{
//print "<center> Blog deleted<br/>Redirecting in 2 seconds...</center>";
  print "<script>alert('Expenses deleted. Redirecting in 2 seconds...');</script>";
}
else
{
//print "<center>Action could not be performed, check back again<br/>Redirecting in 2 seconds...</center>";
  print "<script>alert('Action could not be performed, check back again. Redirecting in 2 seconds...');</script>";
}

?>
