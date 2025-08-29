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
                        <h4 class="mb-sm-0">Income </h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Income</a></li>
                                <li class="breadcrumb-item active">Record</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Income</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                <thead>
                                    <tr>

                                        <th data-ordering="false">Date</th>
                                        <th data-ordering="false">Source</th>
                                        <th data-ordering="false">Amount (₦)</th>
                                        <th data-ordering="false">Description</th>

                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>


                                    <?php
                                    $q = "SELECT * FROM  income where user_id = '$user_id' ORDER BY id ASC";


                                    $r123 = mysqli_query($con, $q);

                                    while ($ro = mysqli_fetch_array($r123)) {

                                        $id = "$ro[id]";
                                        $date = "$ro[date]";
                                        $source = "$ro[source]";
                                        $description = "$ro[description]";
                                        $amount  = "$ro[amount]";
                                        $inc_id  = "$ro[inc_id]";
                                        print "<tr>

				 
				  <td>
				  $date
				  </td>
                  <td>
				  $source
				  </td>
                    <td>
				  $amount
				  </td>
                  <td>
				  $description
				  </td>
                

          <td>
                                                    <div class='dropdown d-inline-block'>
                                                        <button class='btn btn-soft-secondary btn-sm dropdown' type='button' data-bs-toggle='dropdown' aria-expanded='false'>
                                                            <i class='ri-more-fill align-middle'></i>
                                                        </button>
                                                        <ul class='dropdown-menu dropdown-menu-end'>

                                                            <li><a href='editincome.php?id=$id' class='dropdown-item edit-item-btn'><i class='ri-pencil-fill align-bottom me-2 text-muted'></i> Edit</a></li>
                                                            <li>
                                                                <a href='deleteincome.php?id=$id' class='dropdown-item remove-item-btn'>
                                                                    <i class='ri-delete-bin-fill align-bottom me-2 text-muted'></i> Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>


				  </tr>";
                                    }
                                    ?>
                                   
                                    <tr>
                                        <?php
                                        $income_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from income ");
                                        $income_row = mysqli_fetch_assoc($income_query);
                                        $total_income= $income_row['raw_amount'];

                                        ?>
                                        <td></td>
                                        <td>
                                            <h4 style="font-weight: 800;">TOTAL</h4>
                                        </td>
                                        <td style="font-weight: 700;">
                                            <h4 class=" mb-0">₦<span class="counter-value" style="font-weight: 700;" data-target="<?php print $total_income; ?>"></span></h4>
                                        </td>

                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!--end col-->
            </div><!--end row-->

            <div class="row">

                <!--end col-->
                <div class="col-xxl-9">
                    <div class="card mt-xxl-n5">
                        <div class="card-header">
                            <ul class="nav nav-tabs-custom rounded card-header-tabs border-bottom-0" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#personalDetails" role="tab"
                                        aria-selected="false">
                                        <i class="fas fa-home"></i> Record Income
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
                            $inc_id = 'inc' . rand(min: 000, max: 999);

                            if ($status == "OK") {
                                $qb = mysqli_query($con, "INSERT INTO income (user_id, inc_id, date, source, amount, raw_amount, description) VALUES ('$user_id', '$inc_id', '$date', '$source', '$amount', '$raw_amount', '$description')");

                                if ($qb) {
                                    $errormsg = "
<div class='alert alert-success alert-dismissible alert-outline fade show'>
                  Income Record has been added successfully.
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
                                                        name="date" placeholder="Enter Expenses Date">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Source</label>
                                                    <select class="form-control" id="default-01" name="source">
                                                        <option value="">Select Source</option>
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
                                                        Income </button>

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