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
                        <h4 class="mb-sm-0">Pig</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">All</a></li>
                                <li class="breadcrumb-item active">Pig</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col">
                    <div class="row h-100">
                        <?php

                        $q = "SELECT * FROM  breed WHERE pig_breed != 'Piglets'ORDER BY id ASC";
                        $r123 = mysqli_query($con, $q);
                        while ($ro = mysqli_fetch_array($r123)) {
                            $pig_breed = "$ro[pig_breed]";
                        ?>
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
                                            $malequery = mysqli_query($con, "SELECT sum(no_male) AS no_male from pigs WHERE pig_breed='$pig_breed'");
                                            $malerow = mysqli_fetch_assoc($malequery);
                                            $male_pig = $malerow['no_male'];

                                            $femalequery = mysqli_query($con, "SELECT sum(no_female) AS no_female from pigs WHERE pig_breed='$pig_breed'");
                                            $femalerow = mysqli_fetch_assoc($femalequery);
                                            $female_pig = $femalerow['no_female'];
                                            ?>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"> <?php print $pig_breed; ?></p>
                                                <h6 class=" mb-0">Male: <span class="counter-value" data-target="<?php print $male_pig ?>"></span></h6>
                                                <h6 class=" mb-0">Female: <span class="counter-value" data-target="<?php print $female_pig ?>"></span></h6>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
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
                                            $pigletquery = mysqli_query($con, "SELECT sum(pig_quantity) AS pig_quantity from piglet WHERE pig_breed='Piglets'");
                                            $pigleterow = mysqli_fetch_assoc($pigletquery);
                                            $piglet = $pigleterow['pig_quantity'];

                                            $pigletsquery = mysqli_query($con, "SELECT sum(pig_quantity) AS pig_quantity from piglet");
                                            $pigletsrow = mysqli_fetch_assoc($pigletsquery);
                                            $piglets = $pigletsrow['pig_quantity'];
                                            $totalpiglet= $piglet + $piglets;
                                            ?>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"> Piglet</p>
                                               
                                                <h6 class=" mb-0"> <span class="counter-value" data-target="<?php print $totalpiglet ?>"></span></h6>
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
                            <h5 class="card-title mb-0">Pig List</h5>
                        </div>
                        <div class="card-body">
                            <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                <thead>
                                    <tr>

                                        <th data-ordering="false">Pig</th>
                                        <th>Pig Tag No</th>
                                        <th>Breed</th>
                                        <th>No of Male</th>
                                        <th>No of Female</th>
                                        <th>No of Pig</th>
                                        <th>Arrival Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>


                                    <?php
                                    $q = "SELECT * FROM  pigs ORDER BY id ASC";


                                    $r123 = mysqli_query($con, $q);

                                    while ($ro = mysqli_fetch_array($r123)) {

                                        $id = "$ro[id]";
                                        $pig_tag_no = "$ro[pig_tag_no]";
                                        $pig_picture = "$ro[pig_picture]";
                                        $pig_breed = "$ro[pig_breed]";
                                        $quantity = "$ro[pig_quantity]";
                                        $no_male = "$ro[no_male]";
                                        $no_female = "$ro[no_female]";
                                        $pig_arrival_date = "$ro[pig_arrival_date]";

                                        print "<tr>
 <td>
  <img src='uploads/pig/$pig_picture' alt='img' style='height:150px; width: 150px; border-radius:100%;'>
  </td>
				  <td>
				  $pig_tag_no
				  </td>
                  <td>
				  $pig_breed
				  </td>
              
				  <td>
				  $no_male
				  </td>
                  <td>
				  $no_female
				  </td>
                  <td>
				  $quantity
				  </td>
                  <td>
				  $pig_arrival_date
				  </td>

          <td>
                                                    <div class='dropdown d-inline-block'>
                                                        <button class='btn btn-soft-secondary btn-sm dropdown' type='button' data-bs-toggle='dropdown' aria-expanded='false'>
                                                            <i class='ri-more-fill align-middle'></i>
                                                        </button>
                                                        <ul class='dropdown-menu dropdown-menu-end'>

                                                            <li><a href='editpig.php?id=$id' class='dropdown-item edit-item-btn'><i class='ri-pencil-fill align-bottom me-2 text-muted'></i> Edit</a></li>
                                                            <li>
                                                                <a href='deletepig.php?id=$id' class='dropdown-item remove-item-btn'>
                                                                    <i class='ri-delete-bin-fill align-bottom me-2 text-muted'></i> Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>


				  </tr>";
                                    }
                                    ?>




                                </tbody>

                            </table>
                        </div>
                    </div>
                </div><!--end col-->
            </div><!--end row-->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Piglet List</h5>
                        </div>
                        <div class="card-body">
                            <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Piglet Id</th>
                                        <th>No of Pigs that Gave Birth</th>
                                        <th>No Of Piglet</th>
                                        <th>Total No of Piglet</th>
                                        <th>Date of Birth</th>
                                        <th>Description</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>


                                    <?php
                                    $q = "SELECT * FROM  piglet ORDER BY id DESC";


                                    $r123 = mysqli_query($con, $q);

                                    while ($ro = mysqli_fetch_array($r123)) {

                                        $id = "$ro[id]";
                                        $piglet_id = "$ro[piglet_id]";
                                        $no_pig = "$ro[no_pig]";
                                        $no_piglet = "$ro[no_piglet]";
                                        $pig_quantity = "$ro[pig_quantity]";
                                        $date_of_birth = "$ro[date_of_birth]";
                                        $description = "$ro[description]";

                                        print "<tr>
				  <td>
				  $piglet_id
				  </td>
                  <td>
				  $no_pig
				  </td>
              
				  <td>
				  $no_piglet
				  </td>
				<td>
				  $pig_quantity
				  </td>
                  <td>
				  $date_of_birth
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

                                                            <li><a href='editpiglet.php?id=$id' class='dropdown-item edit-item-btn'><i class='ri-pencil-fill align-bottom me-2 text-muted'></i> Edit</a></li>
                                                            <li>
                                                                <a href='deletepiglet.php?id=$id' class='dropdown-item remove-item-btn'>
                                                                    <i class='ri-delete-bin-fill align-bottom me-2 text-muted'></i> Delete
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>


				  </tr>";
                                    }
                                    ?>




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