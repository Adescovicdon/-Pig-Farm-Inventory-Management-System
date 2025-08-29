
<?php
include_once("z_db.php");
require_once "controller.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username'])) {
  $status = "OK"; //initial status
  $msg = "";
  $username = mysqli_real_escape_string($con, $_POST['username']); //fetching details through post method
  $password = mysqli_real_escape_string($con, $_POST['password']);


  if ($status == "OK") {

    // Retrieve username and password from database according to user's input, preventing sql injection
    $query = "SELECT * FROM admin WHERE (username = '". mysqli_real_escape_string($con, $_POST['username']) . "') AND (password = '" . mysqli_real_escape_string($con, $_POST['password']) . "')";


    if ($stmt = mysqli_prepare($con, $query)) {

      /* execute query */
      mysqli_stmt_execute($stmt);

      /* store result */
      mysqli_stmt_store_result($stmt);

      $num = mysqli_stmt_num_rows($stmt);

      /* close statement */
      mysqli_stmt_close($stmt);

    //mysqli_close($con);
    // Check username and password match

   if ($num == 1){

session_start();
        // Set username session variable
        $_SESSION['username'] = $username;

       $username = $_SESSION['username'];
       print "
       <script language='javascript'>
         window.location = 'index.php';
       </script>";

}

else{
$errormsg= "
<div class='alert alert-danger alert-dismissible alert-outline fade show'>
                 Username And/Or Password Does Not Match.
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                    </div>"; //printing error if found in validation

}}}


else {

$errormsg= "
<div class='alert alert-danger alert-dismissible alert-outline fade show'>
                ".$msg."
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                    </div>"; //printing error if found in validation


}
}

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg"
  data-sidebar-image="none">


<!-- Mirrored from themesbrand.com/velzon/html/default/auth-signin-cover.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 24 Jun 2022 20:40:59 GMT -->
<head>

    <meta charset="utf-8" />
    <title>Sign In | Diamond</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="images/pryme_logo.png">
    <link rel="stylesheet" href="css/login.css">

</head>

<body>
 <div class="page-wrapper">
        <div class="container-wrapper">
            <div class="wrapper">
                <div class="wrapper-logo">
                    <a href="index.php" class="d-block">
                        <img src="images/pryme_logo.png" width="60%" alt="">
                    </a>
                </div>


                <!-- end col -->

                <div class="wrapper-form">
                    <div class="p-lg-5 p-4">
                        <div>
                            <h5 class="text-primary">Admin Login</h5>
                            <p class="text-muted">Login to see dashboard.</p>
                        </div>

                        <div class="mt-4">
                            <?php
                            if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($errormsg != "")) {
                                print $errormsg;
                            }
                            ?>
                            <form class="user" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "utf-8"); ?>" method="post">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <div class="position-relative auth-pass-inputgroup mb-3">
                                        <input type="text" class="form-control" id="username" name="username" placeholder="Enter username">
                                    </div>
                                </div>

                                <div class="mb-3">

                                    <label class="form-label" for="password-input">Password</label>
                                    <div class="position-relative auth-pass-inputgroup mb-3">
                                        <input type="password" class="form-control pe-5" name="password" placeholder="Enter password"
                                            id="password-input">

                                    </div>
                                </div>



                                <div class="mt-4">
                                    <button class="btn" name="login" type="submit">Sign In</button>
                                </div>


                            </form>
                        </div>


                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>

        <!-- footer -->
        <footer class="footer">
            <div class="container">

                <div class="text-center">

                    <p class="mb-0">
                        © 2025 All Rights Reserved
                    </p>
                </div>

            </div>
        </footer>
        <!-- end Footer -->
    </div>

  <!-- JAVASCRIPT -->
  <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/libs/simplebar/simplebar.min.js"></script>
  <script src="assets/libs/node-waves/waves.min.js"></script>
  <script src="assets/libs/feather-icons/feather.min.js"></script>
  <script src="assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
  <script src="assets/js/plugins.js"></script>

  <!-- password-addon init -->
  <script src="assets/js/pages/password-addon.init.js"></script>
</body>

</html>
