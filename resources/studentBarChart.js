function percentageStudentEnrolledPerYear(){

    var ticksStyle = {
        fontColor: '#495057',
        fontStyle: 'bold'
    }

    var mode = 'index'
    var intersect = true

    var $studenChart = $('#students-chart')
    
    var studenChart = new Chart($studenChart, {
        type: 'bar',
        data: {
        labels: ['G7', 'G8', 'G9', 'G10'],
        datasets: [
            {
                backgroundColor: '#007bff',
                borderColor: '#007bff',
                data: [<?php $dashboard->total_grade_seven_male()?>, <?php $dashboard->total_grade_eight_male()?>, <?php $dashboard->total_grade_nine_male()?>, <?php $dashboard->total_grade_ten_male()?>, 50, 60, 70, 80, 90, 100]
            },
            {
                backgroundColor: '#ced4da',
                borderColor: '#ced4da',
                data: [<?php $dashboard->total_grade_seven_female()?>, <?php $dashboard->total_grade_eight_female()?>, <?php $dashboard->total_grade_nine_female()?>, <?php $dashboard->total_grade_ten_female()?>, 50, 60, 70, 80, 90, 100]
            }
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
                callback: function (value) {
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