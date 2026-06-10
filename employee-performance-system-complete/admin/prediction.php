<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

$employees = $conn->query("
SELECT *
FROM employees
ORDER BY full_name
");

$excellent = 0;
$good = 0;
$average = 0;
$poor = 0;

$employeeData = [];

while($emp = $employees->fetch_assoc()){

    $empId = $emp['id'];

    /* Attendance */

    $totalAttendance = $conn->query("
    SELECT COUNT(*) total
    FROM attendance
    WHERE employee_id='$empId'
    ")->fetch_assoc()['total'];

    $presentAttendance = $conn->query("
    SELECT COUNT(*) total
    FROM attendance
    WHERE employee_id='$empId'
    AND status='Present'
    ")->fetch_assoc()['total'];

    $attendancePercent = 0;

    if($totalAttendance > 0){
        $attendancePercent =
        ($presentAttendance / $totalAttendance) * 100;
    }

    /* Tasks */

    $totalTasks = $conn->query("
    SELECT COUNT(*) total
    FROM tasks
    WHERE employee_id='$empId'
    ")->fetch_assoc()['total'];

    $completedTasks = $conn->query("
    SELECT COUNT(*) total
    FROM tasks
    WHERE employee_id='$empId'
    AND status='Completed'
    ")->fetch_assoc()['total'];

    $taskPercent = 0;

    if($totalTasks > 0){
        $taskPercent =
        ($completedTasks / $totalTasks) * 100;
    }

    /* Experience Score */

    $experienceScore = min($emp['experience'] * 10, 100);

    /* AI Score */

    $performanceScore =
    ($attendancePercent * 0.4) +
    ($taskPercent * 0.4) +
    ($experienceScore * 0.2);

    if($performanceScore >= 85){

        $prediction = "Excellent Performer";
        $excellent++;

    }elseif($performanceScore >= 70){

        $prediction = "Good Performer";
        $good++;

    }elseif($performanceScore >= 50){

        $prediction = "Average Performer";
        $average++;

    }else{

        $prediction = "Needs Improvement";
        $poor++;
    }

    $employeeData[] = [
        'name' => $emp['full_name'],
        'attendance' => round($attendancePercent,1),
        'task' => round($taskPercent,1),
        'score' => round($performanceScore,1),
        'prediction' => $prediction
    ];
}

usort($employeeData, function($a,$b){
    return $b['score'] <=> $a['score'];
});

$totalEmployees = count($employeeData);
?>

<!DOCTYPE html>
<html>
<head>

<title>AI Performance Prediction</title>

<meta charset="UTF-8">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    background:#f4f7fc;
}

.card-box{
    color:white;
    border-radius:15px;
    padding:20px;
}

.table-box{
    background:white;
    padding:20px;
    border-radius:15px;
    margin-top:20px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

</style>

</head>

<body>

<div class="container mt-4">

<h2>AI Employee Performance Prediction</h2>

<div class="row mb-4">

<div class="col-md-3">
<div class="card-box bg-primary">
<h6>Total Employees</h6>
<h2><?php echo $totalEmployees; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card-box bg-success">
<h6>Excellent</h6>
<h2><?php echo $excellent; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card-box bg-info">
<h6>Good</h6>
<h2><?php echo $good; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card-box bg-danger">
<h6>Needs Improvement</h6>
<h2><?php echo $poor; ?></h2>
</div>
</div>

</div>

<div class="row">

<div class="col-md-6">

<div class="table-box">

<h4>Performance Distribution</h4>

<canvas id="performanceChart"></canvas>

</div>

</div>

<div class="col-md-6">

<div class="table-box">

<h4>Performance Formula</h4>

<p>
Attendance Weight = 40%
</p>

<p>
Task Completion Weight = 40%
</p>

<p>
Experience Weight = 20%
</p>

<p>
Performance Score =
(Attendance × 0.4) +
(Task × 0.4) +
(Experience × 0.2)
</p>

</div>

</div>

</div>

<div class="table-box">

<h4>Employee Predictions</h4>

<table class="table table-bordered table-hover">

<tr>
<th>Employee</th>
<th>Attendance %</th>
<th>Task %</th>
<th>Performance Score</th>
<th>Prediction</th>
</tr>

<?php foreach($employeeData as $emp){ ?>

<tr>

<td><?php echo $emp['name']; ?></td>

<td><?php echo $emp['attendance']; ?>%</td>

<td><?php echo $emp['task']; ?>%</td>

<td><?php echo $emp['score']; ?></td>

<td>

<?php

if($emp['score'] >= 85){

echo "<span class='badge bg-success'>Excellent Performer</span>";

}elseif($emp['score'] >= 70){

echo "<span class='badge bg-primary'>Good Performer</span>";

}elseif($emp['score'] >= 50){

echo "<span class='badge bg-warning'>Average Performer</span>";

}else{

echo "<span class='badge bg-danger'>Needs Improvement</span>";

}
?>

</td>

</tr>

<?php } ?>

</table>

</div>

<div class="table-box">

<h4>🏆 Top 10 Employees</h4>

<table class="table table-striped">

<tr>
<th>Rank</th>
<th>Employee</th>
<th>Score</th>
</tr>

<?php

$rank = 1;

foreach(array_slice($employeeData,0,10) as $emp){

?>

<tr>

<td><?php echo $rank++; ?></td>

<td><?php echo $emp['name']; ?></td>

<td><?php echo $emp['score']; ?></td>

</tr>

<?php } ?>

</table>

</div>

<br>

<a href="dashboard.php" class="btn btn-secondary">
Back to Dashboard
</a>

</div>

<script>

new Chart(
document.getElementById('performanceChart'),
{
type:'doughnut',
data:{
labels:[
'Excellent',
'Good',
'Average',
'Needs Improvement'
],
datasets:[{
data:[
<?php echo $excellent; ?>,
<?php echo $good; ?>,
<?php echo $average; ?>,
<?php echo $poor; ?>
]
}]
}
}
);

</script>

</body>
</html>