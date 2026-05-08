
<?php 
session_start(); 
include('general.php');

$sql = "SELECT * FROM employee_projects WHERE id = " . $_SESSION['user_id'];
$result = mysqli_query($con ,$sql);
$arr = mysqli_fetch_all($result , MYSQLI_ASSOC); 


$idmp =  $arr[0]['id'];
$idp  =  $arr[0]['project_id'];

$sql2 = "SELECT * FROM projects WHERE id = $idp";
$result2 = mysqli_query($con ,$sql2);
$arr2 = mysqli_fetch_all($result2 , MYSQLI_ASSOC); 

$imp  = $arr2[0]['ImagePath'];
$imnm = $arr2[0]['name'];

$sql3 = "SELECT * FROM tasks WHERE AssignedToEmployeeID = ".$_SESSION['user_id']."  AND ProjectID = $idp";
$result3 = mysqli_query($con ,$sql3);
$arr3 = mysqli_fetch_all($result3 , MYSQLI_ASSOC);




if(isset($_GET['Report'])){
        $Type = $_GET['ReportType'];
        $Descr = $_GET['Description'];
    

  
            
$sql1 = "  INSERT INTO reports (EmployeeProjectID, ReportDate, ReportType, Description )
VALUES
($idmp, ' ". date('Y-m-d') ." ', ' ". $Type . " ',  '" . $Descr . "'); ";
      mysqli_query($con ,$sql1);

        }
      






$totalTasks = count($arr3);
$done=0; $progress=0; $pending=0;







foreach($arr3 as $t){
    if($t['Status']=="Done") $done++;
    elseif($t['Status']=="In Progress") $progress++;
    else $pending++;
}

$percent = $totalTasks>0 ? round(($done/$totalTasks)*100) : 0;







if(isset($_GET['logout'])){
    session_destroy();
    header("Location: e.php");
    exit;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
body{background:#f4f7fb;}

.navbar{background:#113d5d;}

.hero-section{
  border-radius:30px;
  margin:40px auto;
  padding:40px;
  background:white;
  box-shadow:0 20px 60px rgba(0,0,0,0.15);
}

.stat-card{
  background:white;
  padding:20px;
  border-radius:20px;
  text-align:center;
  box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.task-card{
  padding:20px;
  border-radius:18px;
  margin-bottom:20px;
  transition:0.3s;
  box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
.task-card:hover{
  transform:translateY(-8px);
  box-shadow:0 20px 40px rgba(0,0,0,0.2);
}

.hidden-section{
  opacity:0;
  transform:translateY(100px);
  transition:1s;
}
.show-section{
  opacity:1;
  transform:translateY(0);
}



</style>
</head>





<body>

<nav class="navbar fixed-top navbar-dark px-4">


<div>
  <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#logoutMenu">
    <span class="navbar-toggler-icon"></span>
  </button>
</div>  


  <h3 class="text-white ">Worker Project Dashboard</h3>
  <h5 class="text-white">Welcome <?php echo $_SESSION['user_name'] ?></h5>
</nav>











<div class="offcanvas offcanvas-start" id="logoutMenu">

  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Account</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>

  <div class="offcanvas-body">

    <p>Do you want to logout?</p>

    <a href="?logout=1" class="btn btn-danger w-100">
      Logout
    </a>

  </div>

</div>






<br><br><br><br><br><br><br><br>







<section class="container hero-section hidden-section">
<div class="row align-items-center">
  <div class="col-md-5 text-center">
    <img src="<?php echo $imp ?>" class="img-fluid rounded">
  </div>

  <div class="col-md-7">
    <h1><?php echo $imnm ?></h1>
    <h5>Project Progress</h5>

    <div class="progress" style="height:25px;">
      <div class="progress-bar bg-success" style="width:<?php echo $percent ?>%">
        <?php echo $percent ?>%
      </div>
    </div>
  </div>
</div>
</section>






<section class="container hidden-section">
<div class="row text-center">

<div class="col-md-3"><div class="stat-card">
<h3><?php echo $totalTasks ?></h3><p>Total Tasks</p>
</div></div>

<div class="col-md-3"><div class="stat-card">
<h3><?php echo $done ?></h3><p>Done</p>
</div></div>

<div class="col-md-3"><div class="stat-card">
<h3><?php echo $progress ?></h3><p>In Progress</p>
</div></div>

<div class="col-md-3"><div class="stat-card">
<h3><?php echo $pending ?></h3><p>Pending</p>
</div></div>

</div>
</section>


<section class="container hero-section hidden-section">
<h2>My Tasks</h2>

<?php foreach($arr3 as $task){ 
$color="#ffc107";
if($task['Status']=="In Progress") $color="#0d6efd";
if($task['Status']=="Done") $color="#198754";
?>

<div class="task-card" style="border-left:8px solid <?php echo $color ?>;">
  <h4><?php echo $task['name']; ?></h4>
  <p><?php echo $task['Description']; ?></p>
  <b>Status:</b> <?php echo $task['Status']; ?> |
  <b>Priority:</b> <?php echo $task['Priority']; ?>
</div>

<?php } ?>
</section>























<section class="container hero-section hidden-section">
<h2>Submit New Report</h2>

<form method="GET">
<div class="row">

  <div class="col-md-4">
    <label class="form-label">Report Type</label>
    <select name="ReportType" class="form-control" required>
      <option value="">Select type</option>
      <option value="Daily">Daily</option>
      <option value="Weekly">Weekly</option>
      <option value="Monthly">Monthly</option>
      <option value="Progress">Progress</option>
      <option value="Safety">Safety</option>
      <option value="Inspection">Inspection</option>
      <option value="Incident">Incident</option>
    </select>
  </div>

  <div class="col-md-8">
    <label class="form-label">Description</label>
    <textarea name="Description" class="form-control" rows="3" required></textarea>
  </div>

</div>

<br>
<button type="submit" name="Report" class="btn btn-success btn-lg">
Send Report
</button>
</form>

</section>





<script>
const sections = document.querySelectorAll('.hidden-section');
window.addEventListener('scroll', () => {
  sections.forEach(section => {
    const pos = section.getBoundingClientRect().top;
    const screen = window.innerHeight / 1.2;
    if(pos < screen){
      section.classList.add('show-section');
    }
  });
});
</script>

</body>
</html>