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
                        <h4 class="mb-sm-0">Expenses Record</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">All</a></li>
                                <li class="breadcrumb-item active">Expenses</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col">
                    <div class="row h-100">

                        <div class="col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-light text-primary rounded-circle fs-3">
                                                <i>🐖</i>
                                            </span>
                                        </div>
                                        <?php
                                        $feed_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from feed ");
                                        $feed_row = mysqli_fetch_assoc($feed_query);
                                        $feed_expenses = $feed_row['raw_amount'];
                                        ?>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"> Total Feeding</p>

                                            <h6 class=" mb-0">₦ <span class="counter-value" data-target="<?php print $feed_expenses ?>"></span></h6>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-light text-primary rounded-circle fs-3">
                                                <i>🐖</i>
                                            </span>
                                        </div>
                                        <?php
                                        $vaccine_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from vaccination");
                                        $vacine_row = mysqli_fetch_assoc($vaccine_query);
                                        $vacine_expenses = $vacine_row['raw_amount'];
                                        ?>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"> Vaccines</p>

                                            <h6 class=" mb-0">₦<span class="counter-value" data-target="<?php print $vacine_expenses ?>"></span></h6>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-light text-primary rounded-circle fs-3">
                                                <i>🐖</i>
                                            </span>
                                        </div>
                                        <?php
                                        $animal_stocking_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from expenses  WHERE category='Animal Stockings'");
                                        $animal_stocking_row = mysqli_fetch_assoc($animal_stocking_query);
                                        $animal_stocking = $animal_stocking_row['raw_amount'];
                                        ?>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"> Animal Stockings</p>

                                            <h6 class=" mb-0">₦<span class="counter-value" data-target="<?php print $animal_stocking ?>"></span></h6>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-light text-primary rounded-circle fs-3">
                                                <i>🐖</i>
                                            </span>
                                        </div>
                                        <?php
                                       $equipment_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from expenses WHERE  category='Equipment'");
                                        $equipment_row = mysqli_fetch_assoc($equipment_query);
                                        $equipment = $equipment_row['raw_amount'];
                                        ?>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"> Equipments</p>

                                            <h6 class=" mb-0">₦<span class="counter-value" data-target="<?php print $equipment ?>"></span></h6>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-light text-primary rounded-circle fs-3">
                                                <i>🐖</i>
                                            </span>
                                        </div>
                                        <?php
                                          $petrol_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from expenses WHERE  category='Petrol'");
                                        $petrol_row = mysqli_fetch_assoc($petrol_query);
                                        $petrol = $petrol_row['raw_amount'];
                                        ?>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"> Petrol</p>

                                            <h6 class=" mb-0">₦<span class="counter-value" data-target="<?php print $petrol ?>"></span></h6>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-light text-primary rounded-circle fs-3">
                                                <i>🐖</i>
                                            </span>
                                        </div>
                                        <?php
                                        $salary_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from expenses WHERE  category='Salary'");
                                        $salary_row = mysqli_fetch_assoc($salary_query);
                                        $salary = $salary_row['raw_amount'];
                                        ?>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"> Salary</p>

                                            <h6 class=" mb-0">₦<span class="counter-value" data-target="<?php print $salary ?>"></span></h6>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                         <div class="col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-light text-primary rounded-circle fs-3">
                                                <i>🐖</i>
                                            </span>
                                        </div>
                                        <?php
                                     $miscellaneous_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from expenses WHERE  category='Miscellaneous'");
                                        $miscellaneous_row = mysqli_fetch_assoc($miscellaneous_query);
                                        $miscellaneous = $miscellaneous_row['raw_amount'];
                                        ?>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"> Miscellaneous</p>

                                            <h6 class=" mb-0">₦<span class="counter-value" data-target="<?php print $miscellaneous ?>"></span></h6>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Expenses Breakdown</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                <thead>
                                    <tr>

                                        <th data-ordering="false">Date</th>
                                        <th data-ordering="false">Name</th>
                                        <th data-ordering="false">Category</th>
                                        <th data-ordering="false">Amount (₦)</th>
                                        <th data-ordering="false">Description</th>

                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>


                                    <?php
                                    $q = "SELECT * FROM  expenses where user_id = '$user_id' ORDER BY id DESC";


                                    $r123 = mysqli_query($con, $q);

                                    while ($ro = mysqli_fetch_array($r123)) {

                                        $id = "$ro[id]";
                                        $date = "$ro[expenses_date]";
                                        $Category = "$ro[category]";
                                        $Description = "$ro[description]";
                                        $Amount  = "$ro[amount]";
                                        $exp_id  = "$ro[expenses_id]";
                                        print "<tr>

				 
				  <td>
				  $date
				  </td>
                  <td>
				  $Category
				  </td>
                  <td>
				  $Category
				  </td>
                    <td>
				  $Amount
				  </td>
                  <td>
				  $Description
				  </td>
                

          <td>
                                                    <div class='dropdown d-inline-block'>
                                                        <button class='btn btn-soft-secondary btn-sm dropdown' type='button' data-bs-toggle='dropdown' aria-expanded='false'>
                                                            <i class='ri-more-fill align-middle'></i>
                                                        </button>
                                                        <ul class='dropdown-menu dropdown-menu-end'>

                                                            <li><a href='editexpenses.php?id=$id' class='dropdown-item edit-item-btn'><i class='ri-pencil-fill align-bottom me-2 text-muted'></i> Edit</a></li>
                                                            <li>
                                                                <a href='deletexpenses.php?id=$id' class='dropdown-item remove-item-btn'>
                                                                    <i class='ri-delete-bin-fill align-bottom me-2 text-muted'></i> Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>


				  </tr>";
                                    }
                                    ?>
                                    <?php
                                    $q = "SELECT * FROM  feed  ORDER BY id DESC";


                                    $r123 = mysqli_query($con, $q);

                                    while ($ro = mysqli_fetch_array($r123)) {

                                        $id = "$ro[id]";
                                        $fdate = "$ro[date]";
                                        $feed_name = "$ro[feed_name]";
                                        $fcategory = 'Feeding';
                                        $fquantity = "$ro[quantity]";
                                        $famount  = "$ro[amount]";
                                        $fnote  = "$ro[note]";




                                        print "<tr>

				  <td>
				  $fdate
				  </td>
                  <td>
				  $feed_name
				  </td>
                  <td>
				  $fcategory
				  </td>
                   <td>
				  $famount
				  </td>
                  <td>
				  $fquantity
				  </td>
<td>
 <div class='hstack gap-1 justify-content-center'>
                                                    <a href='feed' name='add' class='btn btn-primary'>Edit Feed</a>
</td>

				  </tr>";
                                    }
                                    ?>
                                    <?php
                                    $q = "SELECT * FROM  vaccination  ORDER BY id DESC";


                                    $r123 = mysqli_query($con, $q);

                                    while ($ro = mysqli_fetch_array($r123)) {

                                        $id = "$ro[id]";
                                        $vaccination_date = "$ro[vaccination_date]";
                                        $vaccine_name = "$ro[vaccine_name]";
                                        $vcategory = 'Vaccine';
                                        $vdosage = 'dosage';
                                        $vamount = "$ro[amount]";
                                        $vnote  = "$ro[note]";




                                        print "<tr>

				  <td>
				  $vaccination_date
				  </td>
                  <td>
				  $vaccine_name
				  </td>
                  <td>
				  $vcategory
				  </td>
                   <td>
				  $vamount
				  </td>
                  <td>
				  $vnote
				  </td>
<td>
 <div class='hstack gap-1 justify-content-center'>
                                                    <a href='vaccination' name='add' class='btn btn-primary'>Edit Vaccine</a>
</td>

				  </tr>";
                                    }
                                    ?>
                                    <tr>
                                        <?php
                                        $feed_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from feed ");
                                        $feed_row = mysqli_fetch_assoc($feed_query);
                                        $feed_expenses = $feed_row['raw_amount'];

                                        $vaccine_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from vaccination");
                                        $vacine_row = mysqli_fetch_assoc($vaccine_query);
                                        $vacine_expenses = $vacine_row['raw_amount'];

                                        $expenses_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from expenses");
                                        $expences_row = mysqli_fetch_assoc($expenses_query);
                                        $expenses = $expences_row['raw_amount'];

                                        $total_expenses = $feed_expenses + $vacine_expenses + $expenses;
                                        ?>
                                        <td></td>
                                        <td></td>
                                        <td>
                                            <h4 style="font-weight: 800;">TOTAL</h4>
                                        </td>
                                        <td style="font-weight: 700;">
                                            <h4 class=" mb-0">₦<span class="counter-value" style="font-weight: 700;" data-target="<?php print $total_expenses; ?>"></span></h4>
                                        </td>

                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!--end col-->
            </div><!--end row-->




        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    <?php include "footer.php"; ?>