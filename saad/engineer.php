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




$sql4 = "SELECT * FROM tasks WHERE ProjectID = ". $idp ;
$result4 = mysqli_query($con ,$sql4);
$arr4 = mysqli_fetch_all($result4 , MYSQLI_ASSOC);




if(isset($_GET['Report'])){
        $Type = $_GET['ReportType'];
        $Descr = $_GET['Description'];
                
$sql1 = "  INSERT INTO reports (EmployeeProjectID, ReportDate, ReportType, Description )
VALUES
($idmp, ' ". date('Y-m-d') ." ', ' ". $Type . " ',  '" . $Descr . "'); ";
      mysqli_query($con ,$sql1);
}
      




if(isset($_POST['updateTask'])){
    $taskID = $_POST['task_id'];
    $newStatus = $_POST['status'];

    $update = "UPDATE tasks SET Status='$newStatus' WHERE id=$taskID";
    mysqli_query($con,$update);

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}








$sqlEmployees = "SELECT employees.id , employees.name 
                 FROM employee_projects 
                 JOIN employees 
                 ON employees.id = employee_projects.id
                 WHERE employee_projects.project_id = $idp";

$resultEmp = mysqli_query($con , $sqlEmployees);
$employees = mysqli_fetch_all($resultEmp , MYSQLI_ASSOC);





if(isset($_POST['addTask'])){

    $taskName   = $_POST['taskName'];
    $desc       = $_POST['taskDesc'];
    $priority   = $_POST['priority'];
    $employeeID = $_POST['employeeID'];

    $today = date("Y-m-d");

    $sqlAddTask = "INSERT INTO tasks 
    (ProjectID, AssignedToEmployeeID, name, Description, StartDate, EndDate, Status, Priority)
    VALUES
    ($idp, $employeeID, '$taskName', '$desc', '$today', '$today', 'Pending', '$priority')";

    mysqli_query($con , $sqlAddTask);
}














$sqlRes = "
SELECT 
    r.id,
    r.name,
    r.ResourceType,
    r.UnitCost,
    SUM(tr.QuantityUsed) AS QuantityUsed
FROM tasks t
LEFT JOIN taskresources tr ON t.id = tr.TaskID
LEFT JOIN resources r ON r.id = tr.ResourceID
WHERE t.ProjectID = $idp
GROUP BY r.id, r.name, r.ResourceType, r.UnitCost
ORDER BY r.ResourceType, r.name
";








$resultRes = mysqli_query($con, $sqlRes);
$arrRes = mysqli_fetch_all($resultRes, MYSQLI_ASSOC);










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

.task-card{
    transition:0.3s;
}
.task-card:hover{
    transform:scale(1.02);
}

.resource-card{
    transition:0.3s;
}
.resource-card:hover{
    transform:scale(1.02);
}



.carousel-control-prev-icon,
.carousel-control-next-icon{
    background-color:#3e6d95;
    border-radius:50%;
    padding:25px;
}

/* اظهار 3 كروت */
.carousel-item .row{
    display:flex;
    justify-content:center;
}

