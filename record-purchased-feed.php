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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Purchased Feed</a></li>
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
                                        <i class="fas fa-home"></i> Record Purchase Feed
                                    </a>
                                </li>


                            </ul>
                        </div>



                        <?php
                        $status = "OK"; //initial status
                        $msg = "";
                        if (isset($_POST['save'])) {
                            $feed_type = mysqli_real_escape_string($con, $_POST['feed_type']);
                            $purchased_date = mysqli_real_escape_string($con, $_POST['purchased_date']);
                            $quantity = mysqli_real_escape_string($con, $_POST['quantity']);
                            $finish_date = mysqli_real_escape_string($con, $_POST['finish_date']);
                            $feed_cost = mysqli_real_escape_string($con, $_POST['feed_cost']);
                            $supplier = mysqli_real_escape_string($con, $_POST['supplier']);
                            $note = mysqli_real_escape_string($con, $_POST['note']);
                            $expenses_id= 'exp' . rand(min:000, max:999);

                            if ($status == "OK") {
                                $qb = mysqli_query($con, "INSERT INTO purchased_feed (user_id, expenses_id, feed_type, purchased_date, quantity, finish_date, feed_cost, supplier, note) VALUES ('$user_id', '$expenses_id','$feed_type', '$purchased_date', '$quantity', '$finish_date', '$feed_cost', '$supplier', '$note')");

                                if ($qb) {
                                    $errormsg = "
<div class='alert alert-success alert-dismissible alert-outline fade show'>
                  Purchased Record has been added successfully.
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
                                                    <label for="firstnameInput" class="form-label">Feed Type</label>
                                                    <select class="form-control" id="default-01" name="feed_type">
                                                        <option value="">Select Feed type</option>
                                                        <?php
                                                        $q = "SELECT * FROM  feed where user_id = '$user_id' ORDER BY id DESC";
                                                        $r123 = mysqli_query($con, $q);

                                                        while ($ro = mysqli_fetch_array($r123)) {
                                                            // $id = "$ro[id]";
                                                            $feed_type = "$ro[feed_type]";

                                                        ?>
                                                            <option value="<?php print "$feed_type" ?>"><?php print "$feed_type" ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select required>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Purchase Date</label>
                                                    <input type="datetime-local" class="form-control" id="firstnameInput"
                                                        name="purchased_date" placeholder="Enter Purchased Date">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Quantity Bought (kg)</label>
                                                    <input type="text" class="form-control" id="firstnameInput"
                                                        name="quantity" placeholder="Quantity Bought e.g 500kg">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Finish Date</label>
                                                    <input type="text" class="form-control" id="firstnameInput" value="Ongoing"
                                                        name="finish_date" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Feed Cost</label>

                                                        <input type="text" class="form-control amount-input" id="nairaInput"
                                                            name="feed_cost" placeholder="Enter Feed Cost">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Supplier</label>
                                                    <input type="text" class="form-control" id="firstnameInput"
                                                        name="supplier" placeholder="Enter Feed Cost">
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Notes</label>
                                                    <textarea class="form-control" name="note" placeholder="Add Note if any..." rows="3"></textarea>
                                                  
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="hstack gap-1 justify-content-end">
                                                    <button type="submit" name="save" class="btn btn-primary" >Add
                                                     Purchased Feed Record </button>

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