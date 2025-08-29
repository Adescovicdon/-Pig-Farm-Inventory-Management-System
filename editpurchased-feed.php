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
                        <h4 class="mb-sm-0">Edit Purchased Feed</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Edit</a></li>
                                <li class="breadcrumb-item active">Purchased Feed</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <?php
            $query = "SELECT * FROM  purchased_feed where id='$todo' ";


            $result = mysqli_query($con, $query);
            $i = 0;
            while ($row = mysqli_fetch_array($result)) {
                $id = "$row[id]";
                $feed_type = "$row[feed_type]";
                $purchased_date = "$row[purchased_date]";
                $quantity = "$row[quantity]";
                $finish_date = "$row[finish_date]";
                $feed_cost = "$row[feed_cost]";
                $supplier = "$row[supplier]";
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
                                        <i class="fas fa-home"></i> Edit Purchased Feed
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
                                $qb = mysqli_query($con, "update purchased_feed set feed_type='$feed_type', purchased_date='$purchased_date', quantity='$quantity', finish_date='$finish_date', feed_cost='$feed_cost', supplier='$supplier', note='$note' where id='$todo'");


                                if ($qb) {
                                    $errormsg = "
<div class='alert alert-success alert-dismissible alert-outline fade show'>
                 Purchased Feed Updated successfully.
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
                                                    <label for="firstnameInput" class="form-label">Feed Type</label>
                                                    <select class="form-control" id="default-01" name="feed_type">
                                                        <option value="<?php print $feed_type ?>"><?php print $feed_type ?></option>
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
                                                    <input type="datetime-local" class="form-control" value="<?php print $purchased_date ?>" id="firstnameInput"
                                                        name="purchased_date" placeholder="Enter Purchased Date">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Quantity Bought (kg)</label>
                                                    <input type="text" class="form-control" id="firstnameInput" value="<?php print $quantity ?>" name="quantity" placeholder="Quantity Bought e.g 500kg">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Finish Date: </label>
                                                    <b class="alert-success"><?php print $finish_date ?></b>
                                                    <input type="datetime-local" class="form-control" id="firstnameInput"
                                                        name="finish_date" >
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Feed Cost</label>
                                                        <input type="text" class="form-control" id="nairaInput" value="<?php print $feed_cost ?>" id="firstnameInput"
                                                            name="feed_cost" placeholder="Enter Feed Cost">
                                                  
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Supplier</label>
                                                    <input type="text" class="form-control" value="<?php print $supplier ?>" id="firstnameInput"
                                                        name="supplier" placeholder="Enter Feed Cost">
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Notes</label>
                                                    <input type="text" class="form-control" value="<?php print $note ?>" id="firstnameInput"
                                                        name="note" placeholder="Add Note if any...">
                                                  
                                                </div>
                                            </div>

                                            <!--end col-->

                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div class="hstack gap-2 justify-content-center" >
                                                    <button type="submit" name="save" class="btn btn-primary" style="width: 100%;">Update Breed</button>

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