.resource-card{
    width:280px;
    margin:15px;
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


  <h3 class="text-white ">Engineer Project Dashboard</h3>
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
    
  </div>
</div>
</section>



<section class="container hero-section hidden-section">
<h2 class="mb-4">Project Tasks</h2>

<?php foreach($arr4 as $task): 
$color="#ffc107";
if($task['Status']=="In Progress") $color="#0d6efd";
if($task['Status']=="Done") $color="#198754";
?>

<div class="task-card mb-3 p-4"
     style="border-left:8px solid <?php echo $color ?>; cursor:pointer"
     data-bs-toggle="modal"
     data-bs-target="#taskModal<?php echo $task['id']; ?>">

    <div class="d-flex justify-content-between">
        <div>
            <h4><?php echo $task['name']; ?></h4>
            <p class="mb-1"><?php echo $task['Description']; ?></p>
        </div>

        <div class="text-end">
            <span class="badge bg-secondary"><?php echo $task['Priority']; ?></span><br>
            <span class="badge bg-dark"><?php echo $task['Status']; ?></span>
        </div>
    </div>
</div>

<?php endforeach; ?>
</section>





<?php foreach($arr4 as $task): ?>
<div class="modal fade" id="taskModal<?php echo $task['id']; ?>" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title"><?php echo $task['name']; ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <p><b>Description:</b> <?php echo $task['Description']; ?></p>
        <p><b>Priority:</b> <?php echo $task['Priority']; ?></p>
        <p><b>Start:</b> <?php echo $task['StartDate']; ?></p>
        <p><b>End:</b> <?php echo $task['EndDate']; ?></p>

        <hr>

        <h5>Update Status</h5>

        <form method="POST">
          <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">

          <select name="status" class="form-control mb-3">
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Done">Done</option>
          </select>

          <button type="submit" name="updateTask" class="btn btn-success w-100">
            Save Changes
          </button>
        </form>

      </div>

    </div>
  </div>
</div>
<?php endforeach; ?>





<div id="materialsCarousel" class="carousel slide" data-bs-ride="carousel">
  <h2 style="margin:60px;" class="mb-3 mt-5 ">Materials</h2>  
<div class="carousel-inner">

<?php 
$materials = array_filter($arrRes, fn($r)=>$r['ResourceType']=='Material');
$chunks = array_chunk($materials,3);
$first=true;

foreach($chunks as $group):
?>

<div class="carousel-item <?php if($first){echo 'active'; $first=false;} ?>">
  <div class="row justify-content-center">

  <?php foreach($group as $res): ?>
    <div class="resource-card p-4 text-center"
      style="background:white;border-radius:20px;box-shadow:0 15px 35px rgba(0,0,0,0.15);">

      <h4><?php echo $res['name']; ?></h4>
      <span class="badge bg-secondary mb-3"><?php echo $res['ResourceType']; ?></span>
      <hr>
      <h5 class="text-primary">Used: <?php echo $res['QuantityUsed']; ?></h5>
      Unit Cost: <b>$<?php echo $res['UnitCost']; ?></b>

      <div class="mt-3 p-2 rounded bg-dark text-white">
        Total Cost<br>
        <h4>$<?php echo $res['QuantityUsed'] * $res['UnitCost']; ?></h4>
      </div>

    </div>
  <?php endforeach; ?>

  </div>
</div>

<?php endforeach; ?>

</div>

<button class="carousel-control-prev" data-bs-target="#materialsCarousel" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>

<button class="carousel-control-next" data-bs-target="#materialsCarousel" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>

</div>






<div id="equipmentCarousel" class="carousel slide" data-bs-ride="carousel">
<h3 style="margin:60px;" class="mb-3 mt-5"> Project Equipment </h3>

<div class="carousel-inner">

<?php 
$equip = array_filter($arrRes, fn($r)=>$r['ResourceType']=='Equipment');
$chunks = array_chunk($equip,3);
$first=true;

foreach($chunks as $group):
?>

<div class="carousel-item <?php if($first){echo 'active'; $first=false;} ?>">
  <div class="row justify-content-center">

  <?php foreach($group as $res): ?>
    <div class="resource-card p-4 text-center"
      style="background:white;border-radius:20px;box-shadow:0 15px 35px rgba(0,0,0,0.15);">

      <h4><?php echo $res['name']; ?></h4>
      <span class="badge bg-secondary mb-3"><?php echo $res['ResourceType']; ?></span>
      <hr>
      <h5 class="text-primary">Used: <?php echo $res['QuantityUsed']; ?></h5>
      Unit Cost: <b>$<?php echo $res['UnitCost']; ?></b>

      <div class="mt-3 p-2 rounded bg-dark text-white">
        Total Cost<br>
        <h4>$<?php echo $res['QuantityUsed'] * $res['UnitCost']; ?></h4>
      </div>

    </div>
  <?php endforeach; ?>

  </div>
</div>

<?php endforeach; ?>

</div>

<button class="carousel-control-prev" data-bs-target="#equipmentCarousel" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>

<button class="carousel-control-next" data-bs-target="#equipmentCarousel" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>

</div>




<section class="container hero-section hidden-section">
<h2>Add New Task</h2>

<form method="POST">
<div class="row">

  <div class="col-md-6">
    <label class="form-label">Task Name</label>
    <input type="text" name="taskName" class="form-control" required>
  </div>

  <div class="col-md-6">
    <label class="form-label">Assign To Worker</label>
    <select name="employeeID" class="form-control" required>
      <option value="">Choose worker</option>

      <?php foreach($employees as $emp){ ?>
        <option value="<?php echo $emp['id']; ?>">
          <?php echo $emp['name']; ?>
        </option>
      <?php } ?>

    </select>
  </div>

  <div class="col-md-6 mt-3">
    <label class="form-label">Priority</label>
    <select name="priority" class="form-control" required>
      <option value="">Select Priority</option>
      <option value="High">High</option>
      <option value="Medium">Medium</option>
      <option value="Low">Low</option>
    </select>
  </div>


  <div class="col-md-12 mt-3">
    <label class="form-label">Task Description</label>
    <textarea name="taskDesc" class="form-control" rows="3" required></textarea>
  </div>

</div>

<br>
<button type="submit" name="addTask" class="btn btn-primary btn-lg">
Add Task
</button>
</form>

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


