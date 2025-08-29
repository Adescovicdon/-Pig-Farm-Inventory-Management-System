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
                        <h4 class="mb-sm-0">Edit Pig</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Pig</a></li>
                                <li class="breadcrumb-item active">Edit</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <?php
            $query = "SELECT * FROM  pigs where id='$todo' ";


            $result = mysqli_query($con, $query);
            $i = 0;
            while ($row = mysqli_fetch_array($result)) {
                $id = "$row[id]";
                $pig_tag_no = "$row[pig_tag_no]";
                $pig_breed = "$row[pig_breed]";
                $pig_quantity = "$row[pig_quantity]";
                $no_male = "$row[no_male]";
                $no_female = "$row[no_female]";
                $pig_weight = "$row[pig_weight]";
                $pig_arrival_date = "$row[pig_arrival_date]";
                $pig_picture = "$row[pig_picture]";
                $pig_description = "$row[pig_description]";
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
                                        <i class="fas fa-home"></i> Edit Pig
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
                            $pig_quantity = $no_female + $no_male;
                            $pig_weight = mysqli_real_escape_string($con, $_POST['pig_weight']);
                            $pig_arrival_date = mysqli_real_escape_string($con, $_POST['pig_arrival_date']);
                            $pig_description = mysqli_real_escape_string($con, $_POST['pig_description']);
                            /*
$uploads_dir = 'uploads';

        $tmp_name = $_FILES["ufile"]["tmp_name"];
        // basename() may prevent filesystem traversal attacks;
        // further validation/sanitation of the filename may be appropriate
        $name = basename($_FILES["ufile"]["name"]);
        $random_digit=rand(0000,9999);
        $new_file_name=$random_digit.$name;

        move_uploaded_file($tmp_name, "$uploads_dir/$new_file_name");*/

        $uploads_dir = 'uploads/pig';
        $tmp_name = $_FILES["pig_picture"]["tmp_name"];
        $name = basename($_FILES["pig_picture"]["name"]);
         $new_file_name = $pig_tag_no . '.jpg';
         move_uploaded_file($tmp_name, "$uploads_dir/$new_file_name");

                            if ($status == "OK") {
                                $qb = mysqli_query($con, "update pigs set pig_tag_no='$pig_tag_no', pig_breed='$pig_breed', pig_quantity='$pig_quantity', no_male='$no_male', no_female='$no_female', pig_weight='$pig_weight', pig_arrival_date='$pig_arrival_date', pig_description='$pig_description' where id='$todo'");


                                if ($qb) {
                                    $errormsg = "
<div class='alert alert-success alert-dismissible alert-outline fade show'>
                 Pig Updated successfully.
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
                                                    <label for="firstnameInput" class="form-label">Pig Tag no</label>
                                                    <input type="text" class="form-control" name="pig_tag_no" value="<?php print $pig_tag_no ?>" placeholder="Enter Pig tag no" >
                                                </div>
                                            </div>

                                           <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Pig Breed</label>
                                                    <select class="form-control" id="default-01" name="pig_breed">
                                                        <option value="<?php print $pig_breed ?>"><?php print $pig_breed ?></option>
                                                        <?php
                                                        $q = "SELECT * FROM  breed ORDER BY id DESC";


                                                        $r123 = mysqli_query($con, $q);

                                                        while ($ro = mysqli_fetch_array($r123)) {
                                                            // $id = "$ro[id]";
                                                            $pig_breed2 = "$ro[pig_breed]";

                                                        ?>

                                                            <option value="<?php print "$pig_breed2" ?>"><?php print "$pig_breed2" ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select required>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">No of Male Pigs</label>
                                                    <input type="number" class="form-control" value="<?php print $no_male ?>" name="no_male" placeholder="Edit Number of pig to be selected">
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">No of Female Pigs</label>
                                                    <input type="number" class="form-control" value="<?php print $no_female ?>" name="no_female" placeholder="Edit Number of pig to be selected">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Pig weight</label>
                                                    <input type="text" class="form-control" name="pig_weight" value="<?php print $pig_weight ?>" placeholder="Edit Pig Weight (eg. 50kg)">
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Arrival Date</label>
                                                    <input type="date" class="form-control" value="<?php print $pig_arrival_date ?>" name="pig_arrival_date" placeholder="Edit Arrival Date">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Pig Picture</label>
                                                    <input type="file" class="form-control" name="pig_picture" >
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Description</label>
                                                     <input type="text" class="form-control" rows="3" value="<?php print $pig_description ?>" name="pig_description" placeholder="Edit Decription">
                                                   
                                                </div>
                                            </div>

                                            <!--end col-->

                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div class="hstack gap-2 justify-content-end">
                                                    <button type="submit" name="save" class="btn btn-primary">Update Pig Details</button>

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