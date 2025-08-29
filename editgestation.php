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
                        <h4 class="mb-sm-0">Edit Gestation</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Edit</a></li>
                                <li class="breadcrumb-item active">Gestation</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <?php
            $query = "SELECT * FROM  gestation where id='$todo' ";


            $result = mysqli_query($con, $query);
            $i = 0;
            while ($row = mysqli_fetch_array($result)) {
                $id = "$row[id]";
                $gestation_tag_no = "$row[gestation_tag_no]";
                $quantity = "$row[quantity]";
                $date_of_insemination = "$row[date_of_insemination]";
                $expected_delivery_date = "$row[expected_delivery_date]";
                $health_status = "$row[health_status]";
                $ges_description = "$row[ges_description]";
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
                                        <i class="fas fa-home"></i> Edit Gestation
                                    </a>
                                </li>


                            </ul>
                        </div>



                        <?php
                        $status = "OK"; //initial status
                        $msg = "";
                        if (isset($_POST['save'])) {
                            $pig = mysqli_real_escape_string($con, $_POST['pig']);
                            $gestation_tag_no = mysqli_real_escape_string($con, $_POST['gestation_tag_no']);
                            $quantity = mysqli_real_escape_string($con, $_POST['quantity']);
                            $date_of_insemination = mysqli_real_escape_string($con, $_POST['date_of_insemination']);
                            $expected_delivery_date = mysqli_real_escape_string($con, $_POST['expected_delivery_date']);
                            $health_status = mysqli_real_escape_string($con, $_POST['health_status']);
                            $ges_description = mysqli_real_escape_string($con, $_POST['ges_description']);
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
                                $qb = mysqli_query($con, "update gestation set pig_tag_no='$pig', gestation_tag_no='$gestation_tag_no', quantity='$quantity', date_of_insemination='$date_of_insemination', expected_delivery_date='$expected_delivery_date', health_status='$health_status', ges_description='$ges_description' where id='$todo'");


                                if ($qb) {
                                    $errormsg = "
<div class='alert alert-success alert-dismissible alert-outline fade show'>
                 Breed Updated successfully.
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
                                                    <label for="firstnameInput" class="form-label">Pig</label>
                                                    <select class="form-control" id="default-01" name="pig">
                                                        <option value="">Select Pig</option>
                                                        <?php
                                                        $q = "SELECT * FROM  pigs where user_id = '$user_id' ORDER BY id DESC";
                                                        $r123 = mysqli_query($con, $q);

                                                        while ($ro = mysqli_fetch_array($r123)) {
                                                            // $id = "$ro[id]";
                                                            $pig_tag_no = "$ro[pig_tag_no]";

                                                        ?>
                                                            <option value="<?php print "$pig_tag_no" ?>"><?php print "$pig_tag_no" ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select required>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Gestation Tag No</label>
                                                    <input type="text" class="form-control" id="firstnameInput" name="gestation_tag_no" value="<?php print $gestation_tag_no ?>" placeholder="Enter Pig Breed">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label"> Quantity</label>
                                                    <input type="text" class="form-control" id="firstnameInput" name="quantity" value="<?php print $quantity ?>" placeholder="Enter Pig Breed">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label"> Date of Insemination</label>
                                                    <input type="text" class="form-control" id="firstnameInput" name="date_of_insemination" value="<?php print $date_of_insemination ?>" placeholder="Enter Pig Breed">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Delivery Date</label>
                                                    <input type="text" class="form-control" id="firstnameInput" name="expected_delivery_date" value="<?php print $expected_delivery_date ?>" placeholder="Enter Pig Breed">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label"> health_status</label>
                                                    <input type="text" class="form-control" id="firstnameInput" name="health_status" value="<?php print $health_status ?>" placeholder="Enter Pig Breed">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Description</label>
                                                    <input type="text" class="form-control" id="firstnameInput" name="ges_description" value="<?php print $ges_description ?>" placeholder="Enter Pig Breed">
                                                </div>
                                            </div>
                                            <!--end col-->

                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div class="hstack gap-2 justify-content-center">
                                                    <button type="submit" name="save" class="btn btn-primary" style="width: 100%;">Update Gestation</button>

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