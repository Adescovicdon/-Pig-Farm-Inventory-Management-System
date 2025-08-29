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
                        <h4 class="mb-sm-0">Feeding Record</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">All</a></li>
                                <li class="breadcrumb-item active">Feeding</li>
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
                            <?php
                            $fromdate = $_POST['fromdate'];
                            $todate = mysqli_real_escape_string($con, $_POST['todate']);
                            $sfromdate = date('l, F j, Y', strtotime($fromdate));
                            $stodate = date('l, F j, Y', strtotime($todate));
                            ?>
                            <h5 class="card-title mb-0">Feeding Record</h5>
                            <marquee behavior="alternate" direction="right">Feeding Report Between <?php echo $sfromdate ?> to <?php echo $stodate ?></marquee>
                        </div>
                         <div class="row m-3">
                            <div class="col-lg-4 ">
                                    <button type="submit" name="save" onclick="window.print()" class="btn btn-primary">Print Feed Record</button>
                            </div>
                            <div class="col-lg-4">
                                    <button type="submit" name="save" onclick="downloadTableAsExcel('example', 'feed-data.xls')" class="btn btn-primary">Excel Feed Record</button>
                            </div>
                             
                        </div>
                        <div class="card-body">
                            <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                <thead>
                                          <th data-ordering="false">Date</th>
                                        <th data-ordering="false">Feed Name</th>
                                        <th data-ordering="false">Quantity</th>
                                        <th data-ordering="false">Amount</th>
                                        <th data-ordering="false">Finish Date</th>
                                        <th data-ordering="false">Note</th>
                                    </tr>
                                </thead>
                                <tbody>


                                    <?php

                                    $todaysdate = date('l, F j, Y');
                                    $q = "SELECT * FROM  feed where user_id = '$user_id' AND date(reg_date) between '$fromdate' and '$todate' ORDER BY id ASC";


                                    $r123 = mysqli_query($con, $q);
                                    $n = 1;

                                    while ($ro = mysqli_fetch_array($r123)) {
                                             $id = "$ro[id]";
                                        $date = "$ro[date]";
                                        $finish_date = "$ro[finish_date]";
                                        $feed_name = "$ro[feed_name]";
                                        $quantity = "$ro[quantity]";
                                        $amount = "$ro[amount]";
                                        $note = "$ro[note]";


                                        print "<tr>
				 
				 <td>
				  $date
				  </td>
                   <td>
				  $feed_name
				  </td>
                   <td>
				  $quantity
				  </td>
                   <td>
				  $amount
				  </td>
                  <td>
				  $finish_date
				  </td>
                   <td>
				  $note
				  </td>


				  </tr>";
                                    }
                                    ?>
                                    <tr>
                                        <?php

                                        $sales_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from feed WHERE user_id = '$user_id' AND date(reg_date) between '$fromdate' and '$todate'");
                                        $sales_row = mysqli_fetch_assoc($sales_query);
                                        $sales = $sales_row['raw_amount'];
                                        ?>
                                        <td></td>
                                        <td></td>
                   
                                        <td>
                                            <h4 style="font-weight: 800;">TOTAL</h4>
                                        </td>
                                        <td style="font-weight: 700;">
                                            <h4 class=" mb-0">₦<span class="counter-value" style="font-weight: 700;" data-target="<?php print $sales; ?>"></span></h4>
                                        </td>

                                    </tr>



                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!--end col-->
            </div><!--end row-->


        </div> <!-- end .h-100-->

    </div> <!-- end col -->
</div>
<!-- container-fluid -->
</div>
<!-- End Page-content -->

<?php include "footer.php"; ?>