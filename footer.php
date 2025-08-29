
    <footer class="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <script>document.write(new Date().getFullYear())</script> © Flodonfarm.
                </div>
                <div class="col-sm-6">
                    <div class="text-sm-end d-none d-sm-block">
                        Design & Develop by Adesco.
                    </div>
                </div>
            </div>
        </div>
    </footer>
</div>
<!-- end main content-->

</div>
<!-- END layout-wrapper -->



<!--start back-to-top-->
<button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
    <i class="ri-arrow-up-line"></i>
</button>
<!--end back-to-top-->

<!-- Theme Settings -->

<!-- JAVASCRIPT -->
<script>
function downloadTableAsExcel(tableId, filename = '') {
  const dataType = 'application/vnd.ms-excel';
  const tableSelect = document.getElementById(tableId);
  const tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');

  // Create a download link
  const downloadLink = document.createElement("a");
  document.body.appendChild(downloadLink);

  if (navigator.msSaveOrOpenBlob) {
    // For IE
    const blob = new Blob(['\ufeff', tableHTML], { type: dataType });
    navigator.msSaveOrOpenBlob(blob, filename);
  } else {
    // For other browsers
    downloadLink.href = 'data:' + dataType + ', ' + tableHTML;
    downloadLink.download = filename;
    downloadLink.click();
  }

  document.body.removeChild(downloadLink);
}
</script>
<script>
    window.addEventListener('load', () => {
        document.getElementById('loading').style.display = 'none';
    });
</script>
 <?php include "chart.php"; ?>
 <?php include "net-spend.php"; ?>
 <script>
        document.getElementById('nairaInput').addEventListener('input', function (e) {
    let value = e.target.value;
    // Remove non-numeric characters
    value = value.replace(/[^0-9]/g, '');
    // Format the number with commas
    if (value.length > 0) {
        value = new Intl.NumberFormat('en-NG').format(value);
    }
    // Add the Naira symbol
    e.target.value = '₦' + value;
});
    </script>
<script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/libs/simplebar/simplebar.min.js"></script>
<script src="assets/libs/node-waves/waves.min.js"></script>
<script src="assets/libs/feather-icons/feather.min.js"></script>
<script src="assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
<script src="assets/js/plugins.js"></script>





<script src="code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

<!--datatable js-->
<script src="cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>

<script src="assets/js/pages/datatables.init.js"></script>




<!-- apexcharts -->
<script src="assets/libs/apexcharts/apexcharts.min.js"></script>

<!-- Vector map-->
<script src="assets/libs/jsvectormap/js/jsvectormap.min.js"></script>
<script src="assets/libs/jsvectormap/maps/world-merc.js"></script>

<!--Swiper slider js-->
<script src="assets/libs/swiper/swiper-bundle.min.js"></script>

<!-- Dashboard init -->
<script src="assets/js/pages/dashboard-ecommerce.init.js"></script>

<!-- App js -->
<script src="assets/js/app.js"></script>
</body>
</html>
