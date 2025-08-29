<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>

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
                        <h4 class="mb-sm-0">Add pig</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Pig</a></li>
                                <li class="breadcrumb-item active">Add</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->


            <div class="row">

                <!--end col-->
                <div class="col-xxl-9">
                    <div class="card mt-xxl-n5">
                        <div class="card-header">
                            <ul class="nav nav-tabs-custom rounded card-header-tabs border-bottom-0" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#personalDetails" role="tab" aria-selected="false">
                                        <i class="fas fa-home"></i>New Pig
                                    </a>
                                </li>


                            </ul>
                        </div>



                        <?php
                        $status = "OK"; //initial status
                        $msg = "";
                        if (isset($_POST['save'])) {
                            $pig = mysqli_real_escape_string($con, $_POST['pig']);
                            $rands = rand(min: 00, max: 99);
                            $gestation_tag_no = $pig . $rands . 'GS';
                            $q = "SELECT * FROM  pigs where pig_tag_no = '$pig' ORDER BY id DESC";
                            $r123 = mysqli_query($con, $q);
                            $ro = mysqli_fetch_array($r123);
                            $quantity = "$ro[pig_quantity]";
                            $date_of_insemination = mysqli_real_escape_string($con, $_POST['date_of_insemination']);
                            $expected_delivery_date = mysqli_real_escape_string($con, $_POST['expected_delivery_date']);
                            $health_status = mysqli_real_escape_string($con, $_POST['health_status']);
                            $ges_description = mysqli_real_escape_string($con, $_POST['ges_description']);

                            $ges_tag_no_check = "SELECT * FROM gestation WHERE gestation_tag_no = '$gestation_tag_no' and user_id = '$user_id'";
                            $res = mysqli_query($con, $ges_tag_no_check);
                            if (mysqli_num_rows($res) > 0) {
                                $msg = $msg . "Gestation tag number you entered already exists in the system";
                                $status = "NOTOK";
                            }

                            if ($status == "OK") {
                                $qf = mysqli_query($con, "INSERT INTO gestation (user_id, pig_tag_no, gestation_tag_no, quantity, date_of_insemination, expected_delivery_date,health_status,ges_description) VALUES ('$user_id', '$pig', '$gestation_tag_no', '$quantity', '$date_of_insemination', '$expected_delivery_date','$health_status', '$ges_description')");

                                if ($qf) {
                                    $errormsg = "
<div class='alert alert-success alert-dismissible alert-outline fade show'>
                  Gestation record has been added successfully.
                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                  </div>
 "; //printing error if found in validation

                                } else {
                                    $errormsg = "
            <div class='alert alert-danger alert-dismissible alert-outline fade show'>
                       Some Technical Glitch Is There. Please Try Again Later Or Ask the Developer For Help.
                       <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                       </div>"; //printing error if found in validation

                                }
                            } elseif ($status !== "OK") {
                                $errormsg = "
<div class='alert alert-danger alert-dismissible alert-outline fade show'>
                     " . $msg . " <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button> </div>"; //printing error if found in validation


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
                                                    <label for="firstnameInput" class="form-label">Date of Insemination</label>
                                                    <input type="datetime-local" class="form-control" value="1" name="date_of_insemination" placeholder="Enter Insemination Date">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Expected Delivery Date</label>
                                                    <input type="datetime-local" class="form-control" name="expected_delivery_date" placeholder="Enter Expected Due Date">
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Health Status</label>
                                                    <select class="form-control" id="default-01" name="health_status">
                                                        <option value="Healthy">Healthy</option>
                                                        <option value="Unhealthy">Unhealthy</option>

                                                    </select required>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Description</label>
                                                    <textarea class="form-control" name="ges_description" placeholder="Add description if any..." rows="3"></textarea>
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div class="hstack gap-2 justify-content-end">
                                                    <button type="submit" name="save" class="btn btn-primary">Add Gestation</button>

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