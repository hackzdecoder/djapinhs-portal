<?php

session_start();

require('databases/config/db.config.php');
require('app/DashboardController.php');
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
                        <h1 class="text-uppercase">Dashboard</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="index">Home</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main Content Here -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <?php

                    if ($_SESSION['role'] == 0 || $_SESSION['role'] == 1) {
                    ?>
                        <?php
                        if ($_SESSION['role'] == 0) {
                        ?>
                            <div class="col-lg-4">
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h3><?php $dashboard->total_teachers() ?></h3>
                                        <p>No. Teachers </p>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ion-ios-people"></i>
                                    </div>
                                    <!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
                                </div>
                            </div>
                        <?php
                        }
                        if ($_SESSION['role'] == 0 || $_SESSION['role'] == 1) {
                        ?>
                            <div class="col-lg-4">
                                <div class="small-box bg-success">
                                    <div class="inner">
                                        <h3><?php $_SESSION['role'] == 0 ? $dashboard->total_students() : $dashboard->handled_students() ?></h3>
                                        <p>No. Students </p>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ion-ios-people"></i>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    <?php
                    }

                    ?>
                </div>
                <div class="row">
                    <?php
                    if ($_SESSION['role'] == 0 || $_SESSION['role'] == 1) {
                    ?>
                        <div class="col-lg-6">
                            <!-- Donut chart -->
                            <div class="card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-chart-pie"></i>
                                        Percentage of Student Enrolled by Gender
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="position-relative p-3">
                                        <div id="students-donut-chart" style="height: 232px;"></div>
                                    </div>
                                </div>
                                <input type="hidden" value="<?php $dashboard->student_no_males() ?>" id="male_no" />
                                <input type="hidden" value="<?php $dashboard->student_no_females() ?>" id="female_no" />
                                <!-- /.card-body-->
                            </div>
                        </div>
                    <?php
                    }
                    if ($_SESSION['role'] == 0) {
                    ?>
                        <div class="col-lg-6">
                            <!-- Donut chart -->
                            <div class="card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-chart-bar"></i>
                                        Percentage of Student Enrolled per Year Level
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="position-relative p-3">
                                        <canvas id="students-chart" height="200"></canvas>
                                    </div>
                                </div>
                                <div class="d-flex flex-row justify-content-end p-3 mt-n4">
                                    <span class="mr-2">
                                        <i class="fas fa-square text-primary"></i> Male
                                    </span>
                                    <span>
                                        <i class="fas fa-square text-gray"></i> Female
                                    </span>
                                </div>
                                <input type="hidden" value="<?php $dashboard->total_grade_seven_male() ?>" id="grade_seven_male" />
                                <input type="hidden" value="<?php $dashboard->total_grade_eight_male() ?>" id="grade_eight_male" />
                                <input type="hidden" value="<?php $dashboard->total_grade_nine_male() ?>" id="grade_nine_male" />
                                <input type="hidden" value="<?php $dashboard->total_grade_ten_male() ?>" id="grade_ten_male" />
                                <input type="hidden" value="<?php $dashboard->total_grade_seven_female() ?>" id="grade_seven_female" />
                                <input type="hidden" value="<?php $dashboard->total_grade_eight_female() ?>" id="grade_eight_female" />
                                <input type="hidden" value="<?php $dashboard->total_grade_nine_female() ?>" id="grade_nine_female" />
                                <input type="hidden" value="<?php $dashboard->total_grade_ten_female() ?>" id="grade_ten_female" />
                                <!-- /.card-body-->
                            </div>
                        </div>
                    <?php
                    }

                    if ($_SESSION['role'] == 1) {
                    ?>
                        <div class="col-lg-6">
                            <!-- Donut chart -->
                            <div class="card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-chart-bar"></i>
                                        Student Performances
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="position-relative p-3">
                                        <canvas id="performance-chart" height="200"></canvas>
                                    </div>
                                </div>
                                <div class="d-flex flex-row justify-content-end p-3 mt-n4">
                                    <span class="mr-2">
                                        <i class="fas fa-square text-success"></i> Passed
                                    </span>
                                    <span>
                                        <i class="fas fa-square text-danger"></i> Failed
                                    </span>
                                </div>
                                <input type="hidden" value="<?php $dashboard->passing_grade_male() ?>" id="passed_grade_male" />
                                <input type="hidden" value="<?php $dashboard->failed_grade_male() ?>" id="failed_grade_male" />
                                <input type="hidden" value="<?php $dashboard->passing_grade_female() ?>" id="passed_grade_female" />
                                <input type="hidden" value="<?php $dashboard->failed_grade_female() ?>" id="failed_grade_female" />
                                <!-- /.card-body-->
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </section>
    </div>
</div>

<?php include('footer.php'); ?>

<script>
    $(function() {



        /*
         * Custom Label formatter
         * ----------------------
         */

        function labelFormatter(label, series) {
            return '<div style="font-size:13px; text-align:center; padding:2px; color: #fff; font-weight: 600;">' +
                label +
                '<br>' +
                Math.round(series.percent) + '%</div>'
        }

        function percentageStudentEnrolledPerYear() {

            var ticksStyle = {
                fontColor: '#495057',
                fontStyle: 'bold'
            }

            var mode = 'index'
            var intersect = true

            var $studentChart = $('#students-chart')

            var studentChart = new Chart($studentChart, {
                type: 'bar',
                data: {
                    labels: ['G7', 'G8', 'G9', 'G10'],
                    datasets: [{
                            backgroundColor: '#007bff',
                            borderColor: '#007bff',
                            data: [$('#grade_seven_male').val(), $('#grade_eight_male').val(), $('#grade_nine_male').val(), $('#grade_ten_male').val(), 50, 60, 70, 80, 90, 100]
                        },
                        {
                            backgroundColor: '#ced4da',
                            borderColor: '#ced4da',
                            data: [$('#grade_seven_female').val(), $('#grade_eight_female').val(), $('#grade_nine_female').val(), $('#grade_ten_female').val(), 50, 60, 70, 80, 90, 100]
                        },
                    ]
                },
                options: {
                    maintainAspectRatio: false,
                    tooltips: {
                        mode: mode,
                        intersect: intersect
                    },
                    hover: {
                        mode: mode,
                        intersect: intersect
                    },
                    legend: {
                        display: false
                    },
                    scales: {
                        yAxes: [{
                            // display: false,
                            gridLines: {
                                display: true,
                                lineWidth: '4px',
                                color: 'rgba(0, 0, 0, .2)',
                                zeroLineColor: 'transparent'
                            },
                            ticks: $.extend({
                                beginAtZero: true,

                                // Include a dollar sign in the ticks
                                callback: function(value) {
                                    if (value >= 1000) {
                                        value /= 1000
                                        value += '00'
                                    }

                                    return '' + value
                                }
                            }, ticksStyle)
                        }],
                        xAxes: [{
                            display: true,
                            gridLines: {
                                display: false
                            },
                            ticks: ticksStyle
                        }]
                    }
                }
            })

        }

        percentageStudentEnrolledPerYear()

        function percentageStudentEnrolledByGender() {

            var donutData = [{
                    label: 'Male',
                    data: $('#male_no').val(),
                    color: '#3c8dbc'
                },
                {
                    label: 'Female',
                    data: $('#female_no').val(),
                    color: '#FFC0CB'
                },
            ]

            $.plot('#students-donut-chart', donutData, {
                series: {
                    pie: {
                        show: true,
                        radius: 1,
                        innerRadius: 0.4,
                        label: {
                            show: true,
                            radius: 2 / 3,
                            formatter: labelFormatter,
                            threshold: 0.1
                        }

                    }
                },
                legend: {
                    show: false
                }
            })

        }

        percentageStudentEnrolledByGender()

        function performanceChart() {

            var ticksStyle = {
                fontColor: '#495057',
                fontStyle: 'bold'
            }

            var mode = 'index'
            var intersect = true

            var $performanceChart = $('#performance-chart')

            var performanceChart = new Chart($performanceChart, {
                type: 'bar',
                data: {
                    labels: ['Male', 'Female', ],
                    datasets: [{
                            backgroundColor: '#28a745',
                            borderColor: '#28a745',
                            data: [$('#failed_grade_male').val(), $('#passed_grade_female').val(), 70, 80, 90, 100]
                        },
                        {
                            backgroundColor: '#dc3545',
                            borderColor: '#dc3545',
                            data: [$('#passed_grade_male').val(), $('#failed_grade_female').val(), 70, 80, 90, 100]
                        },
                    ]
                },
                options: {
                    maintainAspectRatio: false,
                    tooltips: {
                        mode: mode,
                        intersect: intersect
                    },
                    hover: {
                        mode: mode,
                        intersect: intersect
                    },
                    legend: {
                        display: false
                    },
                    scales: {
                        yAxes: [{
                            // display: false,
                            gridLines: {
                                display: true,
                                lineWidth: '4px',
                                color: 'rgba(0, 0, 0, .2)',
                                zeroLineColor: 'transparent'
                            },
                            ticks: $.extend({
                                beginAtZero: true,

                                // Include a dollar sign in the ticks
                                callback: function(value) {
                                    if (value >= 1000) {
                                        value /= 1000
                                        value += '00'
                                    }

                                    return '' + value
                                }
                            }, ticksStyle)
                        }],
                        xAxes: [{
                            display: true,
                            gridLines: {
                                display: false
                            },
                            ticks: ticksStyle
                        }]
                    }
                }
            })
        }

        performanceChart()

    })
</script>