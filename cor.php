<?php

    require('databases/config/db.config.php');

    include('header.php');

?>
    <div class="wrapper p-3">
        <!-- Main Content Here -->
        <section class="content">
            <div class="container-fluid">
                <div class="row card p-2">
                    <div class="col-12 col-sm-12">
                        <div class="row float-right mt-2">
                            <div class="col-12 col-sm-12">
                                <button type="button" class="btn btn-success" id="printButton"><i class="fas fa-print mr-2"></i> Print</button>
                            </div>
                        </div>
                        <div class="row p-4 mt-4">
                            <div class="col-12 col-sm-12 text-uppercase text-center font-bold p-1">
                                <img src="public/dist/img/header.png"/>
                            </div>
                        </div>
                        
                        <div class="row p-4">
                            <div class="col-12 col-sm-12 text-uppercase text-center font-bold p-1">
                                <h4><b>SCHOOL ENROLLMENT CERTIFICATE</b></h6>
                            </div>
                        </div>
                        <div class="row p-2">
                            <div class="col-12 col-sm-12 text-justify p-1">
                                <h4>This is to certify <b class="font-underline"><?php echo $_GET['fullname']?></b>with LRN <b><?php echo $_GET['lrn_no']?></b> is a student currently enrolled in this school as <b><?php echo $_GET['grade_section']?></b> for School Year <?php echo $_GET['school_year']?> Furthermore, the school implements the NO COLLECTION POLICY.</h4>
                                <br/><br/>
                                <h4>This certification is issued upon the request of the person concerned for whatever legal purpose it may serve her/him best.</h4>
                                <br/><br/>
                                <h4>Issued this <?php echo date('jS', strtotime($_GET['issued_date'])) ?> day of <?php echo date('F', strtotime($_GET['issued_date'])) ?></h4>
                            </div>
                        </div>

                        <div class="row p-2 mt-5 text-center">
                            <div class="col-12 col-sm-4 text-bold p-1">
                                
                            </div>
                        </div>

                        <div class="row p-2 mt-5 text-center">
                            <div class="col-12 col-sm-4 text-bold p-1">
                                
                            </div>
                        </div>

                        <div class="row p-2 mt-5 text-center">
                            <div class="col-12 col-sm-4 text-bold p-1">
                                
                            </div>
                        </div>

                        <div class="row p-2 mt-5 text-center">
                            <div class="col-12 col-sm-4 text-bold p-1">
                                
                            </div>
                        </div>

                        <div class="row p-2 mt-5 text-center">
                            <div class="col-12 col-sm-4 text-bold p-1">
                                
                            </div>
                        </div>

                        <div class="row p-2 mt-5 text-center">
                            <div class="col-12 col-sm-4 text-bold p-1">
                                
                            </div>
                        </div>

                        <div class="row p-2 mt-5 text-center">
                            <div class="col-12 col-sm-4 text-bold p-1">
                                
                            </div>
                        </div>

                        <div class="row p-2 mt-5 text-center">
                            <div class="col-12 col-sm-4 text-bold p-1">
                                
                            </div>
                            <div class="col-12 col-sm-4 text-bold p-1">
                            
                            </div>
                            <div class="col-12 col-sm-4 text-bold p-1">
                                <hr/>
                                <h4>SHENA LYN P. GARCIA</h4>
                                <h5>School Registrar</h5>
                            </div>
                        </div>

                        <div class="row p-2 mt-5 text-left text-muted">
                            <div class="col-12 col-sm-4 text-bold p-1">
                                <h5>Not valid without dry seal and documentary stamp</h5>
                            </div>
                        </div>

                        <!-- <div class="row p-5">
                            <div class="col-12 col-sm-12 text-uppercase text-center font-bold p-3">
                                <h6><b>I hereby certify that the above information given are true and correct of the best of my knowledge and I allow the Department of Education to use my child's details to create and/or update his/her learner profile in the Learning Information System. The information herein shall be treated as confidential in compliance with the Data Privacy Act of 2012.</b></h6>
                            </div>
                        </div> -->
                        <!-- <div class="row">
                            <div class="col-12 col-sm-6 mt-5">
                                <div class="row">
                                    <div class="col-12 col-sm-12">
                                        <hr/>
                                    </div>
                                    <div class="col-12 col-sm-12 text-center">
                                        <label>Signature Over Printed Name of Parents / Guardian</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 mt-5">
                                <div class="row">
                                    <div class="col-12 col-sm-12">
                                        <hr/>
                                    </div>
                                    <div class="col-12 col-sm-12 text-center">
                                        <label>Date</label>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <div class="row p-4">
                            <div class="col-12 col-sm-12 text-uppercase text-center font-bold p-1">
                                <img src="public/dist/img/footer.png"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

<?php include('footer.php'); ?>

<script>
    var printButton = document.getElementById('printButton');
    var originalDisplayStyle = printButton.style.display;

    printButton.addEventListener("click", function() {
        printButton.style.display = 'none'; // Hide the button when clicked
        window.print();

        // Show the button again after a short delay (e.g., 1 second)
        setTimeout(function() {
            printButton.style.display = originalDisplayStyle;
        }, 1000); // Adjust the delay as needed
    });
</script>