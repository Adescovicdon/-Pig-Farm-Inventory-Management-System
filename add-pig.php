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
                                        <i >🐖</i>Add Pig
                                    </a>
                                </li>


                            </ul>
                        </div>
                        <?php
                        $status = "OK"; //initial status
                        $msg = "";
                        if (isset($_POST['save'])) {
                            $pig_tag_no     = mysqli_real_escape_string($con, $_POST['pig_tag_no']);
                            $pig_breed = mysqli_real_escape_string($con, $_POST['pig_breed']);

                            $no_male = mysqli_real_escape_string($con, $_POST['no_male']);
                            $no_female = mysqli_real_escape_string($con, $_POST['no_female']);
                            $pig_quantity = $no_male + $no_female;
                            $pig_weight = mysqli_real_escape_string($con, $_POST['pig_weight']);
                            $pig_arrival_date = mysqli_real_escape_string($con, $_POST['pig_arrival_date']);
                            $pig_description = mysqli_real_escape_string($con, $_POST['pig_description']);

                            $pig_tag_no_check = "SELECT * FROM pigs WHERE pig_tag_no = '$pig_tag_no' and user_id = '$user_id'";
                            $res = mysqli_query($con, $pig_tag_no_check);
                            if (mysqli_num_rows($res) > 0) {
                                $msg = $msg . "The pig tag no you entered already exists in the system";
                                $status = "NOTOK";
                            }

                            $uploads_dir = 'uploads/pig';

                            $tmp_name = $_FILES["pig_picture"]["tmp_name"];
                            // basename() may prevent filesystem traversal attacks;
                            // further validation/sanitation of the filename may be appropriate
                            $name = basename($_FILES["pig_picture"]["name"]);
                            //$random_digit = rand(0000, 9999);
                            //$new_file_name = $pig_tag_no . $name;
                            //Rename File name
                            $new_file_name = $pig_tag_no . '.jpg';

                            move_uploaded_file($tmp_name, "$uploads_dir/$new_file_name");

                            if ($status == "OK") {
                                $qf = mysqli_query($con, "INSERT INTO pigs (user_id, pig_tag_no, pig_breed, pig_quantity, no_male, no_female, pig_gender, pig_weight,pig_arrival_date,pig_picture,pig_description) VALUES ('$user_id', '$pig_tag_no', '$pig_breed', '$pig_quantity', '$no_male', '$no_female', '-', '$pig_weight', '$pig_arrival_date', '$new_file_name', '$pig_description')");




                                if ($qf) {
                                    $errormsg = "
<div class='alert alert-success alert-dismissible alert-outline fade show'>
                  New Pig has been added successfully.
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
                                        print @$errormsg;
                                    }
                                    ?>
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <?php
                                                    $rand = rand(min: 0000, max: 9999);
                                                    $pig_tag_no = 'flodon-' . 'P' . $rand;
                                                    ?>
                                                    <label for="firstnameInput" class="form-label">Pig Tag no</label>
                                                    <input type="text" class="form-control" name="pig_tag_no" value="<?php print "$pig_tag_no" ?>" placeholder="Enter Pig tag no" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Pig Breed</label>
                                                    <select class="form-control" id="default-01" name="pig_breed">
                                                        <option value="">Select Pig breed</option>
                                                        <?php
                                                        $q = "SELECT * FROM  breed where user_id = '$user_id' ORDER BY id DESC";


                                                        $r123 = mysqli_query($con, $q);

                                                        while ($ro = mysqli_fetch_array($r123)) {
                                                            // $id = "$ro[id]";
                                                            $pig_breed = "$ro[pig_breed]";

                                                        ?>

                                                            <option value="<?php print "$pig_breed" ?>"><?php print "$pig_breed" ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select required>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">No of Male Pigs</label>
                                                    <input type="number" class="form-control" name="no_male" placeholder="Enter Number of pig to be selected">
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">No of Female Pigs</label>
                                                    <input type="number" class="form-control" name="no_female" placeholder="Enter Number of pig to be selected">
                                                </div>
                                            </div>
                                            <!--<div class="col-lg-6 d-none">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Pig Gender</label>
                                                    <select class="form-control" id="default-01" name="">
                                                        <option value="Male" selected>Male</option>
                                                        <option value="Female">Female</option>
                                                    </select required>
                                                </div>
                                            </div>-->
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Pig weight</label>
                                                    <input type="text" class="form-control" name="pig_weight" placeholder="Enter Pig Weight (eg. 50kg)">
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Arrival Date / Date of Birth</label>
                                                    <input type="datetime-local" class="form-control" name="pig_arrival_date" placeholder="Enter Arrival Date">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Pig Picture</label>
                                                    <input type="file" class="form-control" name="pig_picture">
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Description</label>
                                                    <textarea class="form-control" name="pig_description" placeholder="Add description if any..." rows="3"></textarea>
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div class="hstack gap-2 justify-content-end">
                                                    <button type="submit" name="save" class="btn btn-primary">Add Pig</button>

                                                </div>
                                            </div>
                                            <!--end col-->
                                        </div>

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

            <div class="row">

                <!--end col-->
                <div class="col-xxl-9">
                    <div class="card mt-xxl-n5">
                        <div class="card-header">
                            <ul class="nav nav-tabs-custom rounded card-header-tabs border-bottom-0" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#personalDetails" role="tab" aria-selected="false">
                                        <i>🐖</i>Add Piglet Manually
                                    </a>
                                </li>


                            </ul>
                        </div>
                        <?php
                        $status = "OK"; //initial status
                        $msg = "";
                        if (isset($_POST['piglet'])) {
                            $piglet_id     = mysqli_real_escape_string($con, $_POST['piglet_id']);
                            $no_pig = mysqli_real_escape_string($con, $_POST['no_pig']);
                            $no_piglet = mysqli_real_escape_string($con, $_POST['no_piglet']);
                            $date_of_birth = mysqli_real_escape_string($con, $_POST['date_of_birth']);
                            $description = mysqli_real_escape_string($con, $_POST['description']);
                            $pig_breed= 'Piglets';
                            $pig_quantity = $no_pig * $no_piglet;

                            $piglet_id_check = "SELECT * FROM piglet WHERE piglet_id = '$piglet_id' and user_id = '$user_id'";
                            $res = mysqli_query($con, $piglet_id_check);
                            if (mysqli_num_rows($res) > 0) {
                                $msg = $msg . "The piglet id no you entered already exists in the system";
                                $status = "NOTOK";
                            }

                            if ($status == "OK") {
                                $qf = mysqli_query($con, "INSERT INTO piglet (user_id, piglet_id, pig_breed, no_pig, no_piglet, pig_quantity, date_of_birth, description) VALUES ('$user_id', '$piglet_id', '$pig_breed', '$no_pig', '$no_piglet', '$pig_quantity', '$date_of_birth', '$description')");




                                if ($qf) {
                                    $errormsg = "
<div class='alert alert-success alert-dismissible alert-outline fade show'>
                  New Piglet has been added successfully.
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
                                        print @$errormsg;
                                    }
                                    ?>
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <?php
                                                    $rand = rand(min: 0000, max: 9999);
                                                    $pig_tag_no = 'Flodon-' . 'Pgl' . $rand;
                                                    ?>
                                                    <label for="firstnameInput" class="form-label">Piglet Tag no</label>
                                                    <input type="text" class="form-control" name="piglet_id" value="<?php print "$pig_tag_no" ?>" placeholder="Enter Pig tag no" readonly>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">No of Pigs That Gave Birth</label>
                                                    <input type="number" class="form-control" name="no_pig" value="1" placeholder="Enter Number of Pigs That Gave Birth">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Each Number of Piglets</label>
                                                    <input type="number" class="form-control" value="1" name="no_piglet" placeholder="Enter Number of Piglets">
                                                </div>
                                            </div>


                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Date of Birth</label>
                                                    <input type="date" class="form-control" name="date_of_birth" placeholder="Enter Arrival Date" required>
                                                </div>
                                            </div>

                                            <div class="col-lg-12">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Description</label>
                                                    <textarea class="form-control" name="description" placeholder="Add description if any..." rows="3"></textarea>
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div class="hstack gap-2 justify-content-end">
                                                    <button type="submit" name="piglet" class="btn btn-primary">Add Piglet</button>

                                                </div>
                                            </div>
                                            <!--end col-->
                                        </div>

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
            <!--end row-->
        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    <?php include "footer.php"; ?>