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
                        <h4 class="mb-sm-0">Feeding</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Feed</a></li>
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
                                    <a class="nav-link active" data-bs-toggle="tab" href="#personalDetails" role="tab"
                                        aria-selected="false">
                                        <i class="fas fa-home"></i> Add Feed
                                    </a>
                                </li>


                            </ul>
                        </div>



                        <?php
                        $status = "OK"; //initial status
                        $msg = "";
                        if (isset($_POST['save'])) {
                            $date = mysqli_real_escape_string($con, $_POST['date']);
                            $finish_date = 'Ongoing';
                            $feed_name = mysqli_real_escape_string($con, $_POST['feed_name']);
                            $quantity = mysqli_real_escape_string($con, $_POST['quantity']);
                            $amount = mysqli_real_escape_string($con, $_POST['amount']);
                            $raw_amount = preg_replace("/[^0-9]/", "", $amount);
                            $note = mysqli_real_escape_string($con, $_POST['note']);
                            $expenses_id = 'exp' . rand(min: 000, max: 999);

                            if ($status == "OK") {
                                $qb = mysqli_query($con, "INSERT INTO feed (user_id, expenses_id, date, finish_date, feed_name, quantity, amount, raw_amount, note) VALUES ('$user_id', '$expenses_id', '$date', '$finish_date', '$feed_name', '$quantity', '$amount', '$raw_amount', '$note')");

                                if ($qb) {
                                    $errormsg = "
<div class='alert alert-success alert-dismissible alert-outline fade show'>
                 Feed has been added successfully.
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
                                                        name="date" placeholder="Enter Date" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Feed Name</label>
                                                    <input type="text" class="form-control" id="firstnameInput"
                                                        name="feed_name" placeholder="Enter Feed Name" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Quantity</label>
                                                    <input type="text" class="form-control" id="firstnameInput"
                                                        name="quantity" placeholder="Enter Quantity (e.g 6bags, 1ton)" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Feed Cost</label>
                                                    <input type="text" class="form-control" id="nairaInput" id="firstnameInput"
                                                        name="amount" placeholder="Enter Vaccination Cost">

                                                </div>
                                            </div>
                                             <div class="col-lg-12">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Notes</label>
                                                    <input type="text" class="form-control" id="firstnameInput"
                                                        name="note" placeholder="Enter Note">
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="hstack gap-1 justify-content-center">
                                                    <button type="submit" name="save" class="btn btn-primary" style="width: 100%;">Add
                                                        Feed</button>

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