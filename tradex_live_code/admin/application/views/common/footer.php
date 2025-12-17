<!-- footer -->
            <!-- ============================================================== -->
            <footer class="footer text-center">
                <?php echo date('Y') ?> &copy; 
                    &nbsp;|&nbsp;
                    <a target="_blank" href="https://tradex.market/">TradeX</a> 
            </footer>
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    
    <!-- customizer Panel -->
    <!-- ============================================================== -->
    <div class="chat-windows"></div>
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="<?php echo assets_url(); ?>assets/libs/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="<?php echo assets_url(); ?>assets/libs/popper.js/dist/umd/popper.min.js"></script>
    <script src="<?php echo assets_url(); ?>assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- apps -->
    <script src="<?php echo assets_url(); ?>dist/js/app.min.js"></script>
    <script src="<?php echo assets_url(); ?>dist/js/app.init.mini-sidebar.js"></script>
    <script src="<?php echo assets_url(); ?>dist/js/app-style-switcher.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="<?php echo assets_url(); ?>assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
    <script src="<?php echo assets_url(); ?>assets/extra-libs/sparkline/sparkline.js"></script>
    <!--Wave Effects -->
    <script src="<?php echo assets_url(); ?>dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="<?php echo assets_url(); ?>dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="<?php echo assets_url(); ?>dist/js/custom.min.js"></script>
    <!-- This Page JS -->
    <script src="<?php echo assets_url(); ?>assets/extra-libs/datatables.net/js/jquery.dataTables.min.js"></script>
	
    <script src="<?php echo assets_url(); ?>assets/extra-libs/c3/d3.min.js"></script>
    <script src="<?php echo assets_url(); ?>assets/extra-libs/c3/c3.min.js"></script>
    <script src="<?php echo assets_url(); ?>assets/libs/raphael/raphael.min.js"></script>
    <script src="<?php echo assets_url(); ?>assets/libs/morris.js/morris.min.js"></script>
    <script src="<?php echo assets_url(); ?>dist/js/pages/dashboards/dashboard1.js"></script>
    <script src="<?php echo assets_url(); ?>assets/libs/moment/min/moment.min.js"></script>
    <script src="<?php echo assets_url(); ?>assets/libs/fullcalendar/dist/fullcalendar.min.js"></script>
    <script src="<?php echo assets_url(); ?>dist/js/pages/calendar/cal-init.js"></script>
	<!-- start - This is for export functionality only -->
    
    <!-- <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script> -->
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="<?php echo assets_url(); ?>dist/js/pages/datatable/datatable-advanced.init.js"></script>
    <script src="<?php echo assets_url(); ?>assets/libs/nestable/jquery.nestable.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js" ></script>
	<script src="<?php echo assets_url(); ?>assets/libs/select2/dist/js/select2.full.min.js"></script>
    <script src="<?php echo assets_url(); ?>assets/libs/select2/dist/js/select2.min.js"></script>
    <script src="<?php echo assets_url(); ?>dist/js/pages/forms/select2/select2.init.js"></script>
	<!--<script src="<?php echo assets_url(); ?>assets/libs/Chart.js/dist/Chart.min.js"></script>-->
	<script src="<?php echo assets_url(); ?>assets/libs/morris.js/morris.min.js"></script>
	<script src="<?php echo assets_url(); ?>assets/libs/jquery.repeater/jquery.repeater.min.js"></script>
	<script src="<?php echo assets_url(); ?>assets/extra-libs/jquery.repeater/repeater-init.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script>
    $('.list-group-item').on('click', function() {
	   $('.glyphicon', this)
		 .toggleClass('glyphicon-chevron-right')
		 .toggleClass('glyphicon-chevron-down');
	 });
    </script>
	<script>
        $('#calendar').fullCalendar('option', 'height', 650);
		var SITE_URL = "<?php echo SITE_URL; ?>";
		
    </script>
	
<script>
 $(document).ready(function(){
    $(document).on('click', '.logout', function(e){
      e.preventDefault();
      //var state_id = $(this).attr("data-id");
       swal({
            text: "Are you sure  you want to logout ?",
            icon: "warning",
            buttons:true,
            dangerMode:true,
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes, log me out!",
            cancelButtonText: "No, cancel",
         }).then((result) => {
            if (result) {
               // If the user clicks "Yes," redirect to the logout URL
               window.location.href = "<?php echo SITE_URL; ?>login";
            } else {
               // If the user clicks "No," close the SweetAlert
               swal("Cancelled", "You are still logged in :)", "error");
            }
         });
    })
 })
</script>
</html>