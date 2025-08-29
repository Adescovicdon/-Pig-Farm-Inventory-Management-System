<?php
include "header.php";
$username = $_SESSION['username'];
?>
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
                        <h4 class="mb-sm-0">Dashboard</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboards</a></li>
                                <li class="breadcrumb-item active">Dashboard</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col">

                    <div class="h-100">
                        <div class="row mb-3 pb-1">
                            <div class="col-12">
                                <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                    <div class="flex-grow-1">
                                        <h4 class="fs-16 mb-1">Hey, <?php print $username; ?>!</h4>
                                        <p class="text-muted mb-0">Welcome back to your dashboard.</p>
                                    </div>
                                    <div class="mt-3 mt-lg-0">
                                        <form action="javascript:void(0);">

                                        </form>
                                    </div>
                                </div><!-- end card header -->
                            </div>
                            <!--end col-->
                        </div>
                        <!--end row-->

                        <div class="row h-100">
                            <div class="col-lg-4 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm flex-shrink-0">
                                                <span class="avatar-title bg-light text-primary rounded-circle fs-3">
                                                    <i>📉</i>
                                                </span>
                                            </div>
                                            <?php
                                            //Total Visitors visitors
                                            $income_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from income ");
                                            $income_row = mysqli_fetch_assoc($income_query);
                                            $total_income = $income_row['raw_amount'];
                                            ?>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Total Income</p>
                                                <h4 class=" mb-0"><span class="counter-value" data-target="<?php print $total_income; ?>"></span></h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-lg-4 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm flex-shrink-0">
                                                <span class="avatar-title bg-light text-primary rounded-circle fs-3">
                                                    <i>📉</i>
                                                </span>
                                            </div>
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
                                            <div class="flex-grow-1 ms-3">
                                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"> Total Farm Expenses</p>
                                                <h4 class=" mb-0">₦<span class="counter-value" data-target="<?php print $total_expenses; ?>"></span></h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-lg-4 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm flex-shrink-0">
                                                <span class="avatar-title bg-light text-primary rounded-circle fs-3">
                                                    <i>📉</i>
                                                </span>
                                            </div>
                                            <?php
                                            //Total Visitors visitors
                                            $profitmade = $total_income - $total_expenses;
                                            if ($profitmade > $total_expenses) {
                                                $rate = 'Profit';
                                                $color = 'green';
                                            } else {
                                                $rate = 'Loss';
                                                $color = 'red';
                                            }
                                            ?>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Net Profit/Loss</p>
                                                <h4 class=" mb-0" style="color:<?php print $color; ?>;">₦<span class="counter-value" data-target="<?php print $profitmade; ?>"></span>(<?php print $rate; ?>)</h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->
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
                                            //Total Visitors visitors
                                            $query3 = mysqli_query($con, "SELECT sum(pig_quantity) AS pig_sum from pigs ");
                                            $row = mysqli_fetch_assoc($query3);
                                            $total_pig = $row['pig_sum'];

                                            ?>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"> Total Pigs</p>
                                                <h4 class=" mb-0"><span class="counter-value" data-target="<?php print $total_pig; ?>"></span></h4>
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
                                                    <i>🤰</i>
                                                </span>
                                            </div>
                                            <?php
                                            //Total Visitors visitors
                                            $query3 = mysqli_query($con, "SELECT sum(quantity) AS pregnant_pig from gestation ");
                                            $row = mysqli_fetch_assoc($query3);
                                            $pregnant_pig = $row['pregnant_pig'];

                                            ?>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"> Pregnant Pigs</p>
                                                <h4 class=" mb-0"><span class="counter-value" data-target="<?php print $pregnant_pig; ?>"></span></h4>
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
                                            //Total Visitors visitors
                                            $query3 = mysqli_query($con, "SELECT sum(no_male) AS male_pig from pigs");
                                            $row = mysqli_fetch_assoc($query3);
                                            $male_pig = $row['male_pig'];
                                            ?>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"> Male Pigs</p>
                                                <h4 class=" mb-0"><span class="counter-value" data-target="<?php print $male_pig; ?>"></span></h4>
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
                                            //Total Visitors visitors
                                            $query3 = mysqli_query($con, "SELECT sum(no_female) AS female_pig from pigs");
                                            $row = mysqli_fetch_assoc($query3);
                                            $female_pig = $row['female_pig'];
                                            ?>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"> Female Pigs</p>
                                                <h4 class=" mb-0"><span class="counter-value" data-target="<?php print $female_pig; ?>"></span></h4>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div id="piechart" style="width: 100%; "></div>
                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                        </div>

                    </div> <!-- end .h-100-->

                </div> <!-- end col -->


            </div>

        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
    <?php include "footer.php"; ?>