<?php
header("refresh:1;url=add-expenses");
include "header.php";
// Inialize session
session_start();
// Check, if username session is NOT set then this page will jump to login page

$status = "OK"; //initial status
$msg = "";
$expenses_date = mysqli_real_escape_string($con, $_GET["expenses_date"]);
$expenses_id = mysqli_real_escape_string($con, $_GET["expenses_id"]);
$category = mysqli_real_escape_string($con, $_GET["category"]);
$description = mysqli_real_escape_string($con, $_GET["description"]);
$amount = mysqli_real_escape_string($con, $_GET["amount"]);
$raw_amount = preg_replace("/[^0-9]/", "", $amount);
$expenses_id_check = "SELECT * FROM expenses WHERE expenses_id = '$expenses_id'";
$res = mysqli_query($con, $expenses_id_check);
if (mysqli_num_rows($res) > 0) {
    print "<script>alert('You can't add this Expenses Record twice. Redirecting in 2 seconds...');</script>";
    $status = "NOTOK";
}
if ($status == "OK") {
    $qb = mysqli_query($con, "INSERT INTO expenses (user_id, expenses_id, expenses_date, category, description, amount, raw_amount) VALUES ('$user_id', '$expenses_id','$expenses_date', '$category', '$description', '$amount', '$raw_amount')");
    if ($qb) {
        print "<script>alert('Expenses Record Added. Redirecting in 2 seconds...');</script>";
    }
}elseif ($status !== "OK") {
    print "<script>alert('Expenses Record could not be added twice. Redirecting in 2 seconds...');</script>";
} else {
    //print "<center>Action could not be performed, check back again<br/>Redirecting in 2 seconds...</center>";
    print "<script>alert('Action could not be performed, check back again. Redirecting in 2 seconds...');</script>";
}
