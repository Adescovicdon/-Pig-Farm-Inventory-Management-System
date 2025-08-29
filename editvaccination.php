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
                        <h4 class="mb-sm-0">Edit Vaccination</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Edit</a></li>
                                <li class="breadcrumb-item active">Vaccination</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <?php
            $query = "SELECT * FROM  vaccination where id='$todo' ";


            $result = mysqli_query($con, $query);
            $i = 0;
            while ($row = mysqli_fetch_array($result)) {
                $id = "$row[id]";
                $vaccination_date = "$row[vaccination_date]";
                $vaccine_name = "$row[vaccine_name]";
                $dosage = "$row[dosage]";
                $amount = "$row[amount]";
                $note = "$row[note]";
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
                                        <i class="fas fa-home"></i> Edit Vaccination
                                    </a>
                                </li>


                            </ul>
                        </div>



                        <?php
                        $status = "OK"; //initial status
                        $msg = "";
                        if (isset($_POST['save'])) {
                            $vaccination_date = mysqli_real_escape_string($con, $_POST['vaccination_date']);
                            $vaccine_name = mysqli_real_escape_string($con, $_POST['vaccine_name']);
                            $dosage = mysqli_real_escape_string($con, $_POST['dosage']);
                            $amount = mysqli_real_escape_string($con, $_POST['amount']);
                            $raw_amount = preg_replace("/[^0-9]/", "", $amount);
                            $note = mysqli_real_escape_string($con, $_POST['note']);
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
                                $qb = mysqli_query($con, "update vaccination set vaccination_date='$vaccination_date', vaccine_name='$vaccine_name', dosage='$dosage', amount='$amount', raw_amount='$raw_amount', note='$note' where id='$todo'");


                                if ($qb) {
                                    $errormsg = "
<div class='alert alert-success alert-dismissible alert-outline fade show'>
                 Vaccination Record Updated successfully.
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
                                                    <label for="firstnameInput" class="form-label">Date</label>
                                                    <input type="datetime-local" class="form-control" value="<?php print $vaccination_date ?>" id="firstnameInput"
                                                        name="vaccination_date" placeholder="Enter Vaccination Date">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Drug/Vaccine Name</label>
                                                    <input type="text" class="form-control" id="firstnameInput" value="<?php print $vaccine_name ?>"  placeholder="Enter Drug/vasine name" name="vaccine_name">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Dosage</label>
                                                    <input type="text" class="form-control" id="firstnameInput" value="<?php print $dosage ?>"  placeholder="Enter Dosage (e.g. 50ml)" name="dosage">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Vaccines Cost</label>
                                                    <input type="text" class="form-control" id="nairaInput" value="<?php print $amount ?>"  id="firstnameInput"
                                                        name="amount" placeholder="Enter Vaccination Cost">

                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Notes</label>
                                                    <input type="text" class="form-control" id="nairaInput" value="<?php print $note ?>"  id="firstnameInput"
                                                        name="note" placeholder="Add Note if any...">

                                                </div>
                                            </div>
                                            <!--end col-->

                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div class="hstack gap-2 justify-content-center">
                                                    <button type="submit" name="save" class="btn btn-primary" style="width: 100%;">Update Vaccine</button>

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