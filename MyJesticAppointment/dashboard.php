<?php
require_once('staff_auth.php'); // this handles the session check
require_once('config.php');

//get num of servicetype
$total_service = $conn->query("SELECT COUNT(*) FROM servicetype")->fetch_row()[0];
//get num of appointment 
$total_apointment = $conn ->query("SELECT COUNT(*) FROM appointment") -> fetch_row()[0];
//get num of staff
$total_staff = $conn ->query("SELECT COUNT(*) FROM staff") -> fetch_row()[0];
// Get current month data for calendar
$currentMonth = date('m');
$currentYear = date('Y');
$monthName = date('F Y');
$firstDayOfMonth = date('N', strtotime("$currentYear-$currentMonth-01"));
$daysInMonth = date('t', strtotime("$currentYear-$currentMonth-01"));

// Get appointments for current month
$appointmentsQuery = $conn->prepare("
    SELECT 
        DATE(date_time) AS date,
        COUNT(*) AS count
    FROM appointment
    WHERE YEAR(date_time) = ? AND MONTH(date_time) = ?
    GROUP BY DATE(date_time)
");
$appointmentsQuery->bind_param("ii", $currentYear, $currentMonth);
$appointmentsQuery->execute();
$appointmentsResult = $appointmentsQuery->get_result();

$appointmentsByDate = [];
while ($row = $appointmentsResult->fetch_assoc()) {
    $appointmentsByDate[$row['date']] = $row['count'];
}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Dashboard</title>
        <link rel="shortcut icon" type="image/png" href="image/myjestic_logo.png" /> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="css/styles.css" rel="stylesheet"> 
        <script src="https://kit.fontawesome.com/4f1a48398d.js" crossorigin="anonymous"></script>
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <link href="css/globastyle.css" rel="stylesheet">
    </head>
    <style>
        /*card style */
        .card-service {
            background-color: #D5A4CF;
            border-color: #3a1a5e;
            border-width: 2px;
            height: 100%;
            width: 110%;
        }
        .card-appointment {
            background-color: #FFAAAA;
            border-color: #F16767;
            border-width: 2px;
            height: 100%;
            width: 110%;
        }
        .card-staff {
            background-color: #FFB823;
            border-color: #FF9B17;
            border-width: 2px;
            height: 100%;
            width: 110%;
        }
        .card-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        .card-title {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }
        .card-value {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0;
        }
        .row-equal-height {
            display: flex;
            flex-wrap: wrap;
        }
        .row-equal-height > [class*='col-'] {
            display: flex;
        }
        /* Calendar Styles */
        .dashboard-calendar {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .dashboard-calendar th {
            background-color: #f8f9fa;
            text-align: center;
            padding: 10px;
            border: 1px solid #dee2e6;
        }
        .dashboard-calendar td {
            height: 40px;
            vertical-align: middle;
            text-align: center;
            border: 1px solid #dee2e6;
            position: relative;
        }
        .dashboard-calendar .day-number {
            font-weight: bold;
        }
        .dashboard-calendar .today {
            background-color: #e7f5ff;
            font-weight: bold;
        }
        .dashboard-calendar .has-appointments {
            background-color: #d3f9d8;
        }
        .dashboard-calendar .appointment-count {
            position: absolute;
            bottom: 2px;
            right: 2px;
            font-size: 0.7rem;
            background-color: #0d6efd;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .calendar-container {
            margin-top: 30px;
        }
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
    </style>
    <body> 
       <div class="wrapper">
        <? include "sidebar.php"; ?>
        <div class="main" style="background-color: #f0f0f0;">
            <? include "navigation_header.php"; ?>
            <main class="content px-3 py-2">
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Welcome, <?php echo $_SESSION['staff_name'];?> !</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                    </ol>
                    <div class="row row-equal-height">
                        <!-- Service Card -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card card-service text-white">
                                <div class="card-body d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Total Services</h5>
                                        <p class="card-value"><?= $total_service ?></p>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fa-solid fa-spa card-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Appointment Card -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card card-appointment text-white">
                                <div class="card-body d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Total Appointments</h5>
                                        <p class="card-value"><?= $total_apointment ?></p>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fa-solid fa-clipboard-list card-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Staff Card -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card card-staff text-white">
                                <div class="card-body d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Total Staff</h5>
                                        <p class="card-value"><?= $total_staff ?></p>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fa-solid fa-address-card card-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Appointment Calendar -->
                    <div class="calendar-container">
                        <div class="card">
                            <div class="card-body">
                                <div class="calendar-header">
                                    <h3>Appointments for <?= $monthName ?></h3>
                                    <a href="appointmentList.php" class="btn btn-sm btn-primary">View All Appointments</a>
                                </div>
                                
                                <table class="dashboard-calendar">
                                    <thead>
                                        <tr>
                                            <th>Mon</th>
                                            <th>Tue</th>
                                            <th>Wed</th>
                                            <th>Thu</th>
                                            <th>Fri</th>
                                            <th>Sat</th>
                                            <th>Sun</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $dayCount = 1;
                                        $currentDay = date('j');
                                        
                                        for ($i = 0; $i < 6; $i++) {
                                            echo '<tr>';
                                            for ($j = 1; $j <= 7; $j++) {
                                                if (($i === 0 && $j < $firstDayOfMonth) || ($dayCount > $daysInMonth)) {
                                                    echo '<td></td>';
                                                } else {
                                                    $date = sprintf("%04d-%02d-%02d", $currentYear, $currentMonth, $dayCount);
                                                    $isToday = ($dayCount == $currentDay) ? 'today' : '';
                                                    $hasAppointments = isset($appointmentsByDate[$date]) ? 'has-appointments' : '';
                                                    
                                                    echo '<td class="'.$isToday.' '.$hasAppointments.'">';
                                                    echo '<div class="day-number">'.$dayCount.'</div>';
                                                    
                                                    if (isset($appointmentsByDate[$date])) {
                                                        echo '<div class="appointment-count">'.$appointmentsByDate[$date].'</div>';
                                                    }
                                                    
                                                    echo '</td>';
                                                    $dayCount++;
                                                }
                                            }
                                            echo '</tr>';
                                            
                                            if ($dayCount > $daysInMonth) break;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
       </div>
       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
       <script src="js/scripts.js"></script>
    </body>
</html>