<?php
include "header.php";
$todo =  mysqli_real_escape_string($con, $_GET['id']);
include "sidebar.php";

?>

<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Edit Income</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Edit</a></li>
                                <li class="breadcrumb-item active">Income</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <?php
            $query = "SELECT * FROM  income where id='$todo' ";


            $result = mysqli_query($con, $query);
            $i = 0;
            while ($row = mysqli_fetch_array($result)) {

                                        $date = "$row[date]";
                                        $source = "$row[source]";
                                        $description = "$row[description]";
                                        $amount  = "$row[amount]";
                                        $inc_id  = "$row[inc_id]";
            }
            ?>

            <div class="row">

                <!--end col-->
                <div class="col-xxl-9">
                    <div class="card mt-xxl-n5">
                        <div class="card-header">
                            <ul class="nav nav-tabs-custom rounded card-header-tabs border-bottom-0" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#personalDetails" role="tab" aria-selected="false">
                                        <i class="fas fa-home"></i> Edit Income
                                    </a>
                                </li>


                            </ul>
                        </div>



                        <?php
                        $status = "OK"; //initial status
                        $msg = "";
                        if (isset($_POST['save'])) {
                            $date = mysqli_real_escape_string($con, $_POST['date']);
                            $source = mysqli_real_escape_string($con, $_POST['source']);
                            $amount = mysqli_real_escape_string($con, $_POST['amount']);
                            $raw_amount = preg_replace("/[^0-9]/", "", $amount);
                            $description = mysqli_real_escape_string($con, $_POST['description']);
                            /*
$uploads_dir = 'uploads';

        $tmp_name = $_FILES["ufile"]["tmp_name"];
        // basename() may prevent filesystem traversal attacks;
        // further validation/sanitation of the filename may be appropriate
        $name = basename($_FILES["ufile"]["name"]);
        $random_digit=rand(0000,9999);
        $new_file_name=$random_digit.$name;

        move_uploaded_file($tmp_name, "$uploads_dir/$new_file_name");*/

                            if ($status == "OK") {
                                $qb = mysqli_query($con, "update income set date='$date', source='$source', amount='$amount', raw_amount='$raw_amount', description='$description' where id='$todo'");


                                if ($qb) {
                                    $errormsg = "
<div class='alert alert-success alert-dismissible alert-outline fade show'>
                 Income Updated successfully.
                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                  </div>
 "; //printing error if found in validation

                                }
                            } elseif ($status !== "OK") {
                                $errormsg = "
<div class='alert alert-danger alert-dismissible alert-outline fade show'>
                     " . $msg . " <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button> </div>"; //printing error if found in validation


                            } else {
                                $errormsg = "
      <div class='alert alert-danger alert-dismissible alert-outline fade show'>
                 Some Technical Glitch Is There. Please Try Again Later Or Ask the Developer For Help.
                 <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                 </div>"; //printing error if found in validation


                            }
                        }
                        ?>



                        <div class="card-body p-4">
                            <div class="tab-content">
                                <div class="tab-pane active" id="personalDetails" role="tabpanel">
                                    <?php
                                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                                        print $errormsg;
                                    }
                                    ?>
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="row">

                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Date: </label>
                                                    <input type="datetime-local" class="form-control" value="<?php print $date ?>" id="firstnameInput" name="date" placeholder="Enter Income Date">
                                                </div>
                                            </div>
                                             <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Source</label>
                                                    <select class="form-control" id="default-01" name="source">
                                                        <option value="<?php print $source ?>"><?php print $source ?></option>
                                                        <option value="Pig Sales">Pig Sales</option>
                                                        <option value="Manure Sales">Manure Sales</option>
                                                        <option value="Consultancy Fee">Consultancy Fee</option>
                                                        <option value="Miscellaneous">Miscellaneous</option>
                                                    </select required>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Amount</label>
                                                    <input type="text" class="form-control" id="nairaInput" value="<?php print $amount ?>" id="firstnameInput" id="firstnameInput"
                                                        name="amount" placeholder="Enter Amount">

                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Amount</label>
                                                    <input type="text" class="form-control" id="nairaInput" value="<?php print $description ?>" id="firstnameInput" id="firstnameInput"
                                                        name="description" placeholder="Add Description if any...">

                                                </div>
                                            </div>
                                        
                                          
                                            <!--end col-->

                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div class="hstack gap-2 justify-content-center">
                                                    <button type="submit" name="save" class="btn btn-primary" style="width: 100%;">Update Income</button>

                                                </div>
                                            </div>
                                            <!--end col-->
                                        </div>
                                        <!--end row-->
                                    </form>
                                </div>
                                <!--end tab-pane-->

                                <!--end tab-pane-->

                                <!--end tab-pane-->
                            </div>
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>


        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    <?php include "footer.php"; ?>