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
                        <h4 class="mb-sm-0">Expenses </h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Expenses</a></li>
                                <li class="breadcrumb-item active">Record</li>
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
                                    <a class="nav-link active" data-bs-toggle="tab" href="#personalDetails" role="tab"
                                        aria-selected="false">
                                        <i class="fas fa-home"></i> Record New Expenses
                                    </a>
                                </li>


                            </ul>
                        </div>



                        <?php
                        $status = "OK"; //initial status
                        $msg = "";
                        if (isset($_POST['save'])) {
                            $expenses_date = mysqli_real_escape_string($con, $_POST['expenses_date']);
                            $category = mysqli_real_escape_string($con, $_POST['category']);
                            $description = mysqli_real_escape_string($con, $_POST['description']);
                            $amount = mysqli_real_escape_string($con, $_POST['amount']);
                            $raw_amount = preg_replace("/[^0-9]/", "", $amount);
                            $expenses_id = 'exp' . rand(min: 000, max: 999);

                            if ($status == "OK") {
                                $qb = mysqli_query($con, "INSERT INTO expenses (user_id, expenses_id, expenses_date, category, description, amount, raw_amount) VALUES ('$user_id', '$expenses_id', '$expenses_date', '$category', '$description', '$amount', '$raw_amount')");

                                if ($qb) {
                                    $errormsg = "
<div class='alert alert-success alert-dismissible alert-outline fade show'>
                  Expenses Record has been added successfully.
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
                 Some Technical Glitch Is There. Please Try Again Later Or Ask Developer For Help.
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
                                                    <input type="datetime-local" class="form-control" id="firstnameInput"
                                                        name="expenses_date" placeholder="Enter Expenses Date" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Category</label>
                                                    <select class="form-control" id="default-01" name="category">
                                                        <option value="">Select Category</option>
                                                        <option value="Feeding">Feeding</option>
                                                        <option value="Veterinary">Veterinary</option>
                                                        <option value="Animal Stockings">Animal Stockings</option>
                                                        <option value="Equipment">Equipment</option>
                                                        <option value="Petrol">Petrol</option>
                                                        <option value="Salary">Salary</option>
                                                        <option value="Miscellaneous">Miscellaneous</option>
                                                    </select required>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Amount</label>
                                                    <input type="text" class="form-control" id="nairaInput" id="firstnameInput"
                                                        name="amount" placeholder="Enter Amount">

                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Description</label>
                                                    <textarea class="form-control" name="description" placeholder="Add Description if any..." rows="3"></textarea>

                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="hstack gap-1 justify-content-end">
                                                    <button type="submit" name="save" class="btn btn-primary">Add New
                                                        Expenses </button>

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