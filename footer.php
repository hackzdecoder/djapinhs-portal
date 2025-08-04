
        <?php 
        
            $current_url_login_class = basename($_SERVER['PHP_SELF']);
            
             if ($current_url_login_class != "login.php" && $current_url_login_class != "enrollee-registration.php" && $current_url_login_class != "alumni-appointment.php" && $current_url_login_class != "cor.php" && $current_url_login_class != "account-settings.php") {
                ?>
                    <footer class="main-footer">
                        <strong>Copyright &copy; <?php date('Y')?> <a href="#">DJAPINHSICT.educ</a>.</strong>
                        All rights reserved.
                        <div class="float-right d-none d-sm-inline-block">
                            <b>Version</b> x.0.1
                        </div>
                    </footer>
                <?php
             }
        
        ?>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->
</body>

<?php $JSVersion = '4.1.28'; ?>

<!-- jQuery -->
<script src="public/plugins/jquery/jquery.min.js?vs=<?php echo $JSVersion ?>"></script>
<!-- jQuery UI 1.11.4 -->
<script src="public/plugins/jquery-ui/jquery-ui.min.js?vs=<?php echo $JSVersion ?>"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>$.widget.bridge('uibutton', $.ui.button)</script>
<!-- Bootstrap -->
<script src="public/plugins/bootstrap/js/bootstrap.bundle.min.js?vs=<?php echo $JSVersion ?>"></script>

<!-- Charts -->
<script src="public/plugins/chart.js/Chart.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/sparklines/sparkline.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/jqvmap/jquery.vmap.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/jqvmap/maps/jquery.vmap.usa.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/jquery-knob/jquery.knob.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/flot/jquery.flot.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/flot/plugins/jquery.flot.resize.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/flot/plugins/jquery.flot.pie.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/uplot/uPlot.iife.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/moment/moment.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/daterangepicker/daterangepicker.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/summernote/summernote-bs4.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js?vs=<?php echo $JSVersion ?>"></script>
<!-- Datatables -->
<script src="public/plugins/datatables/jquery.dataTables.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/datatables-responsive/js/dataTables.responsive.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/datatables-buttons/js/dataTables.buttons.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/datatables-buttons/js/buttons.bootstrap4.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/datatables-buttons/js/buttons.html5.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/datatables-buttons/js/buttons.print.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/datatables-buttons/js/buttons.colVis.min.js?vs=<?php echo $JSVersion ?>"></script>
<!-- JS Zip -->
<script src="public/plugins/jszip/jszip.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/pdfmake/pdfmake.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/pdfmake/vfs_fonts.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/jquery-validation/jquery.validate.min.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/plugins/sweetalert2/swalfirealert2.all.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/dist/js/adminlte.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/dist/js/demo.js?vs=<?php echo $JSVersion ?>"></script>
<script src="public/dist/js/pages/dashboard.js?vs=<?php echo $JSVersion ?>"></script>

</html>