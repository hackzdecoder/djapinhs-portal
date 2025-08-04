<?php

    session_start();

    require('databases/config/db.config.php');
    require('app/AlumniRequestsController.php');
    require('app/OverallEnrolleeController.php');

    if (!isset($_SESSION['user_id'])) {

        header("location:login");
    }

    include('header.php');
    include('navbar.php');
    include('sidebar.php');

?>
    <div class="wrapper">
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="text-uppercase">Alumni Requests</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index">Home</a></li>
                                <li class="breadcrumb-item active">Alumni Requests</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main Content Here -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                        <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title mt-1">Subject Grade Lists</h3>
                                </div>
                                <div class="card-body">
                                    <table id="__lists_of_requests_alumni" class="table table-bordered table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>FULL NAME</th>
                                                <th>EMAIL ADDRESS</th>
                                                <th>DATE APPOINTMENT</th>
                                                <th>ACTIONS</th>
                                            </tr>
                                        </thead>
                                        <tbody><?php $alumni_requests->alumni_requests_lists();?></tbody>
                                    </table>
                                </div>
                            </div>                            
                        </div>
                    </div>                
                </div>
            </section>

        </div>
    </div>

    <div class="modal fade" id="view-request-modal" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Requests Details</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                    <div class="modal-body">
                        <div class="row mb-2">
                            <div class="col-12 col-sm-12">
                                <b>Full Name :</b>
                                <span id="fullname"></span>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-12 col-sm-12">
                                <b>Year Graduated :</b>
                                <span id="year_graduated"></span>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-12 col-sm-12">
                                <b>Email :</b>
                                <span id="email_address"></span>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-12 col-sm-12">
                                <b>Apointment Date :</b>
                                <span id="appoint_date"></span>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-12 col-sm-12">
                                <b>Requests Forms :</b><br/>
                                <ul id="requestList"></ul>
                            </div>
                            <div class="col-12 col-sm-12">
                                <b>Specified Others :</b><br/>
                                <span id="specified_others"></span>
                            </div>
                        </div>
                    </div>                            
                    <div class="modal-footer float-right">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" aria-label="Close"><i class="fas fa-times mr-2"></i> Close</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
    </div>
<?php include('footer.php'); ?>

<script>

    var tableListRequestAlumni = $("#__lists_of_requests_alumni").DataTable({
        "responsive": true, 
        "lengthChange": false, 
        "autoWidth": false, 
        "searching" : true, 
        "sorting" : false,
        "ordering" : false
    })

    $('#__lists_of_requests_alumni').on('click', '.view-alumni', function(){

        tableListRequestAlumni.row($(this).closest('tr')).data();

        var get_url = "app/SubmitAlumniRequestController"

        $.ajax({
            type: "POST",
            url: get_url,
            data: {
                view_requests_form : $(this).attr('id'),
            },
            dataType: 'json',
            cache: false,
            success: function(data) {   
                $('#fullname').text(data.full_name)
                $('#email_address').text(data.email_address)
                $('#appoint_date').text(data.appointment_date)
                $('#year_graduated').text(data.year_graduated)
                $('#specified_others').text(data.specify_others != '' ? data.specify_others : 'None')
                
                var requests = data.requests;
                        
                var requestsArray = requests.split(", ");
                
                var ulElement = document.getElementById("requestList");
                
                requestsArray.forEach(function(request) {
                    var li = document.createElement("li");
                    var text = document.createTextNode(request);
                    li.appendChild(text);
                    ulElement.appendChild(li);
                });
            },
            error: function(error) {
                console.error('Error encountered...')
            }
        })

        $("#view-request-modal").modal({
            backdrop: "static",
            keyboard: true,
            show: true,
        })

    })
</script>