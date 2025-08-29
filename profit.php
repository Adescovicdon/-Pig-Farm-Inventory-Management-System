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
                        <h4 class="mb-sm-0">Profit & Loss</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Financial Report</a></li>
                                <li class="breadcrumb-item active">Profit & Loss</li>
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
                                        <p class="text-muted mb-0">Welcome to your Net Profit/Loss Report.</p>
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
                            <div class="col-lg-12 col-md-12">
                                <div class="card d-flex align-items-center">
                                    
                                           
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
                                           <div id="curve_chart" style="width: 100%; height: 500px"></div>

                                     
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